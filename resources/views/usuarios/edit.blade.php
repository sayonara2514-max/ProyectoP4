<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Editar Usuario: {{ $usuario->name }}</h2></x-slot>
<div class="py-6 max-w-xl mx-auto px-4">
    <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <h3 class="font-semibold text-gray-700 border-b pb-2">Datos del Usuario</h3>
            <div>
                <label class="block text-sm font-medium">Nombre completo</label>
                <input name="name" value="{{ old('name', $usuario->name) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium">Correo electronico</label>
                <input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium">Rol</label>
                @if($usuario->id === auth()->id())
                    <input value="{{ $usuario->rol?->nombre }}" class="w-full border rounded p-2 bg-gray-100" disabled>
                    <input type="hidden" name="rol_id" value="{{ $usuario->rol_id }}">
                    <p class="text-xs text-gray-500 mt-1">No puede cambiar su propio rol.</p>
                @else
                    <select name="rol_id" class="w-full border rounded p-2" required>
                        <option value="">Seleccione un rol...</option>
                        @foreach($roles as $rol)
                            <option value="{{ $rol->id }}" {{ old('rol_id', $usuario->rol_id) == $rol->id ? 'selected' : '' }}>{{ $rol->nombre }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="border-t pt-4">
                <p class="text-xs text-gray-500 mb-2">Deje la contrasena en blanco si no desea cambiarla.</p>
                <label class="block text-sm font-medium">Nueva contrasena</label>
                <input type="password" name="password" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Confirmar nueva contrasena</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2">
            </div>
        </div>
        <div class="flex gap-2">
            <button class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">Guardar cambios</button>
            <a href="{{ route('usuarios.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Cancelar</a>
        </div>
    </form>
</div>
</x-app-layout>