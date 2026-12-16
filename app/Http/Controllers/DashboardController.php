<?php
namespace App\Http\Controllers;

use App\Models\{Plan, Programa, Proyecto, ObjetivoEstrategico, Ods, Pdn};

class DashboardController extends Controller {
    public function index() {
        // 1. Totales de cada modulo
        $totales = [
            'planes'    => Plan::count(),
            'programas' => Programa::count(),
            'proyectos' => Proyecto::count(),
            'objetivos' => ObjetivoEstrategico::count(),
            'ods'       => Ods::count(),
            'pnd'       => Pdn::count(),
        ];

        // 2. Cantidad de planes y proyectos por estado
        $planesPorEstado = Plan::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')->pluck('total', 'estado')->toArray();
        $proyectosPorEstado = Proyecto::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')->pluck('total', 'estado')->toArray();

        // 3. Pendientes segun el rol
        $rol = auth()->user()->rol?->nombre;
        $pendientes = match ($rol) {
            'Técnico de Planificación' => [
                'total' => Plan::where('estado', 'formulado')->count() + Proyecto::where('estado', 'formulado')->count(),
                'texto' => 'Planes y proyectos formulados por enviar a revision',
            ],
            'Revisor Institucional' => [
                'total' => Plan::where('estado', 'en_revision')->count() + Proyecto::where('estado', 'en_revision')->count(),
                'texto' => 'Planes y proyectos pendientes de revision',
            ],
            'Autoridad Validante' => [
                'total' => Plan::where('estado', 'validado')->count() + Proyecto::where('estado', 'validado')->count(),
                'texto' => 'Planes y proyectos pendientes de aprobacion',
            ],
            default => null,
        };

        return view('dashboard', compact('totales', 'planesPorEstado', 'proyectosPorEstado', 'rol', 'pendientes'));
    }
}