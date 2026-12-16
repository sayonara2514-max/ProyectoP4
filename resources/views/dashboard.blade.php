<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800">Panel de control</h2>
</x-slot>

@php
    // Textos y colores de las tarjetas
    $tarjetas = [
        ['texto' => 'Planes',                       'valor' => $totales['planes'],    'borde' => 'border-green-600'],
        ['texto' => 'Programas',                    'valor' => $totales['programas'], 'borde' => 'border-purple-600'],
        ['texto' => 'Proyectos',                    'valor' => $totales['proyectos'], 'borde' => 'border-yellow-500'],
        ['texto' => 'Objetivos Estrategicos (OEI)', 'valor' => $totales['objetivos'], 'borde' => 'border-teal-600'],
        ['texto' => 'ODS',                          'valor' => $totales['ods'],       'borde' => 'border-blue-600'],
        ['texto' => 'Objetivos del PND',            'valor' => $totales['pnd'],       'borde' => 'border-indigo-600'],
    ];
    // Nombre y color de cada estado
    $estados = [
        'formulado'   => ['texto' => 'Formulado',   'color' => 'bg-blue-500'],
        'en_revision' => ['texto' => 'En revision', 'color' => 'bg-yellow-400'],
        'validado'    => ['texto' => 'Validado',    'color' => 'bg-purple-500'],
        'aprobado'    => ['texto' => 'Aprobado',    'color' => 'bg-green-500'],
    ];
@endphp

<div class="space-y-6">

    <!-- 1. Bienvenida y pendientes segun el rol -->
    <div class="bg-white rounded-lg shadow p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="text-2xl font-bold text-gray-800">Bienvenido, {{ auth()->user()->name }}</h3>
            <p class="text-gray-500">Rol: <span class="font-semibold text-blue-700">{{ $rol ?? 'Sin rol asignado' }}</span></p>
        </div>
        @if($pendientes)
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg px-5 py-3">
                <p class="text-3xl font-bold text-yellow-700">{{ $pendientes['total'] }}</p>
                <p class="text-sm text-yellow-800">{{ $pendientes['texto'] }}</p>
            </div>
        @endif
    </div>

    <!-- 2. Tarjetas con los totales -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        @foreach($tarjetas as $t)
            <div class="bg-white rounded-lg shadow p-4 border-l-4 {{ $t['borde'] }}">
                <p class="text-3xl font-bold text-gray-800">{{ $t['valor'] }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $t['texto'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- 3. Planes y proyectos por estado -->
    <div class="grid md:grid-cols-2 gap-6">
        @foreach(['Planes por estado' => $planesPorEstado, 'Proyectos por estado' => $proyectosPorEstado] as $titulo => $datos)
            @php $suma = array_sum($datos); @endphp
            <div class="bg-white rounded-lg shadow p-6">
                <h4 class="font-semibold text-gray-700 mb-4">{{ $titulo }}</h4>
                @foreach($estados as $clave => $e)
                    @php
                        $cantidad = $datos[$clave] ?? 0;
                        $porcentaje = $suma > 0 ? round($cantidad / $suma * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-600">{{ $e['texto'] }}</span>
                            <span class="font-semibold text-gray-800">{{ $cantidad }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="{{ $e['color'] }} h-2 rounded-full" style="width: {{ $porcentaje }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

</div>
</x-app-layout>