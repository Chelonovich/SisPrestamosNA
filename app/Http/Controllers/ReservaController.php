<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Equipo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservaController extends Controller
{
    /**
     * Mostrar formulario para crear reserva
     */
    public function create($equipo_id)
    {
        $equipo = Equipo::findOrFail($equipo_id);
        return view('admin.reservas.create', compact('equipo'));
    }

    /**
     * Guardar reserva en la base de datos
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipo_id' => 'required|exists:equipos,id',
            'fecha_inicio' => 'required|date_format:Y-m-d\TH:i|after:now',
            'fecha_fin' => 'required|date_format:Y-m-d\TH:i|after:fecha_inicio',
            'notas' => 'nullable|string|max:500',
        ]);

        try {
            $equipo = Equipo::findOrFail($validated['equipo_id']);
            // No permitir reservas si el equipo está en mantenimiento
            if ($equipo->estado === 'en_mantenimiento') {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'No es posible reservar: el equipo está en mantenimiento.');
            }
            // Validación anti-overlap: no permitir otra reserva para el mismo equipo que se superponga en tiempo
            $conflict = Reserva::where('equipo_id', $validated['equipo_id'])
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->where(function ($query) use ($validated) {
                    // Rango de la nueva reserva se superpone si:
                    // nueva_inicio < otra_fin AND nueva_fin > otra_inicio
                    $query->where('fecha_inicio', '<', $validated['fecha_fin'])
                          ->where('fecha_fin', '>', $validated['fecha_inicio']);
                })
                ->exists();

            if ($conflict) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Ya existe una reserva para ese equipo en el horario seleccionado.');
            }

            // Crear la reserva
            $reserva = Reserva::create([
                'user_id' => Auth::id(),
                'equipo_id' => $validated['equipo_id'],
                'fecha_inicio' => $validated['fecha_inicio'],
                'fecha_fin' => $validated['fecha_fin'],
                'notas' => $validated['notas'] ?? null,
                'estado' => 'pendiente',
            ]);

            // Cambiar estado del equipo a 'reservado'
            $equipo->update(['estado' => 'reservado']);

            return redirect()->route('reservas.index')
                ->with('success', 'Reserva creada exitosamente')
                ->with('message', 'Tu reserva ha sido registrada y está pendiente de confirmación.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la reserva: ' . $e->getMessage());
        }
    }

    /**
     * Listar reservas del usuario autenticado
     */
    public function index()
    {
        $user = Auth::user();

        // Parámetros de filtro
        $estado = request()->query('estado'); // pendiente, confirmada, cancelada
        $userIdFilter = request()->query('user_id');
        $dateFrom = request()->query('date_from');
        $dateTo = request()->query('date_to');
        $perPage = (int) request()->query('per_page', 15);

        $query = Reserva::with(['usuario', 'equipo'])->orderBy('fecha_inicio', 'desc');

        // Si no es admin/encargado, restringir a sus propias reservas
        if (! ($user && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']))) {
            $query->where('user_id', Auth::id());
        } else {
            // Si admin/encargado puede filtrar por usuario
            if ($userIdFilter) {
                $query->where('user_id', $userIdFilter);
            }
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        // Normalizar filtros de fecha (esperamos formato datetime-local: Y-m-d\TH:i)
        if ($dateFrom) {
            try {
                $dtFrom = Carbon::createFromFormat('Y-m-d\TH:i', $dateFrom)->format('Y-m-d H:i:00');
                $query->where('fecha_inicio', '>=', $dtFrom);
            } catch (\Exception $e) {
                // Ignorar si no se puede parsear
            }
        }

        if ($dateTo) {
            try {
                $dtTo = Carbon::createFromFormat('Y-m-d\TH:i', $dateTo)->format('Y-m-d H:i:59');
                $query->where('fecha_fin', '<=', $dtTo);
            } catch (\Exception $e) {
                // Ignorar si no se puede parsear
            }
        }

        $reservas = $query->paginate($perPage)->withQueryString();

        // Si el usuario es admin o encargado, necesitamos la lista de usuarios para el filtro
        $usuarios = [];
        if ($user && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO'])) {
            $usuarios = \App\Models\User::orderBy('name')->get(['id','name','email']);
        }

        return view('admin.reservas.index', compact('reservas', 'usuarios'));
    }

    /**
     * Cancelar una reserva
     */
    public function destroy($id)
    {
        try {
            $reserva = Reserva::findOrFail($id);
            // Permitir cancelar si el usuario es ADMINISTRADOR o ENCARGADO, o si es el propietario de la reserva
            $user = Auth::user();
            $isAdminOrEncargado = $user && $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO']);
            $isOwner = $reserva->user_id === Auth::id();

            if (! $isAdminOrEncargado && ! $isOwner) {
                return redirect()->back()
                    ->with('error', 'No tienes permiso para cancelar esta reserva.');
            }

            // Si la reserva está confirmada, sólo ADMINISTRADOR o ENCARGADO pueden cancelarla
            if ($reserva->estado === 'confirmada' && ! $isAdminOrEncargado) {
                return redirect()->back()
                    ->with('error', 'No puedes cancelar una reserva confirmada. Contacta al administrador.');
            }

            // Cambiar estado del equipo de vuelta a 'disponible'
            $equipo = $reserva->equipo;
            $equipo->update(['estado' => 'disponible']);

            // Eliminar la reserva
            $reserva->delete();

            return redirect()->route('reservas.index')
                ->with('success', 'Reserva cancelada exitosamente');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al cancelar la reserva: ' . $e->getMessage());
        }
    }

    /**
     * Confirmar una reserva (solo ADMINISTRADOR o ENCARGADO)
     */
    public function confirm($id)
    {
        try {
            $user = Auth::user();
            if (! $user || ! $user->hasAnyRole(['ADMINISTRADOR', 'ENCARGADO'])) {
                return redirect()->back()->with('error', 'No tienes permiso para confirmar reservas.');
            }

            $reserva = Reserva::findOrFail($id);

            if ($reserva->estado !== 'pendiente') {
                return redirect()->back()->with('error', 'Solo se pueden confirmar reservas en estado pendiente.');
            }

            $reserva->estado = 'confirmada';
            $reserva->save();

            return redirect()->route('reservas.index')->with('success', 'Reserva confirmada correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al confirmar la reserva: ' . $e->getMessage());
        }
    }
}
