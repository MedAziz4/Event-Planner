@extends('Ae-layouts.Ae-app')

@section('title', 'Registre des Inscriptions')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <div class="bg-[#112A46] rounded-[2.5rem] p-12 mb-10 text-white relative overflow-hidden shadow-2xl">
        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-10">
            
            <div class="flex-1 text-center lg:text-left">
                <div class="flex items-center gap-3 mb-4 justify-center lg:justify-start">
                    <span class="h-[2px] w-10 bg-[#ACC8E5]"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-[#ACC8E5]">Registre</span>
                </div>
                <h1 class="text-5xl font-black mb-4">Inscriptions des Participants</h1>
                <p class="text-white/60 text-lg">Gérez les engagements et contactez vos participants directement.</p>
            </div>

            <div class="w-full lg:w-[450px] flex flex-col gap-4">
                <form action="{{ route('Ae.admin.registrations') }}" method="GET" id="searchForm" class="relative">
                    <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Rechercher un nom, email..."
                        class="w-full bg-white border-none rounded-full py-5 pl-14 pr-6 text-gray-800 placeholder-gray-400 shadow-lg outline-none focus:ring-4 focus:ring-[#ACC8E5]/30 transition-all">
                </form>

                <button form="searchForm" type="submit"
                    class="w-full bg-[#ACC8E5] hover:bg-white text-[#112A46] font-black uppercase tracking-widest text-xs py-5 rounded-full transition-all duration-300 shadow-xl flex items-center justify-center gap-3">
                    Lancer la recherche
                </button>
            </div>
        </div>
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

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest mb-1">Total Registrations</p>
                <p class="text-3xl font-black text-[#112A46]">{{ $registrations->total() }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-[#112A46] text-[#ACC8E5] flex items-center justify-center shadow-lg">
                <i class="fas fa-users"></i>
            </div>
        </div>
        
     
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#112A46] text-[#ACC8E5]">
                        <th class="px-10 py-6 text-[11px] font-black uppercase tracking-widest border-r border-white/5">Participant</th>
                        <th class="px-10 py-6 text-[11px] font-black uppercase tracking-widest border-r border-white/5">Contact</th>
                        <th class="px-10 py-6 text-[11px] font-black uppercase tracking-widest border-r border-white/5 text-center">Expérience</th>
                        <th class="px-10 py-6 text-[11px] font-black uppercase tracking-widest text-right">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($registrations as $registration)
                        <tr class="{{ $loop->even ? 'bg-[#F8FAFC]' : 'bg-white' }} hover:bg-[#ACC8E5]/10 transition-colors">
                            <td class="px-10 py-8 border-r border-gray-50">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-[#112A46] text-white flex items-center justify-center font-black shadow-md">
                                        {{ strtoupper(substr($registration->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-[#112A46]">{{ $registration->user->name }}</p>
                                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">ID #{{ $registration->id }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-10 py-8 border-r border-gray-50">
                                <div class="flex flex-col gap-2">
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <i class="far fa-envelope text-xs"></i>
                                        <span class="text-xs font-medium">{{ $registration->user->email }}</span>
                                    </div>
                                    @if($registration->user->phone)
                                        <a href="tel:{{ $registration->user->phone }}" class="flex items-center gap-2 text-[#112A46] hover:text-blue-600 font-black transition-all">
                                            <i class="fas fa-phone-alt text-xs"></i>
                                            <span class="text-xs underline decoration-[#ACC8E5] decoration-2">{{ $registration->user->phone }}</span>
                                        </a>
                                    @endif
                                </div>
                            </td>

                            <td class="px-10 py-8 border-r border-gray-50 text-center">
                                <p class="text-xs font-black text-gray-700 mb-1">{{ Str::limit($registration->event->title ?? 'N/A', 25) }}</p>
                                <span class="text-[9px] font-bold text-blue-400 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full">
                                    {{ $registration->event->category->name ?? 'Event' }}
                                </span>
                            </td>

                            <td class="px-10 py-8 text-right">
                                <div class="flex flex-col items-end gap-1">
                                    <span class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $registration->event->start_date->isFuture() ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-200' : 'bg-gray-200 text-gray-500' }}">
                                        {{ $registration->event->start_date->isFuture() ? 'Confirmé' : 'Terminé' }}
                                    </span>
                                    <span class="text-[10px] font-bold text-gray-400 mt-1">
                                        {{ $registration->event->start_date->format('d/m/Y') }}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div class="px-10 py-8 bg-gray-50/50 border-t border-gray-100">
            {{ $registrations->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    /* Style pour une barre de scroll propre */
    .overflow-x-auto::-webkit-scrollbar { height: 6px; }
    .overflow-x-auto::-webkit-scrollbar-thumb { background: #ACC8E5; border-radius: 10px; }
</style>
@endsection