<?php
namespace App\Http\Controllers;
use App\Models\{Plan, Proyecto, ObjetivoEstrategico, Ods, Entidad, Auditoria};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteController extends Controller {

    public function index() {
        $entidades = Entidad::all();
        $usuarios = \App\Models\User::with('rol')->get();
        return view('reportes.index', compact('entidades', 'usuarios'));
    }

    // REPORTE INTEGRAL: recibe el formulario unico y llama al reporte elegido
    public function generar(Request $request) {
        $request->validate([
            'reporte'     => 'required|in:planes,proyectos,objetivos,entidades,ods,auditoria,actividad',
            'formato'     => 'required|in:pdf,csv',
            'fecha_desde' => 'nullable|date',
            'fecha_hasta' => 'nullable|date',
        ]);
        if ($request->fecha_desde && $request->fecha_hasta && $request->fecha_hasta < $request->fecha_desde) {
            return back()->withInput()->withErrors(['fecha_hasta' => 'La fecha "Hasta" debe ser igual o posterior a la fecha "Desde".']);
        }

        $pdf = $request->formato === 'pdf';
        return match ($request->reporte) {
            'planes'    => $pdf ? $this->planespdf($request)           : $this->planescsv($request),
            'proyectos' => $pdf ? $this->proyectospdf($request)        : $this->proyectoscsv($request),
            'objetivos' => $pdf ? $this->objetivospdf($request)        : $this->objetivoscsv($request),
            'entidades' => $pdf ? $this->entidadespdf($request)        : $this->entidadescsv($request),
            'ods'       => $pdf ? $this->odspdf()                      : $this->odscsv(),
            'auditoria' => $pdf ? $this->auditoriapdf($request)        : $this->auditoriacsv($request),
            'actividad' => $pdf ? $this->actividadusuariopdf($request) : $this->actividadusuariocsv($request),
        };
    }

    // Filtro de fechas comun para todos los reportes
    private function filtrarFechas($query, Request $request, string $columna = 'created_at') {
        if ($request->fecha_desde) $query->whereDate($columna, '>=', $request->fecha_desde);
        if ($request->fecha_hasta) $query->whereDate($columna, '<=', $request->fecha_hasta);
        return $query;
    }

    // PLANES
    public function planespdf(Request $request) {
        $query = $this->filtrarFechas(Plan::with('entidad'), $request);
        if ($request->entidad_id) $query->where('entidad_id', $request->entidad_id);
        if ($request->estado) $query->where('estado', $request->estado);
        $planes = $query->get();
        $pdf = Pdf::loadView('reportes.planes_pdf', compact('planes'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_planes.pdf');
    }
    public function planescsv(Request $request) {
        $query = $this->filtrarFechas(Plan::with('entidad'), $request);
        if ($request->entidad_id) $query->where('entidad_id', $request->entidad_id);
        if ($request->estado) $query->where('estado', $request->estado);
        $planes = $query->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_planes.csv'];
        $callback = function() use ($planes) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Codigo','Nombre','Entidad','Periodo Inicio','Periodo Fin','Estado']);
            foreach ($planes as $p) {
                fputcsv($file, [$p->codigo, $p->nombre, $p->entidad->nombre ?? 'N/A', $p->periodo_inicio, $p->periodo_fin, $p->estado]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // PROYECTOS
    public function proyectospdf(Request $request) {
        $query = $this->filtrarFechas(Proyecto::with('programa'), $request);
        if ($request->estado) $query->where('estado', $request->estado);
        if ($request->tipo) $query->where('tipo', $request->tipo);
        $proyectos = $query->get();
        $pdf = Pdf::loadView('reportes.proyectos_pdf', compact('proyectos'))->setPaper('a4', 'landscape');
        return $pdf->download('reporte_proyectos.pdf');
    }
    public function proyectoscsv(Request $request) {
        $query = $this->filtrarFechas(Proyecto::with('programa'), $request);
        if ($request->estado) $query->where('estado', $request->estado);
        if ($request->tipo) $query->where('tipo', $request->tipo);
        $proyectos = $query->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_proyectos.csv'];
        $callback = function() use ($proyectos) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Codigo','Nombre','Programa','Tipo','Presupuesto','Ejecutado','Inicio','Fin','Estado']);
            foreach ($proyectos as $p) {
                fputcsv($file, [$p->codigo, $p->nombre, $p->programa->nombre ?? 'N/A', $p->tipo, $p->presupuesto, $p->presupuesto_ejecutado, $p->fecha_inicio, $p->fecha_fin, $p->estado]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // OBJETIVOS
    public function objetivospdf(Request $request) {
        $query = $this->filtrarFechas(ObjetivoEstrategico::with('entidad'), $request);
        if ($request->entidad_id) $query->where('entidad_id', $request->entidad_id);
        if ($request->estado) $query->where('estado', $request->estado);
        $objetivos = $query->get();
        $pdf = Pdf::loadView('reportes.objetivos_pdf', compact('objetivos'));
        return $pdf->download('reporte_objetivos.pdf');
    }
    public function objetivoscsv(Request $request) {
        $query = $this->filtrarFechas(ObjetivoEstrategico::with('entidad'), $request);
        if ($request->entidad_id) $query->where('entidad_id', $request->entidad_id);
        if ($request->estado) $query->where('estado', $request->estado);
        $objetivos = $query->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_objetivos.csv'];
        $callback = function() use ($objetivos) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Codigo','Descripcion','Entidad','Estado','Fecha Registro']);
            foreach ($objetivos as $o) {
                fputcsv($file, [$o->codigo, $o->descripcion, $o->entidad->nombre ?? 'N/A', $o->estado, $o->fecha_registro]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // ODS (catalogo: no se filtra por fechas)
    public function odspdf() {
        $ods = Ods::with('metas.indicadores')->get();
        $pdf = Pdf::loadView('reportes.ods_pdf', compact('ods'));
        return $pdf->download('reporte_ods.pdf');
    }
    public function odscsv() {
        $ods = Ods::with('metas')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_ods.csv'];
        $callback = function() use ($ods) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Codigo ODS','Nombre ODS','Codigo Meta','Descripcion Meta']);
            foreach ($ods as $o) {
                foreach ($o->metas as $meta) {
                    fputcsv($file, [$o->codigo, $o->nombre, $meta->codigo, $meta->descripcion]);
                }
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // AUDITORIA (se filtra por la fecha y hora de la accion)
    public function auditoriapdf(Request $request) {
        $query = $this->filtrarFechas(Auditoria::with('usuario'), $request, 'fecha_hora');
        if ($request->modulo) $query->where('modulo', $request->modulo);
        if ($request->accion) $query->where('accion', $request->accion);
        $auditorias = $query->latest('fecha_hora')->get();
        $pdf = Pdf::loadView('reportes.auditoria_pdf', compact('auditorias'));
        return $pdf->download('reporte_auditoria.pdf');
    }
    public function auditoriacsv(Request $request) {
        $query = $this->filtrarFechas(Auditoria::with('usuario'), $request, 'fecha_hora');
        if ($request->modulo) $query->where('modulo', $request->modulo);
        if ($request->accion) $query->where('accion', $request->accion);
        $auditorias = $query->latest('fecha_hora')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_auditoria.csv'];
        $callback = function() use ($auditorias) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Fecha/Hora','Usuario','Modulo','Accion']);
            foreach ($auditorias as $a) {
                fputcsv($file, [$a->fecha_hora, $a->usuario->name ?? 'N/A', $a->modulo, $a->accion]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // ENTIDADES
    public function entidadespdf(Request $request) {
        $query = $this->filtrarFechas(Entidad::query(), $request);
        if ($request->nivel_gobierno) $query->where('nivel_gobierno', $request->nivel_gobierno);
        if ($request->estado) $query->where('estado', $request->estado);
        $entidades = $query->get();
        $pdf = Pdf::loadView('reportes.entidades_pdf', compact('entidades'));
        return $pdf->download('reporte_entidades.pdf');
    }
    public function entidadescsv(Request $request) {
        $query = $this->filtrarFechas(Entidad::query(), $request);
        if ($request->nivel_gobierno) $query->where('nivel_gobierno', $request->nivel_gobierno);
        if ($request->estado) $query->where('estado', $request->estado);
        $entidades = $query->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_entidades.csv'];
        $callback = function() use ($entidades) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Codigo','Nombre','Sector','Subsector','Nivel Gobierno','Estado']);
            foreach ($entidades as $e) {
                fputcsv($file, [$e->codigo, $e->nombre, $e->sector, $e->subsector, $e->nivel_gobierno, $e->estado]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }

    // ACTIVIDAD POR USUARIO (se filtra por la fecha y hora de la accion)
    public function actividadusuariopdf(Request $request) {
        $query = $this->filtrarFechas(Auditoria::with('usuario'), $request, 'fecha_hora');
        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->modulo) $query->where('modulo', $request->modulo);
        $auditorias = $query->latest('fecha_hora')->get();
        $usuarios = \App\Models\User::all();
        $pdf = Pdf::loadView('reportes.actividad_usuario_pdf', compact('auditorias', 'usuarios', 'request'));
        return $pdf->download('reporte_actividad_usuario.pdf');
    }
    public function actividadusuariocsv(Request $request) {
        $query = $this->filtrarFechas(Auditoria::with('usuario'), $request, 'fecha_hora');
        if ($request->user_id) $query->where('user_id', $request->user_id);
        if ($request->modulo) $query->where('modulo', $request->modulo);
        $auditorias = $query->latest('fecha_hora')->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename=reporte_actividad_usuario.csv'];
        $callback = function() use ($auditorias) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Fecha/Hora','Usuario','Rol','Modulo','Accion']);
            foreach ($auditorias as $a) {
                fputcsv($file, [$a->fecha_hora, $a->usuario->name ?? 'N/A', $a->usuario->rol?->nombre ?? 'N/A', $a->modulo, $a->accion]);
            }
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
}