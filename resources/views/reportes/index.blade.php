<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Modulo de Reportes</h2></x-slot>

@php
    $estadosFlujo = ['formulado' => 'Formulado', 'en_revision' => 'En revision', 'validado' => 'Validado', 'aprobado' => 'Aprobado'];
    $modulos = ['Plan' => 'Plan', 'Programa' => 'Programa', 'Proyecto' => 'Proyecto', 'ObjetivoEstrategico' => 'Objetivo Estrategico', 'Entidad' => 'Entidad', 'Rol' => 'Rol', 'User' => 'Usuario'];
@endphp

<div class="py-6 max-w-3xl mx-auto">
    <p class="text-sm text-gray-500 mb-4">Seleccione el reporte, el periodo y el formato de descarga.</p>

    <form action="{{ route('reportes.generar') }}" method="GET"
          x-data="{ reporte: '{{ old('reporte') }}' }"
          class="bg-white rounded-lg shadow p-6 space-y-6">

        <!-- 1. Tipo de reporte -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">1. Reporte</label>
            <select name="reporte" x-model="reporte" class="w-full border rounded p-2" required>
                <option value="">Seleccione el reporte...</option>
                <option value="planes">Planes institucionales</option>
                <option value="proyectos">Proyectos de inversion</option>
                <option value="objetivos">Objetivos estrategicos institucionales (OEI)</option>
                <option value="entidades">Entidades</option>
                <option value="ods">ODS - Agenda 2030 (catalogo)</option>
                <option value="auditoria">Auditoria y trazabilidad</option>
                <option value="actividad">Actividad por usuario</option>
            </select>
        </div>

        <!-- 2. Periodo -->
        <fieldset x-show="reporte && reporte !== 'ods'" :disabled="reporte === 'ods'" x-cloak>
            <p class="text-sm font-semibold text-gray-700 mb-1">2. Periodo</p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Desde</label>
                    <input type="date" name="fecha_desde" value="{{ old('fecha_desde') }}" class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Hasta</label>
                    <input type="date" name="fecha_hasta" value="{{ old('fecha_hasta') }}" class="w-full border rounded p-2">
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1"
               x-text="['auditoria', 'actividad'].includes(reporte)
                   ? 'Se filtra por la fecha en que se realizo cada accion. Deje vacio para incluir todo.'
                   : 'Se filtra por la fecha de registro en el sistema. Deje vacio para incluir todo.'"></p>
        </fieldset>
        <p x-show="reporte === 'ods'" x-cloak class="text-sm text-gray-500">
            El catalogo de ODS no se filtra por fechas: incluye los 17 ODS con sus metas e indicadores.
        </p>

        <!-- 3. Filtros adicionales segun el reporte -->
        <div x-show="reporte && reporte !== 'ods'" x-cloak>
            <p class="text-sm font-semibold text-gray-700 mb-1">3. Filtros adicionales (opcionales)</p>
            <div class="grid grid-cols-2 gap-4">

                <fieldset x-show="['planes', 'objetivos'].includes(reporte)" :disabled="!['planes', 'objetivos'].includes(reporte)">
                    <label class="block text-xs text-gray-600 mb-1">Entidad</label>
                    <select name="entidad_id" class="w-full border rounded p-2 text-sm">
                        <option value="">Todas</option>
                        @foreach($entidades as $e)<option value="{{ $e->id }}">{{ $e->nombre }}</option>@endforeach
                    </select>
                </fieldset>

                <fieldset x-show="['planes', 'proyectos'].includes(reporte)" :disabled="!['planes', 'proyectos'].includes(reporte)">
                    <label class="block text-xs text-gray-600 mb-1">Estado</label>
                    <select name="estado" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos</option>
                        @foreach($estadosFlujo as $valor => $texto)<option value="{{ $valor }}">{{ $texto }}</option>@endforeach
                    </select>
                </fieldset>

                <fieldset x-show="reporte === 'proyectos'" :disabled="reporte !== 'proyectos'">
                    <label class="block text-xs text-gray-600 mb-1">Tipo de proyecto</label>
                    <select name="tipo" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos</option>
                        <option value="Inversion">Inversion</option>
                        <option value="Preinversion">Preinversion</option>
                        <option value="Estudio">Estudio</option>
                        <option value="Cooperacion">Cooperacion</option>
                    </select>
                </fieldset>

                <fieldset x-show="['objetivos', 'entidades'].includes(reporte)" :disabled="!['objetivos', 'entidades'].includes(reporte)">
                    <label class="block text-xs text-gray-600 mb-1">Estado</label>
                    <select name="estado" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos</option>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </fieldset>

                <fieldset x-show="reporte === 'entidades'" :disabled="reporte !== 'entidades'">
                    <label class="block text-xs text-gray-600 mb-1">Nivel de gobierno</label>
                    <select name="nivel_gobierno" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos</option>
                        <option value="Nacional">Nacional</option>
                        <option value="Provincial">Provincial</option>
                        <option value="Municipal">Municipal</option>
                        <option value="Parroquial">Parroquial</option>
                    </select>
                </fieldset>

                <fieldset x-show="reporte === 'actividad'" :disabled="reporte !== 'actividad'">
                    <label class="block text-xs text-gray-600 mb-1">Usuario</label>
                    <select name="user_id" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos los usuarios</option>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->rol?->nombre ?? 'Sin rol' }})</option>
                        @endforeach
                    </select>
                </fieldset>

                <fieldset x-show="['auditoria', 'actividad'].includes(reporte)" :disabled="!['auditoria', 'actividad'].includes(reporte)">
                    <label class="block text-xs text-gray-600 mb-1">Modulo</label>
                    <select name="modulo" class="w-full border rounded p-2 text-sm">
                        <option value="">Todos</option>
                        @foreach($modulos as $valor => $texto)<option value="{{ $valor }}">{{ $texto }}</option>@endforeach
                    </select>
                </fieldset>

                <fieldset x-show="reporte === 'auditoria'" :disabled="reporte !== 'auditoria'">
                    <label class="block text-xs text-gray-600 mb-1">Accion</label>
                    <select name="accion" class="w-full border rounded p-2 text-sm">
                        <option value="">Todas</option>
                        <option value="crear">Crear</option>
                        <option value="actualizar">Actualizar</option>
                        <option value="eliminar">Eliminar</option>
                    </select>
                </fieldset>

            </div>
        </div>

        <!-- 4. Formato -->
        <div>
            <p class="text-sm font-semibold text-gray-700 mb-2">4. Formato</p>
            <label class="inline-flex items-center gap-2 mr-6 cursor-pointer">
                <input type="radio" name="formato" value="pdf" checked> PDF
            </label>
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="radio" name="formato" value="csv"> CSV (Excel)
            </label>
        </div>

        <div class="flex justify-end border-t pt-4">
            <button class="bg-blue-700 text-white px-5 py-2 rounded hover:bg-blue-800">Generar reporte</button>
        </div>
    </form>
</div>
</x-app-layout>