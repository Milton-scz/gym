<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Entrenador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class EntrenadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);
            
            $entrenadores = User::where('codTipoUsuarioF', 2) // Asumiendo que 3 es el código para entrenadores
                ->when($request->search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('nombre', 'like', "%{$search}%")
                          ->orWhere('apellidoPaterno', 'like', "%{$search}%")
                          ->orWhere('apellidoMaterno', 'like', "%{$search}%")
                          ->orWhere('carnetIdentidad', 'like', "%{$search}%")
                          ->orWhere('especialidad', 'like', "%{$search}%")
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

            return inertia('Entrenador/Index', [
                'entrenadores' => $entrenadores,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de entrenadores: ' . $e->getMessage());
        }
    }
    public function create()
    {
        return inertia('Entrenador/Create');
    }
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
                'especialidad' => 'required|string|max:100',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $entrenador = User::create([
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'especialidad' => $validated['especialidad'],
                'name' => $validated['nombre'] . ' ' . $validated['apellidoPaterno'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'activo' => true,
                'codTipoUsuarioF' => 2, 
            ]);

            DB::commit();

            return redirect()->route('entrenadores.index')
                ->with('success', 'Entrenador registrado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar el entrenador: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function edit($codigo)
    {
        try {
            $entrenador = User::where('codTipoUsuarioF', 2)->findOrFail($codigo);
            
            return inertia('Entrenador/Edit', [
                'entrenador' => $entrenador
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Entrenador no encontrado.');
        }
    }
    public function update(Request $request, $codigo)
    {
        try {
            DB::beginTransaction();

            $entrenador = User::where('codTipoUsuarioF', 2)->findOrFail($codigo);

            $validated = $request->validate([
                'nombre' => 'required|string|max:50',
                'apellidoPaterno' => 'required|string|max:50',
                'apellidoMaterno' => 'required|string|max:50',
                'carnetIdentidad' => 'required|max:15|unique:users,carnetIdentidad,' . $codigo . ',codigo',
                'celular' => 'required|max:15',
                'especialidad' => 'required|string|max:100',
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
                'especialidad' => $validated['especialidad'],
                'name' => $validated['name'],
                'email' => $validated['email'],
            ];

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($validated['password']);
            }

            $entrenador->update($updateData);

            DB::commit();

            return redirect()->route('entrenadores.index')
                ->with('success', 'Entrenador actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar el entrenador: ' . $e->getMessage())
                ->withInput();
        }
    }
    public function destroy($codigo)
    {
        try {
            DB::beginTransaction();

            $entrenador = User::where('codTipoUsuarioF', 2)->findOrFail($codigo);
            $hasRelations = $this->checkEntrenadorRelations($entrenador);
            
            if ($hasRelations) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el entrenador porque tiene registros relacionados (clases, horarios, etc.).');
            }

            $entrenador->delete();

            DB::commit();

            return redirect()->route('entrenadores.index')
                ->with('success', 'Entrenador eliminado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al eliminar el entrenador: ' . $e->getMessage());
        }
    }
    public function updateStatus(Request $request, $codigo)
    {
        try {
            $entrenador = User::where('codTipoUsuarioF', 2)->findOrFail($codigo);

            $request->validate([
                'activo' => 'required|boolean'
            ]);

            $entrenador->update([
                'activo' => $request->activo
            ]);

            $status = $request->activo ? 'activado' : 'desactivado';

            return redirect()->route('entrenadores.index')
                ->with('success', "Entrenador {$status} exitosamente.");

        } catch (\Exception $e) {
            return redirect()->route('entrenadores.index')
                ->with('error', 'Error al actualizar el estado: ' . $e->getMessage());
        }
    }

}