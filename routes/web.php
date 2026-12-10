<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{RolController, EntidadController, PlanController,
    ObjetivoEstrategicoController, ProgramaController, ProyectoController,
    MetaController, IndicadorController, AuditoriaController};

Route::get('/', fn() => redirect('/dashboard'));

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // Solo Administrador
    Route::middleware('rol:Administrador')->group(function () {
        Route::resource('roles', RolController::class);
        Route::resource('entidades', EntidadController::class);
        Route::get('usuarios', [\App\Http\Controllers\UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('usuarios/create', [\App\Http\Controllers\UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('usuarios', [\App\Http\Controllers\UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('usuarios/{usuario}/edit', [\App\Http\Controllers\UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('usuarios/{usuario}', [\App\Http\Controllers\UsuarioController::class, 'update'])->name('usuarios.update');
    });

    // Administrador y Tecnico
    Route::middleware('rol:Administrador,Técnico de Planificación')->group(function () {
        Route::resource('metas', MetaController::class);
        Route::resource('indicadores', IndicadorController::class);
        Route::resource('objetivos', ObjetivoEstrategicoController::class);
        Route::resource('programas', ProgramaController::class);
        Route::get('planes/{id}/actividades', [\App\Http\Controllers\PlanActividadController::class, 'index'])->name('planes.actividades.index');
        Route::post('planes/{id}/actividades', [\App\Http\Controllers\PlanActividadController::class, 'store'])->name('planes.actividades.store');
        Route::delete('actividades/{actividad}', [\App\Http\Controllers\PlanActividadController::class, 'destroy'])->name('actividades.destroy');
    });

    // Planes y Proyectos: crear, editar y eliminar (solo Administrador y Técnico)
    Route::middleware('rol:Administrador,Técnico de Planificación')->group(function () {
        Route::resource('planes', PlanController::class)->except(['index', 'show']);
        Route::resource('proyectos', ProyectoController::class)->except(['index', 'show']);
    });

    // Planes y Proyectos: solo consultar (los 4 roles del flujo)
    Route::middleware('rol:Administrador,Técnico de Planificación,Revisor Institucional,Autoridad Validante')->group(function () {
        Route::resource('planes', PlanController::class)->only(['index', 'show']);
        Route::resource('proyectos', ProyectoController::class)->only(['index', 'show']);
    });

    // Flujo de aprobacion de planes
    Route::post('planes/{plan}/enviar-revision', [PlanController::class, 'enviarRevision'])
        ->name('planes.enviarRevision')
        ->middleware('rol:Administrador,Técnico de Planificación');
    Route::post('planes/{plan}/validar', [PlanController::class, 'validar'])
        ->name('planes.validar')
        ->middleware('rol:Administrador,Revisor Institucional');
    Route::post('planes/{plan}/aprobar', [PlanController::class, 'aprobar'])
        ->name('planes.aprobar')
        ->middleware('rol:Administrador,Autoridad Validante');
    Route::post('planes/{plan}/devolver', [PlanController::class, 'devolver'])
        ->name('planes.devolver')
        ->middleware('rol:Administrador,Revisor Institucional,Autoridad Validante');

    // Flujo de aprobacion de proyectos
    Route::post('proyectos/{proyecto}/enviar-revision', [ProyectoController::class, 'enviarRevision'])
        ->name('proyectos.enviarRevision')
        ->middleware('rol:Administrador,Técnico de Planificación');
    Route::post('proyectos/{proyecto}/validar', [ProyectoController::class, 'validar'])
        ->name('proyectos.validar')
        ->middleware('rol:Administrador,Revisor Institucional');
    Route::post('proyectos/{proyecto}/aprobar', [ProyectoController::class, 'aprobar'])
        ->name('proyectos.aprobar')
        ->middleware('rol:Administrador,Autoridad Validante');
    Route::post('proyectos/{proyecto}/devolver', [ProyectoController::class, 'devolver'])
        ->name('proyectos.devolver')
        ->middleware('rol:Administrador,Revisor Institucional,Autoridad Validante');

    // ODS y PDN
    Route::get('ods', [\App\Http\Controllers\OdsController::class, 'index'])->name('ods.index');
    Route::get('ods/{ods}', [\App\Http\Controllers\OdsController::class, 'show'])->name('ods.show');
    Route::get('pdn', [\App\Http\Controllers\PdnController::class, 'index'])->name('pdn.index');
    Route::get('pdn/{pdn}', [\App\Http\Controllers\PdnController::class, 'show'])->name('pdn.show');

    // Auditoria y Reportes
    Route::middleware('rol:Administrador,Auditor')->group(function () {
        Route::resource('auditorias', AuditoriaController::class)->only(['index', 'show']);
        Route::get('reportes', [\App\Http\Controllers\ReporteController::class, 'index'])->name('reportes.index');
        Route::get('reportes/planes/pdf', [\App\Http\Controllers\ReporteController::class, 'planespdf'])->name('reportes.planes.pdf');
        Route::get('reportes/planes/csv', [\App\Http\Controllers\ReporteController::class, 'planescsv'])->name('reportes.planes.csv');
        Route::get('reportes/proyectos/pdf', [\App\Http\Controllers\ReporteController::class, 'proyectospdf'])->name('reportes.proyectos.pdf');
        Route::get('reportes/proyectos/csv', [\App\Http\Controllers\ReporteController::class, 'proyectoscsv'])->name('reportes.proyectos.csv');
        Route::get('reportes/objetivos/pdf', [\App\Http\Controllers\ReporteController::class, 'objetivospdf'])->name('reportes.objetivos.pdf');
        Route::get('reportes/objetivos/csv', [\App\Http\Controllers\ReporteController::class, 'objetivoscsv'])->name('reportes.objetivos.csv');
        Route::get('reportes/ods/pdf', [\App\Http\Controllers\ReporteController::class, 'odspdf'])->name('reportes.ods.pdf');
        Route::get('reportes/ods/csv', [\App\Http\Controllers\ReporteController::class, 'odscsv'])->name('reportes.ods.csv');
        Route::get('reportes/auditoria/pdf', [\App\Http\Controllers\ReporteController::class, 'auditoriapdf'])->name('reportes.auditoria.pdf');
        Route::get('reportes/auditoria/csv', [\App\Http\Controllers\ReporteController::class, 'auditoriacsv'])->name('reportes.auditoria.csv');
        Route::get('reportes/entidades/pdf', [\App\Http\Controllers\ReporteController::class, 'entidadespdf'])->name('reportes.entidades.pdf');
        Route::get('reportes/entidades/csv', [\App\Http\Controllers\ReporteController::class, 'entidadescsv'])->name('reportes.entidades.csv');
        Route::get('reportes/actividad-usuario/pdf', [\App\Http\Controllers\ReporteController::class, 'actividadusuariopdf'])->name('reportes.actividad.pdf');
        Route::get('reportes/actividad-usuario/csv', [\App\Http\Controllers\ReporteController::class, 'actividadusuariocsv'])->name('reportes.actividad.csv');
    });

    // Perfil
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';