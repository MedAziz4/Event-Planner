<?php

namespace App\Http\Controllers;

use App\Models\AeEvent;
use App\Models\AeCategory;
use App\Models\AeRegistration;
use App\Models\User;

class AeDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_events'        => AeEvent::count(),
            'active_events'       => AeEvent::where('status', 'active')->count(),
            'total_categories'    => AeCategory::count(),
            'total_users'         => User::where('role', 'user')->count(),
            'total_registrations' => AeRegistration::count(),
        ];

        $recentRegistrations = AeRegistration::with(['user', 'event'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('Ae-admin.dashboard', compact('stats', 'recentRegistrations'));
    }

    public function allRegistrations()
    {
        $registrations = AeRegistration::with(['user', 'event.category'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('Ae-admin.registrations', compact('registrations'));
    }
}
