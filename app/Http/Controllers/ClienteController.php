<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search', 'activo']);
            
            $clientes = User::where('codTipoUsuarioF', 1) // TipoUsuarioF = 1 para clientes
                ->when($filters['search'] ?? null, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $searchTerm = strtolower($search);
                        $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$searchTerm}%"])
                          ->orWhereRaw('LOWER(apellidoPaterno) LIKE ?', ["%{$searchTerm}%"])
                          ->orWhereRaw('LOWER(apellidoMaterno) LIKE ?', ["%{$searchTerm}%"])
                          ->orWhereRaw('LOWER(email) LIKE ?', ["%{$searchTerm}%"])
                          ->orWhere('carnetIdentidad', 'LIKE', "%{$search}%");
                    });
                })
                ->when(isset($filters['activo']), function ($query) use ($filters) {
                    $query->where('activo', $filters['activo']);
                })
                ->orderBy('activo', 'desc')
                ->orderBy('apellidoPaterno')
                ->orderBy('apellidoMaterno')
                ->orderBy('nombre')
                ->paginate(5)
                ->withQueryString();

            return Inertia::render('Cliente/Index', [
                'clientes' => $clientes,
                'filters' => $filters
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar la lista de clientes: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return Inertia::render('Cliente/Create');
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'nombre' => 'required|string|max:50',
                'apellidoPaterno' => 'required|string|max:50',
                'apellidoMaterno' => 'required|string|max:50',
                'carnetIdentidad' => 'required|max:15|unique:users,carnetIdentidad',
                'celular' => 'required|max:10',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'name' => 'required|string|max:100'
            ]);

            $cliente = User::create([
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'email' => $validated['email'],
                'name' => $validated['name'],
                'password' => Hash::make($validated['password']),
                'activo' => true,
                'codTipoUsuarioF' => 1, // Código para clientes
            ]);

            DB::commit();

            return redirect()->route('cliente.index')
                ->with('success', 'Cliente registrado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al registrar el cliente: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit($codigo)
    {
        try {
            $cliente = User::where('codTipoUsuarioF', 1)->findOrFail($codigo);
            
            return Inertia::render('Cliente/Edit', [
                'cliente' => $cliente
            ]);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Cliente no encontrado.');
        }
    }

    public function update(Request $request, $codigo)
    {
        try {
            DB::beginTransaction();

            $cliente = User::where('codTipoUsuarioF', 1)->findOrFail($codigo);

            $validated = $request->validate([
                'nombre' => 'required|string|max:50',
                'apellidoPaterno' => 'required|string|max:50',
                'apellidoMaterno' => 'required|string|max:50',
                'carnetIdentidad' => 'required|digits_between:5,15|unique:users,carnetIdentidad,' . $codigo . ',codigo',
                'celular' => 'required|digits_between:7,15',
                'email' => 'required|string|email|max:255|unique:users,email,' . $codigo . ',codigo',
                'password' => 'nullable|confirmed|min:8',
                'name' => 'required|string|max:100'
            ]);

            $updateData = [
                'nombre' => $validated['nombre'],
                'apellidoPaterno' => $validated['apellidoPaterno'],
                'apellidoMaterno' => $validated['apellidoMaterno'],
                'carnetIdentidad' => $validated['carnetIdentidad'],
                'celular' => $validated['celular'],
                'email' => $validated['email'],
                'name' => $validated['name'],
            ];

            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($validated['password']);
            }

            $cliente->update($updateData);

            DB::commit();

            return redirect()->route('cliente.index')
                ->with('success', 'Cliente actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al actualizar el cliente: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy($codigo)
    {
        try {
            DB::beginTransaction();

            $cliente = User::where('codTipoUsuarioF', 1)->findOrFail($codigo);
            
            if ($hasRelations) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el cliente porque tiene registros relacionados.');
            }

            $cliente->delete();

            DB::commit();

            return redirect()->route('cliente.index')
                ->with('success', 'Cliente eliminado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error al eliminar el cliente: ' . $e->getMessage());
        }
    }

    public function toggleStatus($codigo)
    {
        try {
            DB::beginTransaction();

            $cliente = User::where('codTipoUsuarioF', 1)->findOrFail($codigo);
            
            $cliente->update([
                'activo' => !$cliente->activo
            ]);

            DB::commit();

            $status = $cliente->activo ? 'activado' : 'desactivado';

            return redirect()->route('cliente.index')
                ->with('success', "Cliente {$status} exitosamente.");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cliente.index')
                ->with('error', 'Error al cambiar el estado: ' . $e->getMessage());
        }
    }
}