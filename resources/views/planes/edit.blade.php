<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Editar Plan</h2></x-slot>
<div class="py-6 max-w-3xl mx-auto px-4">
    <form method="POST" action="{{ route('planes.update', $plan->id) }}" class="space-y-4"
          @keydown.enter="if ($event.target.tagName !== 'TEXTAREA') $event.preventDefault()"
          x-data="{
              paso: 1,
              entidad: '{{ old('entidad_id', $plan->entidad_id) }}',
              limpiar() {
                  this.$refs.oeis.querySelectorAll('input[type=checkbox]').forEach(c => { if (c.dataset.entidad !== this.entidad) c.checked = false; });
              },
              siguiente() {
                  const campos = this.$refs['paso' + this.paso].querySelectorAll('input, select, textarea');
                  for (const c of campos) { if (!c.checkValidity()) { c.reportValidity(); return; } }
                  this.paso++;
                  window.scrollTo({ top: 0, behavior: 'smooth' });
              }
          }"
          x-init="limpiar(); $watch('entidad', () => limpiar())">
        @csrf @method('PUT')

        <!-- Indicador de pasos -->
        <div class="bg-white rounded-lg shadow p-4">
            <ol class="flex items-center justify-between text-sm">
                @foreach([1 => 'Informacion general', 2 => 'Objetivos estrategicos', 3 => 'ODS y PND'] as $n => $texto)
                    <li class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center font-bold"
                              :class="paso >= {{ $n }} ? 'bg-blue-700 text-white' : 'bg-gray-200 text-gray-500'">{{ $n }}</span>
                        <span :class="paso === {{ $n }} ? 'font-semibold text-gray-800' : 'text-gray-500'">{{ $texto }}</span>
                    </li>
                @endforeach
            </ol>
        </div>

        <!-- PASO 1: Informacion general -->
        <div x-ref="paso1" x-show="paso === 1" class="bg-white rounded-lg shadow p-6 space-y-4">
            <h3 class="font-semibold text-gray-700 border-b pb-2">Informacion General</h3>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium">Codigo del Plan</label><input name="codigo" value="{{ old('codigo', $plan->codigo) }}" class="w-full border rounded p-2" required></div>
                <div><label class="block text-sm font-medium">Nombre del Plan</label><input name="nombre" value="{{ old('nombre', $plan->nombre) }}" class="w-full border rounded p-2" required></div>
            </div>
            <div><label class="block text-sm font-medium">Descripcion</label><textarea name="descripcion" rows="3" class="w-full border rounded p-2">{{ old('descripcion', $plan->descripcion) }}</textarea></div>
            <div><label class="block text-sm font-medium">Institucion</label>
                <select name="entidad_id" x-model="entidad" class="w-full border rounded p-2" required>
                    <option value="">Seleccione...</option>
                    @foreach($entidades as $e)<option value="{{ $e->id }}" {{ $plan->entidad_id==$e->id?'selected':'' }}>{{ $e->nombre }}</option>@endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-medium">Fecha de Inicio</label><input type="date" name="periodo_inicio" value="{{ old('periodo_inicio', $plan->periodo_inicio) }}" class="w-full border rounded p-2" required></div>
                <div><label class="block text-sm font-medium">Fecha de Fin</label><input type="date" name="periodo_fin" value="{{ old('periodo_fin', $plan->periodo_fin) }}" class="w-full border rounded p-2" required></div>
            </div>
            <div class="bg-gray-50 rounded p-3">
                <p class="text-xs text-gray-500 uppercase font-semibold">Estado actual</p>
                @if($plan->estado === 'formulado')
                    <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-800">Formulado</span>
                @elseif($plan->estado === 'en_revision')
                    <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">En Revision</span>
                @elseif($plan->estado === 'validado')
                    <span class="px-2 py-1 rounded text-xs bg-purple-100 text-purple-800">Validado</span>
                @else
                    <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">Aprobado</span>
                @endif
            </div>
        </div>

        <!-- PASO 2: Objetivos estrategicos (OEI) -->
        <div x-ref="paso2" x-show="paso === 2" x-cloak class="bg-white rounded-lg shadow p-6 space-y-4">
            <h3 class="font-semibold text-gray-700 border-b pb-2">Objetivos Estrategicos Institucionales</h3>
            <div>
                <div x-ref="oeis" class="bg-gray-50 rounded p-3 max-h-72 overflow-y-auto border">
                    <p x-show="!entidad" class="text-sm text-gray-500">Seleccione primero una entidad en el paso 1.</p>
                    @if($objetivos->count() > 0)
                        @foreach($objetivos as $o)
                        <label x-show="entidad === '{{ $o->entidad_id }}'" class="flex items-center gap-2 mb-1 cursor-pointer">
                            <input type="checkbox" name="objetivo_ids[]" value="{{ $o->id }}" data-entidad="{{ $o->entidad_id }}" {{ $plan->objetivosEstrategicos->contains($o->id) ? 'checked' : '' }}>
                            <span class="text-sm"><strong>{{ $o->codigo }}</strong> - {{ $o->descripcion }}</span>
                        </label>
                        @endforeach
                    @else
                        <p class="text-sm text-gray-500">No hay objetivos estrategicos.</p>
                    @endif
                </div>
                @error('objetivo_ids')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <!-- PASO 3: ODS y PND -->
        <div x-ref="paso3" x-show="paso === 3" x-cloak class="bg-white rounded-lg shadow p-6 space-y-4">
            <h3 class="font-semibold text-gray-700 border-b pb-2">Alineacion con ODS y PND</h3>
            <div>
                <label class="block text-sm font-medium mb-2">ODS Alineados</label>
                <div class="bg-gray-50 rounded p-3 max-h-60 overflow-y-auto border">
                    @foreach($ods as $o)
                    <label class="flex items-center gap-2 mb-1 cursor-pointer">
                        <input type="checkbox" name="ods_ids[]" value="{{ $o->id }}" {{ $plan->ods->contains($o->id) ? 'checked' : '' }}>
                        <span class="text-sm"><strong>{{ $o->codigo }}</strong> - {{ $o->nombre }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">PND Alineados</label>
                <div class="bg-gray-50 rounded p-3 max-h-60 overflow-y-auto border">
                    @foreach($pdns as $p)
                    <label class="flex items-center gap-2 mb-1 cursor-pointer">
                        <input type="checkbox" name="pdn_ids[]" value="{{ $p->id }}" {{ $plan->pdns->contains($p->id) ? 'checked' : '' }}>
                        <span class="text-sm"><strong>{{ $p->codigo }}</strong> - {{ $p->nombre }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex justify-between items-center bg-white rounded-lg shadow p-4">
            <a href="{{ route('planes.index') }}"
               class="border border-gray-300 bg-white text-gray-700 px-4 py-2 rounded hover:bg-gray-50">
                Cancelar
            </a>
            <div class="flex gap-2">
                <button type="button" x-show="paso > 1" x-cloak @click="paso--"
                        class="border border-blue-600 text-blue-700 bg-white px-4 py-2 rounded hover:bg-blue-50">
                    ← Anterior
                </button>
                <button type="button" x-show="paso < 3" @click="siguiente()"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Siguiente →
                </button>
                <button type="submit" x-show="paso === 3" x-cloak
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Actualizar plan
                </button>
            </div>
        </div>
</x-app-layout>