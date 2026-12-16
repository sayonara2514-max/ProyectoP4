<?php
namespace App\Http\Controllers;
use App\Models\Auditoria;
use Illuminate\Http\Request;

class AuditoriaController extends Controller {
    public function index(Request $request) {
        $query = Auditoria::with('usuario.rol')->latest('fecha_hora');

        // Filtros
        if ($request->modulo) $query->where('modulo', $request->modulo);
        if ($request->accion) $query->where('accion', $request->accion);
        if ($request->fecha_desde) $query->whereDate('fecha_hora', '>=', $request->fecha_desde);
        if ($request->fecha_hasta) $query->whereDate('fecha_hora', '<=', $request->fecha_hasta);

        // 20 por pagina; withQueryString mantiene los filtros al cambiar de pagina
        $auditorias = $query->paginate(20)->withQueryString();

        return view('auditorias.index', compact('auditorias'));
    }

    public function show(Auditoria $auditoria) {
        return view('auditorias.show', compact('auditoria'));
    }
}