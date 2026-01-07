<?php

namespace App\Http\Controllers;

use App\Models\AeEvent;
use App\Models\AeRegistration;
use App\Http\Requests\AeRegistrationRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Request;


class AeRegistrationController extends Controller
{
    public function index(AeRegistrationRequest $request)
    {
        $search = $request->input('search');
        $query = AeRegistration::with(['user', 'event.category']);

        if ($search) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })->orWhereHas('event', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $upcomingCount = (clone $query)->whereHas('event', function ($q) {
            $q->where('start_date', '>', now());
        })->count();

        $pastCount = (clone $query)->whereHas('event', function ($q) {
            $q->where('start_date', '<=', now());
        })->count();

        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('Ae-admin.registrations', compact('registrations', 'upcomingCount', 'pastCount'));
    }
    public function store(AeRegistrationRequest $request)
    {
        $event = AeEvent::findOrFail($request->event_id);

        // Vérifier si l'événement est complet
        if ($event->isFull()) {
            return back()->with('error', 'Désolé, cet événement est complet.');
        }

        // Vérifier si l'utilisateur est déjà inscrit
        $alreadyRegistered = AeRegistration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Créer l'inscription
        AeRegistration::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Inscription réussie !');
    }

    // Se désinscrire d'un événement
    public function destroy(AeEvent $event)
    {
        $registration = AeRegistration::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$registration) {
            return back()->with('error', 'Vous n\'êtes pas inscrit à cet événement.');
        }

        $registration->delete();

        return back()->with('success', 'Désinscription réussie.');
    }

    // Mes inscriptions (utilisateur)
    public function myRegistrations()
    {
        $registrations = AeRegistration::with(['event.category'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Ae-user.registrations', compact('registrations'));
    }
}
