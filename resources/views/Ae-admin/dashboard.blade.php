@extends('Ae-layouts.Ae-app')

@section('title', 'Dashboard Admin - Event Planner')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="bg-[#112A46] rounded-[3rem] shadow-2xl p-12 mb-10 text-white relative overflow-hidden border border-white/5">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="text-center md:text-left">
                <div class="flex items-center justify-center md:justify-start gap-3 mb-4">
                    <span class="h-[1px] w-8 bg-[#ACC8E5]"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.4em] text-[#ACC8E5]">Management</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-black mb-4 tracking-tighter">Console Admin</h1>
                <p class="text-lg text-[#ACC8E5]/60 font-medium italic">Pilotez vos expériences et analysez vos engagements.</p>
            </div>
            <div class="flex -space-x-3">
                <div class="w-12 h-12 rounded-full border-4 border-[#112A46] bg-[#ACC8E5] text-[#112A46] flex items-center justify-center font-black">A</div>
                <div class="w-12 h-12 rounded-full border-4 border-[#112A46] bg-blue-500 text-white flex items-center justify-center font-black">E</div>
                <div class="w-12 h-12 rounded-full border-4 border-[#112A46] bg-slate-800 flex items-center justify-center text-[10px] font-black text-[#ACC8E5]">+{{ $stats['total_users'] }}</div>
            </div>
        </div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-[#ACC8E5]/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="mb-12">
        <div class="flex items-center gap-3 overflow-x-auto pb-4 no-scrollbar">
            @php
                $tabs = [
                    ['route' => 'Ae.admin.dashboard', 'label' => 'Aperçu Global', 'icon' => 'fa-tachometer-alt'],
                    ['route' => 'Ae.admin.events.index', 'label' => 'Événements', 'icon' => 'fa-calendar-alt'],
                    ['route' => 'Ae.admin.categories.index', 'label' => 'Catégories', 'icon' => 'fa-tags'],
                    ['route' => 'Ae.admin.registrations', 'label' => 'Inscriptions', 'icon' => 'fa-list']
                ];
            @endphp

            @foreach($tabs as $tab)
                <a href="{{ route($tab['route']) }}" 
                   class="flex items-center gap-3 px-8 py-4 rounded-2xl transition-all duration-300 whitespace-nowrap {{ request()->routeIs($tab['route']) ? 'bg-[#112A46] text-white shadow-xl shadow-[#112A46]/20' : 'bg-white text-gray-400 hover:text-[#112A46] border border-gray-100' }}">
                    <i class="fas {{ $tab['icon'] }} text-sm"></i>
                    <span class="text-xs font-black uppercase tracking-widest">{{ $tab['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        @foreach ([['label' => 'Événements', 'val' => $stats['total_events'], 'icon' => 'fa-calendar', 'color' => 'bg-white text-[#112A46]'], ['label' => 'Actifs', 'val' => $stats['active_events'], 'icon' => 'fa-check-circle', 'color' => 'bg-[#ACC8E5] text-[#112A46]'], ['label' => 'Inscriptions', 'val' => $stats['total_registrations'], 'icon' => 'fa-ticket-alt', 'color' => 'bg-white text-[#112A46]'], ['label' => 'Utilisateurs', 'val' => $stats['total_users'], 'icon' => 'fa-users', 'color' => 'bg-white text-[#112A46]']] as $stat)
            <div class="{{ $stat['color'] }} rounded-[2.5rem] p-8 border border-gray-100 shadow-sm transition-all duration-300">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-50 mb-2">{{ $stat['label'] }}</p>
                        <p class="text-4xl font-black tracking-tighter">{{ $stat['val'] }}</p>
                    </div>
                    <i class="fas {{ $stat['icon'] }} text-xl opacity-20"></i>
                </div>
            </div>
        @endforeach
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-10 py-8 border-b border-gray-50 flex justify-between items-center">
            <h2 class="text-xs font-black uppercase tracking-[0.3em] text-[#112A46]">Derniers Engagements</h2>
            <a href="{{ route('Ae.admin.registrations') }}" class="text-[10px] font-black uppercase text-[#ACC8E5] hover:underline">Voir tout</a>
        </div>

        @if ($recentRegistrations->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50">
                            <th class="px-10 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Participant</th>
                            <th class="px-10 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Événement</th>
                            <th class="px-10 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400">Date d'inscription</th>
                            <th class="px-10 py-5 text-[10px] font-black uppercase tracking-widest text-gray-400 text-right">Statut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach ($recentRegistrations as $registration)
                            <tr class="hover:bg-[#ACC8E5]/5 transition-colors">
                                <td class="px-10 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-[#112A46] text-[#ACC8E5] flex items-center justify-center font-black text-xs">
                                            {{ strtoupper(substr($registration->user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-[#112A46] leading-none">{{ $registration->user->name }}</p>
                                            <p class="text-[10px] text-gray-400 mt-1">{{ $registration->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-10 py-6">
                                    <p class="text-sm font-bold text-gray-700">{{ $registration->event->title }}</p>
                                    <span class="text-[9px] font-black text-blue-300 uppercase">#EV-{{ $registration->event->id }}</span>
                                </td>
                                <td class="px-10 py-6">
                                    <p class="text-xs font-bold text-[#112A46]">{{ $registration->created_at->format('d M Y') }}</p>
                                    <p class="text-[10px] text-gray-400">{{ $registration->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-10 py-6 text-right">
                                    <span class="inline-flex px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $registration->event->start_date->isFuture() ? 'bg-emerald-50 text-emerald-600' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $registration->event->start_date->isFuture() ? 'Confirmé' : 'Terminé' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="py-20 text-center text-gray-400 text-[10px] font-black uppercase tracking-widest">
                Aucun engagement récent
            </div>
        @endif
    </div>

</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection