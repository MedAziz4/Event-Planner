@extends('Ae-layouts.Ae-app')

@section('title', $event->title . ' - Event Planner')

@section('content')
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-12">

        <div class="mb-10 flex flex-wrap justify-between items-center gap-4">
            <a href="{{ route('Ae.events.index') }}"
                class="group flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.3em] text-[#112A46] hover:text-[#ACC8E5] transition-all">
                <div
                    class="w-8 h-8 rounded-full border border-gray-100 flex items-center justify-center group-hover:bg-[#112A46] group-hover:text-white transition-all">
                    <i class="fas fa-arrow-left"></i>
                </div>
                RETOUR À LA LISTE DES ÉVÉNEMENTS

            </a>
            <div class="flex gap-2">
                <span
                    class="px-4 py-1.5 bg-[#ACC8E5]/10 text-[#112A46] rounded-full text-[10px] font-black uppercase tracking-widest border border-[#ACC8E5]/20">
                    {{ $event->category->name }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

            <div class="lg:col-span-8 space-y-12">

                <div
                    class="relative rounded-[3rem] overflow-hidden shadow-[0_40px_80px_rgba(17,42,70,0.15)] bg-white group">
                    @if ($event->image)
                        <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                            class="w-full h-[500px] object-cover transition-transform duration-1000 group-hover:scale-105">
                    @else
                        <div
                            class="w-full h-[500px] bg-gradient-to-br from-[#112A46] to-[#ACC8E5] flex items-center justify-center">
                            <i class="fas fa-thin fa-sparkles text-white/20 text-9xl"></i>
                        </div>
                    @endif

                    <div class="absolute top-8 right-8">
                        <div class="bg-white/90 backdrop-blur-md px-8 py-4 rounded-3xl shadow-2xl border border-white">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Accès</p>
                            <p class="text-2xl font-black text-[#112A46]">
                                {{ $event->is_free ? 'OFFERT' : number_format($event->price, 0) . ' DT' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <h1 class="display-font text-5xl lg:text-7xl text-[#112A46] leading-tight">{{ $event->title }}</h1>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 py-8 border-y border-gray-100">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Date</p>
                            <p class="font-bold text-[#112A46]">{{ $event->start_date->translatedFormat('d F Y') }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Heure</p>
                            <p class="font-bold text-[#112A46]">{{ $event->start_date->format('H:i') }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Lieu</p>
                            <p class="font-bold text-[#112A46]">{{ $event->place }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black uppercase tracking-widest text-gray-400">Organisé par</p>
                            <p class="font-bold text-[#ACC8E5]">{{ $event->creator->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="prose prose-lg max-w-none">
                    <h3 class="display-font text-3xl text-[#112A46] mb-6">À propos de l'événement</h3>
                    <p class="text-gray-500 leading-relaxed text-lg whitespace-pre-line">
                        {{ $event->description }}
                    </p>
                </div>
            </div>

            <div class="lg:col-span-4">
                <div class="sticky top-12 space-y-8">

                    <div
                        class="bg-[#112A46] rounded-[2.5rem] p-8 shadow-[0_30px_60px_rgba(17,42,70,0.3)] text-white relative overflow-hidden">
                        <div class="relative z-10 space-y-8">
                            <div>
                                <div class="flex justify-between items-end mb-4">
                                    <div>
                                        <span
                                            class="flex items-center text-[9px] font-black uppercase tracking-[0.2em] text-[#ACC8E5]/60 mb-1">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 mr-2 animate-pulse"></span>
                                            Disponibilité Temps Réel
                                        </span>
                                        <h3 class="text-4xl font-black tracking-tighter">
                                            {{ $event->availableSeats() }}
                                            <span class="text-sm font-medium text-[#ACC8E5]/50 italic">places</span>
                                        </h3>
                                    </div>
                                    <span class="text-[10px] font-mono font-bold text-[#ACC8E5]">
                                        {{ number_format(($event->availableSeats() / $event->capacity) * 100, 0) }}% LIBRE
                                    </span>
                                </div>

                                <div class="flex gap-1 h-8">
                                    @php
                                        $reserved = $event->capacity - $event->availableSeats();
                                        $percentage = ($reserved / $event->capacity) * 100;
                                        $activeDots = ceil($percentage / 5);
                                    @endphp
                                    @for ($i = 1; $i <= 20; $i++)
                                        <div
                                            class="flex-1 rounded-sm transition-all duration-700 {{ $i <= $activeDots ? 'bg-[#ACC8E5]' : 'bg-white/5' }}">
                                        </div>
                                    @endfor
                                </div>
                            </div>

                            <div class="pt-4">
                                @guest
                                    <a href="{{ route('Ae.login') }}"
                                        class="w-full block bg-white text-[#112A46] py-5 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] text-center hover:bg-[#ACC8E5] transition-all">
                                        Connexion requise
                                    </a>
                                @else
                                    @if ($isRegistered)
                                        <div class="space-y-4">
                                            <div
                                                class="w-full bg-[#ACC8E5]/20 border border-[#ACC8E5]/30 py-4 rounded-2xl text-[#ACC8E5] text-center text-xs font-bold uppercase tracking-widest">
                                                <i class="fas fa-check-circle mr-2"></i> Vous êtes inscrit
                                            </div>
                                            <form method="POST" action="{{ route('Ae.registrations.destroy', $event) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    class="w-full text-white/40 hover:text-red-400 text-[10px] font-black uppercase tracking-widest transition">
                                                    Se désister de l'événement
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($event->isFull())
                                        <div
                                            class="w-full bg-red-500/10 border border-red-500/20 py-5 rounded-2xl text-red-500 text-center text-xs font-bold uppercase tracking-widest">
                                            Événement Complet
                                        </div>
                                    @else
                                        <form method="POST" action="{{ route('Ae.registrations.store') }}">
                                            @csrf
                                            <input type="hidden" name="event_id" value="{{ $event->id }}">
                                            <button type="submit"
                                                class="w-full bg-[#ACC8E5] text-[#112A46] py-5 rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-white hover:scale-[1.02] transition-all duration-300">
                                                Réserver ma place
                                            </button>
                                        </form>
                                    @endif
                                @endguest
                            </div>

                            <p class="text-[9px] text-center text-white/30 uppercase font-bold tracking-widest">
                                {{ $reserved }} réservations confirmées sur {{ $event->capacity }}
                            </p>
                        </div>

                        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-[#ACC8E5]/5 rounded-full blur-3xl"></div>
                    </div>

                    <div class="bg-gray-50 rounded-[2.5rem] p-8 border border-gray-100">
                        <h4
                            class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-6 flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-[#ACC8E5]"></i> Localisation
                        </h4>
                        <p class="font-bold text-[#112A46] mb-2">{{ $event->place }}</p>
                        <p class="text-sm text-gray-400 mb-6">Consultez votre billet après inscription pour l'adresse exacte
                            et les détails d'accès.</p>
                        <div
                            class="h-32 bg-gray-100 rounded-2xl flex items-center justify-center border border-dashed border-gray-200">
                            <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest italic">Carte non
                                disponible</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
