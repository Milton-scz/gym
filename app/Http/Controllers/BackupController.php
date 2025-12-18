<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    public function index()
    {
        $backups = $this->getBackupFiles();
        return inertia('Backup/Index', [
            'backups' => $backups,
            'diskSpace' => $this->getDiskSpaceInfo(),
            'systemInfo' => $this->getSystemInfo()
        ]);
    }

    public function createBackup(Request $request)
    {
        $request->validate([
            'type' => 'required|in:full,database,files',
            'description' => 'nullable|string|max:255'
        ]);

        try {
            $backupName = $this->generateBackupName($request->type, $request->description);
            $this->createBackupManual($request->type, $backupName);

            return redirect()->back()->with([
                'success' => 'Backup creado exitosamente',
                'backup_name' => $backupName
            ]);

        } catch (\Exception $e) {
            \Log::error('Error al crear backup: ' . $e->getMessage());
            
            return redirect()->back()->with('error', 
                'Error al crear el backup: ' . $e->getMessage()
            );
        }
    }

    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|string',
            'confirmation' => 'required|accepted'
        ]);

        try {
            if (!$this->backupExists($request->backup_file)) {
                return redirect()->back()->with('error', 'El archivo de backup no existe');
            }
            $this->performRestore($request->backup_file);

            return redirect()->back()->with('success', 
                'Sistema restaurado exitosamente.'
            );

        } catch (\Exception $e) {
            \Log::error('Error al restaurar backup: ' . $e->getMessage());
            return redirect()->back()->with('error', 
                'Error al restaurar el backup: ' . $e->getMessage()
            );
        }
    }

    public function downloadBackup($filename)
    {
        try {
            $filePath = $this->getBackupPath($filename);
            
            if (!File::exists($filePath)) {
                abort(404, 'Archivo de backup no encontrado');
            }

            return response()->download($filePath);

        } catch (\Exception $e) {
            \Log::error('Error al descargar backup: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al descargar el backup');
        }
    }

    public function deleteBackup(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
            'confirmation' => 'required|accepted'
        ]);

        try {
            $filePath = $this->getBackupPath($request->filename);
            
            if (File::exists($filePath)) {
                File::delete($filePath);
                return redirect()->back()->with('success', 'Backup eliminado exitosamente');
            }

            return redirect()->back()->with('error', 'Archivo de backup no encontrado');

        } catch (\Exception $e) {
            \Log::error('Error al eliminar backup: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al eliminar el backup');
        }
    }

    public function getSystemInfo()
    {
        return [
            'last_backup' => $this->getLastBackupDate(),
            'total_backups' => count($this->getBackupFiles()),
            'total_size' => $this->getTotalBackupSize(),
            'database_size' => $this->getDatabaseSize(),
            'app_version' => config('app.version', '1.0.0'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version()
        ];
    }

    /**
     * Métodos auxiliares privados
     */
    private function getBackupFiles()
    {
        $backupPath = storage_path('app/backups');
        
        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0755, true);
        }

        $files = File::files($backupPath);
        
        return collect($files)->map(function ($file) {
            return [
                'filename' => $file->getFilename(),
                'size' => $this->formatBytes($file->getSize()),
                'size_raw' => $file->getSize(),
                'created_at' => date('Y-m-d H:i:s', $file->getCTime()),
                'extension' => $file->getExtension(),
            ];
        })->sortByDesc('created_at')->values();
    }

    private function generateBackupName($type, $description = null)
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $description = $description ? '_' . Str::slug($description) : '';
        
        return "backup_{$type}{$description}_{$timestamp}.zip";
    }

    private function createBackupManual($type, $backupName)
    {
        $backupPath = storage_path('app/backups/' . $backupName);
        $tempDir = storage_path('app/temp_backup_' . now()->timestamp);

        File::makeDirectory($tempDir, 0755, true);

        try {
            if (in_array($type, ['full', 'database'])) {
                $this->backupDatabase($tempDir);
            }
            if (in_array($type, ['full', 'files'])) {
                $this->backupFiles($tempDir);
            }
            $this->createZip($tempDir, $backupPath);

        } finally {
            // Limpiar directorio temporal
            File::deleteDirectory($tempDir);
        }
    }

    /**
     * Backup de PostgreSQL usando solo PHP/Eloquent
     */
    private function backupDatabase($tempDir)
    {
        $databaseFile = $tempDir . '/database.sql';
        $sqlContent = "";
        
        // Cabecera del archivo SQL
        $sqlContent .= "-- PostgreSQL Backup\n";
        $sqlContent .= "-- Generated: " . now()->toDateTimeString() . "\n";
        $sqlContent .= "-- Database: " . config('database.connections.pgsql.database') . "\n\n";
        
        // Desactivar claves foráneas temporalmente
        $sqlContent .= "SET session_replication_role = 'replica';\n\n";

        try {
            // Obtener todas las tablas
            $tables = DB::select("
                SELECT table_name 
                FROM information_schema.tables 
                WHERE table_schema = 'public' 
                AND table_type = 'BASE TABLE'
                ORDER BY table_name
            ");

            foreach ($tables as $table) {
                $tableName = $table->table_name;
                
                $this->backupTableStructure($tableName, $sqlContent);
                $this->backupTableData($tableName, $sqlContent);
            }

            // Reactivar claves foráneas
            $sqlContent .= "\nSET session_replication_role = 'origin';\n";

            File::put($databaseFile, $sqlContent);

        } catch (\Exception $e) {
            throw new \Exception('Error en backup de base de datos: ' . $e->getMessage());
        }
    }

    /**
     * Backup de la estructura de una tabla
     */
    private function backupTableStructure($tableName, &$sqlContent)
    {
        try {
            // Obtener estructura de la tabla
            $structure = DB::select("
                SELECT column_name, data_type, is_nullable, column_default
                FROM information_schema.columns 
                WHERE table_name = ? 
                ORDER BY ordinal_position
            ", [$tableName]);

            $sqlContent .= "-- Estructura de la tabla: $tableName\n";
            $sqlContent .= "DROP TABLE IF EXISTS \"$tableName\" CASCADE;\n";
            $sqlContent .= "CREATE TABLE \"$tableName\" (\n";

            $columns = [];
            foreach ($structure as $column) {
                $columnDef = "  \"{$column->column_name}\" {$column->data_type}";
                
                if ($column->is_nullable === 'NO') {
                    $columnDef .= " NOT NULL";
                }
                
                if (!empty($column->column_default)) {
                    $columnDef .= " DEFAULT {$column->column_default}";
                }
                
                $columns[] = $columnDef;
            }

            $sqlContent .= implode(",\n", $columns);
            $sqlContent .= "\n);\n\n";

            // Obtener índices y constraints
            $indexes = DB::select("
                SELECT 
                    conname as constraint_name,
                    pg_get_constraintdef(oid) as constraint_definition
                FROM pg_constraint 
                WHERE conrelid = '" . $tableName . "'::regclass
            ");

            foreach ($indexes as $index) {
                $sqlContent .= "ALTER TABLE \"$tableName\" ADD CONSTRAINT \"{$index->constraint_name}\" {$index->constraint_definition};\n";
            }

            $sqlContent .= "\n";

        } catch (\Exception $e) {
            \Log::warning("Error en estructura de tabla $tableName: " . $e->getMessage());
        }
    }

    /**
     * Backup de los datos de una tabla
     */
    private function backupTableData($tableName, &$sqlContent)
    {
        try {
            $rows = DB::table($tableName)->get();
            
            if ($rows->count() > 0) {
                $sqlContent .= "-- Datos de la tabla: $tableName\n";
                
                foreach ($rows as $row) {
                    $rowArray = (array)$row;
                    $columns = implode(', ', array_map(function($col) {
                        return '"' . $col . '"';
                    }, array_keys($rowArray)));
                    
                    $values = implode(', ', array_map(function($value) {
                        if ($value === null) return 'NULL';
                        return "'" . addslashes($value) . "'";
                    }, array_values($rowArray)));
                    
                    $sqlContent .= "INSERT INTO \"$tableName\" ($columns) VALUES ($values);\n";
                }
                $sqlContent .= "\n";
            }

        } catch (\Exception $e) {
            \Log::warning("Error en datos de tabla $tableName: " . $e->getMessage());
        }
    }

    private function backupFiles($tempDir)
    {
        $filesDir = $tempDir . '/files';
        File::makeDirectory($filesDir, 0755, true);

        // Copiar archivos públicos
        if (File::exists(public_path('uploads'))) {
            File::copyDirectory(public_path('uploads'), $filesDir . '/uploads');
        }
        
        // Copiar archivos de storage
        if (File::exists(storage_path('app/public'))) {
            File::copyDirectory(storage_path('app/public'), $filesDir . '/storage');
        }

        // Copiar archivo .env (opcional - con precaución)
        if (File::exists(base_path('.env'))) {
            File::copy(base_path('.env'), $filesDir . '/.env.backup');
        }

        // Crear archivo de información del sistema
        $systemInfo = [
            'backup_date' => now()->toDateTimeString(),
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'app_url' => config('app.url'),
            'database' => config('database.default'),
        ];
        
        File::put($filesDir . '/system_info.json', json_encode($systemInfo, JSON_PRETTY_PRINT));
    }

    private function createZip($source, $destination)
    {
        $zip = new \ZipArchive();
        
        if ($zip->open($destination, \ZipArchive::CREATE) !== TRUE) {
            throw new \Exception('No se pudo crear el archivo ZIP');
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($source) + 1);
                
                $zip->addFile($filePath, $relativePath);
            }
        }

        if (!$zip->close()) {
            throw new \Exception('Error al cerrar el archivo ZIP');
        }
    }

    private function performRestore($filename)
    {
        $backupPath = $this->getBackupPath($filename);
        $tempDir = storage_path('app/restore_temp_' . now()->timestamp);

        try {
            // Extraer backup
            $zip = new \ZipArchive();
            if ($zip->open($backupPath) === TRUE) {
                $zip->extractTo($tempDir);
                $zip->close();
            } else {
                throw new \Exception('No se pudo extraer el archivo de backup');
            }

            // Restaurar base de datos
            if (File::exists($tempDir . '/database.sql')) {
                $this->restoreDatabase($tempDir . '/database.sql');
            }

            // Restaurar archivos
            if (File::exists($tempDir . '/files')) {
                $this->restoreFiles($tempDir . '/files');
            }

            // Limpiar cache
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');

        } finally {
            File::deleteDirectory($tempDir);
        }
    }

    /**
     * Restaurar base de datos usando solo PHP
     */
    private function restoreDatabase($databaseFile)
    {
        try {
            $sqlContent = File::get($databaseFile);
            
            // Dividir el SQL en sentencias individuales
            $statements = array_filter(
                array_map('trim', 
                    preg_split('/;\s*$/m', $sqlContent)
                )
            );

            // Ejecutar cada sentencia
            foreach ($statements as $statement) {
                if (!empty($statement) && !str_starts_with($statement, '--')) {
                    try {
                        DB::statement($statement);
                    } catch (\Exception $e) {
                        \Log::warning("Error ejecutando SQL: $statement - " . $e->getMessage());
                        // Continuar con la siguiente sentencia
                        continue;
                    }
                }
            }

        } catch (\Exception $e) {
            throw new \Exception('Error en restauración de base de datos: ' . $e->getMessage());
        }
    }

    private function restoreFiles($filesDir)
    {
        // Restaurar archivos públicos
        if (File::exists($filesDir . '/uploads')) {
            if (File::exists(public_path('uploads'))) {
                File::deleteDirectory(public_path('uploads'));
            }
            File::copyDirectory($filesDir . '/uploads', public_path('uploads'));
        }

        // Restaurar archivos de storage
        if (File::exists($filesDir . '/storage')) {
            if (File::exists(storage_path('app/public'))) {
                File::deleteDirectory(storage_path('app/public'));
            }
            File::copyDirectory($filesDir . '/storage', storage_path('app/public'));
        }
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    private function getBackupPath($filename)
    {
        return storage_path('app/backups/' . $filename);
    }

    private function backupExists($filename)
    {
        return File::exists($this->getBackupPath($filename));
    }

    private function getDiskSpaceInfo()
    {
        $total = disk_total_space('/');
        $free = disk_free_space('/');
        $used = $total - $free;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percentage' => round(($used / $total) * 100, 2)
        ];
    }

    private function getLastBackupDate()
    {
        $backups = $this->getBackupFiles();
        return $backups->isNotEmpty() ? $backups->first()['created_at'] : 'Nunca';
    }

    private function getTotalBackupSize()
    {
        $backups = $this->getBackupFiles();
        return $this->formatBytes($backups->sum('size_raw'));
    }

    private function getDatabaseSize()
    {
        try {
            $result = DB::select('SELECT pg_database_size(?) as size', [config('database.connections.pgsql.database')]);
            return $this->formatBytes($result[0]->size ?? 0);
        } catch (\Exception $e) {
            return '0 B';
        }
    }
}