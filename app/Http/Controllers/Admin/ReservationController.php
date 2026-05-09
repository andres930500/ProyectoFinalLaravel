<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReservationController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['estado', 'espacio']);

        $reservations = Reservation::query()
            ->with('space:id,name,slug,type')
            ->when($filters['estado'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['espacio'] ?? null, fn ($query, string $space) => $query->whereHas('space', fn ($spaceQuery) => $spaceQuery->where('slug', $space)))
            ->latest('reservation_date')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Admin/Reservations/Index', [
            'reservations' => $reservations,
            'filters' => $filters,
            'statuses' => Reservation::STATUSES,
            'spaces' => \App\Models\Space::query()->orderBy('name')->get(['name', 'slug']),
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Reservation::STATUSES)],
        ]);

        $reservation->update($validated);

        return back()->with('flash.banner', 'Estado de la reserva actualizado.');
    }
}
