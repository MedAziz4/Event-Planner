<?php

namespace App\Http\Controllers;

use App\Models\AeEvent;
use App\Models\AeCategory;
use App\Http\Requests\AeEventRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; 

class AeEventController extends Controller
{
    // Page publique: liste des événements
    public function index(Request $request)
    {
        $query = AeEvent::with(['category', 'creator'])
            ->where('status', 'active');

        // Recherche
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%')
                    ->orWhere('place', 'like', '%' . $request->search . '%');
            });
        }

        // Filtre par catégorie
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Filtre par prix
        if ($request->has('price_filter')) {
            if ($request->price_filter == 'free') {
                $query->where('is_free', true);
            } elseif ($request->price_filter == 'paid') {
                $query->where('is_free', false);
            }
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(9);
        $categories = AeCategory::all();

        return view('Ae-events.index', compact('events', 'categories'));
    }

    // Détail d'un événement
    public function show(AeEvent $event)
    {
        $event->load(['category', 'creator', 'registrations']);
        $isRegistered = false;
        
        if (Auth::check()) {
            $isRegistered = $event->registeredUsers()
                ->where('user_id', Auth::id())
                ->exists();
        }

        return view('Ae-events.show', compact('event', 'isRegistered'));
    }

    // Admin: liste des événements
    public function adminIndex()
    {
        $events = AeEvent::with(['category', 'creator'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('Ae-admin.events.index', compact('events'));
    }

    // Admin: formulaire de création
    public function create()
    {
        $categories = AeCategory::all();
        return view('Ae-admin.events.create', compact('categories'));
    }

    // Admin: enregistrer un événement
    public function store(AeEventRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        AeEvent::create($data);

        return redirect()->route('Ae.admin.events.index')
            ->with('success', 'Événement créé avec succès.');
    }

    // Admin: formulaire d'édition
    public function edit(AeEvent $event)
    {
        $categories = AeCategory::all();
        return view('Ae-admin.events.edit', compact('event', 'categories'));
    }

    // Admin: mettre à jour un événement
    public function update(AeEventRequest $request, AeEvent $event)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($event->image) {
                Storage::disk('public')->delete($event->image);
            }
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('Ae.admin.events.index')
            ->with('success', 'Événement modifié avec succès.');
    }

    // Admin: supprimer un événement
    public function destroy(AeEvent $event)
    {
        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('Ae.admin.events.index')
            ->with('success', 'Événement supprimé avec succès.');
    }
}