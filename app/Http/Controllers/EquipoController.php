<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Reserva;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Muestra una lista de todos los equipos.
     */
    public function index()
    {
        $equipos = Equipo::all();
        
        // Para cada equipo, verificar si tiene reservas activas/confirmadas
        $equipos->each(function ($equipo) {
            $tieneReserva = Reserva::where('equipo_id', $equipo->id)
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->exists();
            $equipo->tiene_reserva = $tieneReserva;
            
            // Cargar la reserva confirmada más próxima (solo confirmada)
            $reservaConfirmada = Reserva::where('equipo_id', $equipo->id)
                ->where('estado', 'confirmada')
                ->orderBy('fecha_inicio', 'asc')
                ->first();
            $equipo->reserva_confirmada = $reservaConfirmada;
            
            // Cargar préstamo activo (si está prestado en este momento)
            $prestamoActivo = \App\Models\Prestamo::where('equipo_id', $equipo->id)
                ->where('fecha_prestamo', '<=', \Carbon\Carbon::now())
                ->where('fecha_devolucion_programada', '>=', \Carbon\Carbon::now())
                ->orderBy('fecha_devolucion_programada', 'asc')
                ->first();
            $equipo->prestamo_activo = $prestamoActivo;
        });
        
        return view('admin.equipos.index', compact('equipos'));
    }

    /**
     * Muestra el formulario para crear un nuevo equipo.
     */
    public function create()
    {
        return view('admin.equipos.create');
    }

    /**
     * Almacena un equipo recién creado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_inventario' => 'required|string|unique:equipos,codigo_inventario|max:255',
        ]);

        Equipo::create([
            'nombre' => $request->nombre,
            'codigo_inventario' => $request->codigo_inventario,
            'estado' => 'disponible', // Estado inicial por defecto
        ]);

        return redirect()->route('equipos.index')->with('success', 'Equipo registrado exitosamente.');
        
    }

    /**
     * Muestra los detalles de un equipo específico.
     */
    public function show(Equipo $equipo)
    {
        // Verificar si tiene reservas activas
        $tieneReserva = Reserva::where('equipo_id', $equipo->id)
            ->whereIn('estado', ['pendiente', 'confirmada'])
            ->exists();
        $equipo->tiene_reserva = $tieneReserva;
        
        // Cargar la reserva confirmada más próxima
        $reservaConfirmada = Reserva::where('equipo_id', $equipo->id)
            ->where('estado', 'confirmada')
            ->orderBy('fecha_inicio', 'asc')
            ->first();
        $equipo->reserva_confirmada = $reservaConfirmada;
        
        return view('admin.equipos.show', compact('equipo'));
    }

    /**
     * Muestra el formulario para editar un equipo.
     */
    public function edit(Equipo $equipo)
    {
        return view('admin.equipos.edit', compact('equipo'));
    }

    /**
     * Actualiza un equipo en la base de datos.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'codigo_inventario' => 'required|string|unique:equipos,codigo_inventario,' . $equipo->id . '|max:255',
            'estado' => 'required|in:disponible,prestado,en_mantenimiento', // Asegúrate de que el estado sea válido
        ]);

        $equipo->update([
            'nombre' => $request->nombre,
            'codigo_inventario' => $request->codigo_inventario,
            'estado' => $request->estado,
        ]);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado exitosamente.');
    }

    /**
     * Enviar un equipo a mantenimiento (solo ADMINISTRADOR o ENCARGADO)
     */
    public function sendToMaintenance(Equipo $equipo)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO'])) {
            return redirect()->back()->with('error', 'No tienes permiso para realizar esta acción.');
        }

    // Cambiar estado
    $equipo->update(['estado' => 'en_mantenimiento']);

        // Cancelar reservas futuras pendientes o confirmadas
            \App\Models\Reserva::where('equipo_id', $equipo->id)
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->where('fecha_inicio', '>', \Carbon\Carbon::now())
                ->update(['estado' => 'cancelada']);

        return redirect()->route('equipos.index')->with('success', 'Equipo enviado a mantenimiento.');
    }

    /**
     * Cerrar mantenimiento y dejar disponible el equipo (solo ADMINISTRADOR o ENCARGADO)
     */
    public function closeMaintenance(Equipo $equipo)
    {
        $user = auth()->user();
        if (! $user || ! $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO'])) {
            return redirect()->back()->with('error', 'No tienes permiso para realizar esta acción.');
        }

        $equipo->update(['estado' => 'disponible']);
        return redirect()->route('equipos.index')->with('success', 'Mantenimiento cerrado. Equipo disponible.');
    }

    /**
     * Elimina un equipo de la base de datos.
     */
    public function destroy(Equipo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado exitosamente.');
    }
}