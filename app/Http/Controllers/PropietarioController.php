<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class PropietarioController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search']);
            
            $propietarios = User::where('codTipoUsuarioF', 5) 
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

            return inertia('Propietario/Index', [
                'propietarios' => $propietarios,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de propietarios: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Propietario/Create');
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

            $propietario = User::create([
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'activo' => true,
                'codTipoUsuarioF' => 5, 
            ]);

            DB::commit();

            return redirect()->route('propietario.index')
                ->with('success', 'Propietario registrado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar el propietario: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($codigo)
    {
        try {
            $propietario = User::where('codTipoUsuarioF', 5)->findOrFail($codigo);
            
            return inertia('Propietario/Edit', [
                'propietario' => $propietario
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Propietario no encontrado.');
        }
    }

    public function update(Request $request, $codigo)
    {
        try {
            DB::beginTransaction();

            $propietario = User::where('codTipoUsuarioF', 5)->findOrFail($codigo);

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

            $propietario->update($updateData);

            DB::commit();

            return redirect()->route('propietario.index')
                ->with('success', 'Propietario actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar el propietario: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($codigo)
    {
        $propietario = User::where('codTipoUsuarioF', 5)->findOrFail($codigo);

        try {
            DB::beginTransaction();

            $propietario->delete();

            DB::commit();
            return redirect()->route('propietario.index')
                ->with('success', 'Propietario eliminado exitosamente.');

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();

            // Error 23503 = violación de clave foránea (tiene relaciones)
            if ($e->getCode() == 23503) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el propietario porque tiene registros relacionados.');
            }

            // Otros errores de base de datos
            return redirect()->back()
                ->with('error', 'Error al intentar eliminar el propietario.');
        } 
        catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error al eliminar el propietario: ' . $e->getMessage());
        }
    }

    public function toggleStatus($codigo)
    {
        try {
            DB::beginTransaction();

            $propietario = User::where('codTipoUsuarioF', 5)->findOrFail($codigo);
            
            $propietario->update([
                'activo' => !$propietario->activo
            ]);

            DB::commit();

            $status = $propietario->activo ? 'activado' : 'desactivado';

            return redirect()->route('propietario.index')
                ->with('success', "Propietario {$status} exitosamente.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('propietario.index')
                ->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }
}