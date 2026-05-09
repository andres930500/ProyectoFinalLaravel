<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Space;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'metrics' => [
                'spaces' => Space::count(),
                'available_spaces' => Space::where('is_available', true)->count(),
                'reservations' => Reservation::count(),
                'pending_reservations' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
            ],
            'latestReservations' => Reservation::query()
                ->with('space:id,name,slug')
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
