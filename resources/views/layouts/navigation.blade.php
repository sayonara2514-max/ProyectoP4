@php
    $rol = auth()->user()->rol?->nombre;

    // Opciones del menu: texto, ruta, rutas que lo marcan como activo y roles que lo ven (null = todos)
    $menu = [
        ['texto' => 'Inicio',     'ruta' => 'dashboard',        'activo' => 'dashboard',    'roles' => null],
        ['texto' => 'Entidades',  'ruta' => 'entidades.index',  'activo' => 'entidades.*',  'roles' => ['Administrador']],
        ['texto' => 'Planes',     'ruta' => 'planes.index',     'activo' => 'planes.*',     'roles' => ['Administrador', 'Técnico de Planificación', 'Revisor Institucional', 'Autoridad Validante']],
        ['texto' => 'Programas',  'ruta' => 'programas.index',  'activo' => 'programas.*',  'roles' => ['Administrador', 'Técnico de Planificación']],
        ['texto' => 'Proyectos',  'ruta' => 'proyectos.index',  'activo' => 'proyectos.*',  'roles' => ['Administrador', 'Técnico de Planificación', 'Revisor Institucional', 'Autoridad Validante']],
        ['texto' => 'Objetivos',  'ruta' => 'objetivos.index',  'activo' => 'objetivos.*',  'roles' => ['Administrador', 'Técnico de Planificación']],
        ['texto' => 'ODS - PND',  'ruta' => 'ods.index',        'activo' => 'ods.*',        'roles' => ['Administrador', 'Técnico de Planificación']],
        ['texto' => 'Auditoria',  'ruta' => 'auditorias.index', 'activo' => 'auditorias.*', 'roles' => ['Administrador', 'Auditor']],
        ['texto' => 'Reportes',   'ruta' => 'reportes.index',   'activo' => 'reportes.*',   'roles' => ['Administrador', 'Auditor']],
        ['texto' => 'Roles',      'ruta' => 'roles.index',      'activo' => 'roles.*',      'roles' => ['Administrador']],
        ['texto' => 'Usuarios',   'ruta' => 'usuarios.index',   'activo' => 'usuarios.*',   'roles' => ['Administrador']],
    ];
@endphp

<!-- Fondo oscuro en celular cuando el menu esta abierto -->
<div x-show="sidebar" x-transition.opacity @click="sidebar = false"
     class="fixed inset-0 z-30 bg-black/50 lg:hidden" style="display: none;"></div>

<!-- Menu lateral -->
<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-blue-900 text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200"
       aria-label="Menu principal">

    <!-- Logo -->
    <div class="h-16 flex items-center gap-2 px-5 border-b border-blue-800">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <span class="bg-white text-blue-900 px-2 py-1 rounded text-xs font-bold">SNP</span>
            <span class="font-semibold">SIPeIP</span>
        </a>
        <button type="button" @click="sidebar = false" class="ml-auto lg:hidden p-1 rounded hover:bg-blue-800" aria-label="Cerrar menu">✕</button>
    </div>

    <!-- Opciones segun el rol -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        @foreach($menu as $item)
            @if(is_null($item['roles']) || in_array($rol, $item['roles']))
                @php $activo = request()->routeIs($item['activo']); @endphp
                <a href="{{ route($item['ruta']) }}"
                   @if($activo) aria-current="page" @endif
                   class="block px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ $activo ? 'bg-white text-blue-900' : 'text-blue-100 hover:bg-blue-800 hover:text-white' }}">
                    {{ $item['texto'] }}
                </a>
            @endif
        @endforeach
    </nav>

    <!-- Usuario, perfil y cerrar sesion -->
    <div class="border-t border-blue-800 p-4">
        <p class="text-sm font-semibold truncate">{{ Auth::user()->name }}</p>
        <p class="text-xs text-blue-200 mb-3">{{ $rol ?? 'Sin rol' }}</p>
        <a href="{{ route('profile.edit') }}" class="block text-sm text-blue-100 hover:text-white mb-2">Mi perfil</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-blue-100 hover:text-white">Cerrar sesion</button>
        </form>
    </div>
</aside>