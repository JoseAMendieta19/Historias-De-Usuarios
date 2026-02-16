<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Mostrar panel de administración
    public function index()
    {
        $users = User::all();
        return view('admin.index', compact('users'));
    }

    // Mostrar formulario para crear usuario
    public function create()
    {
        return view('admin.create');
    }

    // Guardar nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:usuario,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.index')->with('success', 'Usuario creado exitosamente');
    }

    // Eliminar usuario
    public function destroy(User $user)
    {
        // No permitir que el admin se elimine a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.index')->with('error', 'No puedes eliminarte a ti mismo');
        }

        $user->delete();
        return redirect()->route('admin.index')->with('success', 'Usuario eliminado exitosamente');
    }

    // Cambiar rol
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:usuario,admin',
        ]);

        // No permitir que el admin se quite su propio rol
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.index')->with('error', 'No puedes cambiar tu propio rol');
        }

        $user->update(['role' => $request->role]);
        return redirect()->route('admin.index')->with('success', 'Rol actualizado exitosamente');
    }
}