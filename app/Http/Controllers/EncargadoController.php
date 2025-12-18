<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class EncargadoController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);
            
            $encargados = User::where('codTipoUsuarioF', 3) // TipoUsuarioF = 3 para encargados
                ->when($request->search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nombre', 'like', "%{$search}%")
                          ->orWhere('apellidoPaterno', 'like', "%{$search}%")
                          ->orWhere('apellidoMaterno', 'like', "%{$search}%")
                          ->orWhere('carnetIdentidad', 'like', "%{$search}%")
                          ->orWhere('cargo', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%")
                          ->orWhere('celular', 'like', "%{$search}%");
                    });
                })
                ->orderBy('activo', 'desc')
                ->orderBy('apellidoPaterno')
                ->orderBy('apellidoMaterno')
                ->orderBy('nombre')
                ->paginate(5)
                ->withQueryString();

            return inertia('Encargado/Index', [
                'encargados' => $encargados,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de encargados: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Encargado/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'nombre' => 'required|string|max:50',
                'apellidoPaterno' => 'required|string|max:50',
                'apellidoMaterno' => 'required|string|max:50',
                'carnetIdentidad' => 'required|string|max:15|unique:users,carnetIdentidad',
                'celular' => 'nullable|string|max:15',
                'name' => 'required|string|max:100',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $encargado = User::create([
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'name' => $validated['nombre'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'activo' => true,
                'codTipoUsuarioF' => 3, 
            ]);

            DB::commit();

            return redirect()->route('encargado.index')
                ->with('success', 'Encargado registrado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar el encargado: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function edit($codigo)
    {
        try {
            $encargado = User::where('codTipoUsuarioF', 3)->findOrFail($codigo);
            
            return inertia('Encargado/Edit', [
                'encargado' => $encargado
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Encargado no encontrado.');
        }
    }
    public function update(Request $request, $codigo)
    {
        try {
            DB::beginTransaction();

            $encargado = User::where('codTipoUsuarioF', 3)->findOrFail($codigo);

            $validated = $request->validate([
                'nombre' => 'required|string|max:50',
                'apellidoPaterno' => 'required|string|max:50',
                'apellidoMaterno' => 'required|string|max:50',
                'carnetIdentidad' => 'required|max:15|unique:users,carnetIdentidad,' . $codigo . ',codigo',
                'celular' => 'required|max:15',
                'email' => 'required|string|email|max:255|unique:users,email,' . $codigo . ',codigo',
                'password' => 'nullable|confirmed|min:8',
                'name' => 'required|string'
            ]);

            $updateData = [
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($validated['password']);
            }

            $encargado->update($updateData);

            DB::commit();

            return redirect()->route('encargado.index')
                ->with('success', 'Encargado actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar el encargado: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function destroy($codigo)
    {
        try {
            DB::beginTransaction();

            $encargado = User::where('codTipoUsuarioF', 3)->findOrFail($codigo);
            $hasRelations = $this->checkEncargadoRelations($encargado);
            
            if ($hasRelations) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el encargado porque tiene registros relacionados.');
            }

            $encargado->delete();

            DB::commit();

            return redirect()->route('encargados.index')
                ->with('success', 'Encargado eliminado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al eliminar el encargado: ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request, $codigo)
    {
        try {
            $encargado = User::where('codTipoUsuarioF', 3)->findOrFail($codigo);

            $request->validate([
                'activo' => 'required|boolean'
            ]);

            $encargado->update([
                'activo' => $request->activo
            ]);

            $status = $request->activo ? 'activado' : 'desactivado';

            return redirect()->route('encargados.index')
                ->with('success', "Encargado {$status} exitosamente.");

        } catch (\Exception $e) {
            return redirect()->route('encargados.index')
                ->with('error', 'Error al actualizar el estado: ' . $e->getMessage());
        }
    }
    public function toggleStatus($codigo)
    {
        try {
            DB::beginTransaction();

            $encargado = User::where('codTipoUsuarioF', 3)->findOrFail($codigo);
            
            $encargado->update([
                'activo' => !$encargado->activo
            ]);

            DB::commit();

            $status = $encargado->activo ? 'activado' : 'desactivado';

            return redirect()->route('encargados.index')
                ->with('success', "Encargado {$status} exitosamente.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('encargados.index')
                ->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }
}