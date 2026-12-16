<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class UsuarioController extends Controller {
    // Los 5 roles oficiales del sistema (precargados con el seeder)
    private const ROLES_OFICIALES = [
        'Administrador',
        'Técnico de Planificación',
        'Revisor Institucional',
        'Autoridad Validante',
        'Auditor',
    ];

    // Devuelve solo los roles oficiales para los formularios
    private function rolesOficiales() {
        return Rol::whereIn('nombre', self::ROLES_OFICIALES)->get();
    }

    public function index() {
        $usuarios = User::with('rol')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create() {
        $roles = $this->rolesOficiales();
        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'rol_id'   => ['required', Rule::in($this->rolesOficiales()->pluck('id')->toArray())],
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'rol_id'   => $request->rol_id,
        ]);
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario) {
        $roles = $this->rolesOficiales();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, User $usuario) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($usuario->id)],
            'password' => 'nullable|min:8|confirmed',
            'rol_id'   => ['required', Rule::in($this->rolesOficiales()->pluck('id')->toArray())],
        ]);

        $datos = [
            'name'  => $request->name,
            'email' => $request->email,
        ];
        // El administrador no puede cambiarse su propio rol (se quedaria sin acceso)
        if ($usuario->id !== auth()->id()) {
            $datos['rol_id'] = $request->rol_id;
        }
        // La contrasena solo se cambia si se escribe una nueva
        if ($request->filled('password')) {
            $datos['password'] = Hash::make($request->password);
        }

        $usuario->update($datos);
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario) {
        // No se puede eliminar el usuario con el que se inicio sesion
        if ($usuario->id === auth()->id()) {
            return redirect()->route('usuarios.index')->with('error', 'No puede eliminar su propio usuario.');
        }
        try {
            $usuario->delete();
        } catch (QueryException $e) {
            return redirect()->route('usuarios.index')->with('error', 'No se puede eliminar el usuario porque tiene registros asociados (por ejemplo, en la auditoria).');
        }
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }
}