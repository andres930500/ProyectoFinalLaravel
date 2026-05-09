<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Space;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PublicSpaceController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['tipo', 'disponibilidad']);

        $spaces = Space::query()
            ->when($filters['tipo'] ?? null, fn ($query, string $type) => $query->where('type', $type))
            ->when(($filters['disponibilidad'] ?? null) === 'disponible', fn ($query) => $query->where('is_available', true))
            ->orderBy('name')
            ->get()
            ->map(fn (Space $space) => $this->spaceResource($space));

        return Inertia::render('Spaces/Index', [
            'spaces' => $spaces,
            'filters' => $filters,
            'types' => Space::query()->orderBy('type')->pluck('type')->unique()->values(),
        ]);
    }

    public function show(Space $space): Response
    {
        return Inertia::render('Spaces/Show', [
            'space' => $this->spaceResource($space),
        ]);
    }

    public function createReservation(Space $space): Response
    {
        abort_unless($space->is_available, 404);

        return Inertia::render('Reservations/Create', [
            'space' => $this->spaceResource($space),
        ]);
    }

    public function storeReservation(Request $request, Space $space): RedirectResponse
    {
        abort_unless($space->is_available, 404);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'equipo' => ['nullable', 'string', 'max:255'],
            'fecha' => ['required', 'date'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'hora_fin' => ['required', 'date_format:H:i', 'after:hora_inicio'],
            'asistentes' => ['required', 'integer', 'min:1', 'max:'.$space->capacity],
            'comentarios' => ['nullable', 'string', 'max:1000'],
        ]);

        $hasOverlap = $space->reservations()
            ->where('reservation_date', $validated['fecha'])
            ->whereIn('status', [Reservation::STATUS_PENDING, Reservation::STATUS_APPROVED])
            ->where('starts_at', '<', $validated['hora_fin'])
            ->where('ends_at', '>', $validated['hora_inicio'])
            ->exists();

        if ($hasOverlap) {
            throw ValidationException::withMessages([
                'hora_inicio' => 'La cancha ya tiene una reserva pendiente o aprobada en ese horario.',
            ]);
        }

        $space->reservations()->create([
            'requester_name' => $validated['nombre'],
            'requester_email' => $validated['email'],
            'requester_phone' => $validated['telefono'] ?? null,
            'team_name' => $validated['equipo'] ?? null,
            'reservation_date' => $validated['fecha'],
            'starts_at' => $validated['hora_inicio'],
            'ends_at' => $validated['hora_fin'],
            'attendees' => $validated['asistentes'],
            'comments' => $validated['comentarios'] ?? null,
            'status' => Reservation::STATUS_PENDING,
        ]);

        return redirect()
            ->route('spaces.show', $space)
            ->with('flash.banner', 'Solicitud de reserva recibida.');
    }

    private function spaceResource(Space $space): array
    {
        return [
            'id' => $space->id,
            'slug' => $space->slug,
            'nombre' => $space->name,
            'tipo' => $space->type,
            'capacidad' => $space->capacity,
            'descripcion' => $space->description,
            'reglas_uso' => $space->usage_rules ?? [],
            'disponible' => $space->is_available,
            'disponibilidad' => $space->availability,
            'ubicacion' => $space->location,
            'precio_hora' => $space->price_per_hour,
            'iluminacion' => $space->has_lighting,
        ];
    }
}
