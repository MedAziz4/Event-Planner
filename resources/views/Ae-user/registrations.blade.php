@extends('Ae-layouts.Ae-app')

@section('title', 'Mes inscriptions - Event Planner')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-6xl mx-auto px-6 py-16">

    <div class="mb-16 flex flex-col md:flex-row md:items-center justify-between gap-8 border-b border-gray-100 pb-12">
        <div class="animate-fadeIn">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-[#ACC8E5]">Espace Personnel</span>
            <h1 class="display-font text-5xl text-[#112A46] mt-2">Mes Inscriptions</h1>
            <p class="mt-4 text-gray-400 font-medium max-w-md">
                Retrouvez vos accès, gérez vos réservations et préparez vos prochaines expériences.
            </p>
        </div>

        <div class="flex items-center gap-6 animate-fadeIn" style="animation-delay: 0.1s">
            <div class="px-8 py-4 bg-[#112A46] rounded-[2rem] shadow-xl text-center min-w-[120px]">
                <span class="block text-3xl font-black text-[#ACC8E5]">{{ $registrations->count() }}</span>
                <span class="text-[9px] text-white/40 uppercase font-black tracking-widest">Événements</span>
            </div>
        </div>
    </div>

    @if ($registrations->count())
        <div class="grid gap-10">
            @foreach ($registrations as $registration)
                <div class="group relative bg-white rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-[0_30px_60px_-15px_rgba(17,42,70,0.1)] transition-all duration-500 overflow-hidden animate-fadeIn">
                    
                    <div class="md:flex items-stretch min-h-[280px]">
                        <div class="md:w-80 relative overflow-hidden">
                            @if ($registration->event->image)
                                <img src="{{ asset('storage/' . $registration->event->image) }}"
                                     class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                            @else
                                <div class="flex items-center justify-center h-full bg-[#112A46]">
                                    <i class="fas fa-thin fa-ticket-alt text-[#ACC8E5]/20 text-7xl"></i>
                                </div>
                            @endif
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-[#112A46]/80 via-transparent to-transparent"></div>

                            <div class="absolute top-6 left-6">
                                <div class="backdrop-blur-md bg-white/90 px-4 py-2 rounded-2xl shadow-xl border border-white/50 text-[#112A46]">
                                    <span class="text-xs font-black">
                                        {{ $registration->event->is_free ? 'GRATUIT' : number_format($registration->event->price, 0) . ' DT' }}
                                    </span>
                                </div>
                            </div>

                            <div class="absolute bottom-6 left-6 text-white">
                                <p class="text-[10px] font-black uppercase tracking-widest text-[#ACC8E5] mb-1">Date d'accès</p>
                                <p class="text-2xl font-black">{{ $registration->event->start_date->translatedFormat('d F Y') }}</p>
                            </div>
                        </div>

                        <div class="p-10 flex-1 flex flex-col justify-between relative bg-white">
                            <div class="hidden md:block absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#f8fafc] rounded-full border-r border-gray-100"></div>

                            <div>
                                <div class="flex justify-between items-start mb-4">
                                    <span class="px-3 py-1 bg-gray-50 text-[#ACC8E5] text-[9px] font-black uppercase tracking-widest rounded-full border border-gray-100">
                                        {{ $registration->event->category->name }}
                                    </span>

                                    @if ($registration->event->start_date->isFuture())
                                        <span class="flex items-center gap-2 text-[9px] font-black text-green-500 bg-green-50 px-3 py-1 rounded-full border border-green-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            VALIDE
                                        </span>
                                    @else
                                        <span class="text-[9px] font-black text-gray-400 bg-gray-50 px-3 py-1 rounded-full">
                                            TERMINÉ
                                        </span>
                                    @endif
                                </div>

                                <h3 class="display-font text-3xl text-[#112A46] mb-6 group-hover:text-[#ACC8E5] transition-colors">
                                    {{ $registration->event->title }}
                                </h3>

                                <div class="flex flex-wrap gap-8">
                                    <div class="space-y-1">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Heure</p>
                                        <p class="text-sm font-bold text-[#112A46]">{{ $registration->event->start_date->format('H:i') }}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Lieu</p>
                                        <p class="text-sm font-bold text-[#112A46]">{{ $registration->event->place }}</p>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest">Réservé le</p>
                                        <p class="text-sm font-bold text-[#112A46]">{{ $registration->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-10 flex flex-wrap items-center gap-4">
                                <a href="{{ route('Ae.events.show', $registration->event) }}"
                                   class="px-8 py-3.5 bg-[#112A46] text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-[#ACC8E5] hover:text-[#112A46] transition-all duration-300 shadow-xl shadow-[#112A46]/10">
                                   Voir l'invitation
                                </a>

                                @if ($registration->event->start_date->isFuture())
                                    <form id="cancel-form-{{ $registration->id }}" method="POST"
                                          action="{{ route('Ae.registrations.destroy', $registration->event) }}">
                                        @csrf @method('DELETE')
                                        <button type="button"
                                                onclick="confirmCancellation('{{ $registration->id }}', '{{ addslashes($registration->event->title) }}')"
                                                class="px-6 py-3.5 text-red-400 hover:text-red-600 text-[10px] font-black uppercase tracking-widest transition-colors">
                                            Annuler
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-20">
            {{ $registrations->links() }}
        </div>
    @else
        <div class="bg-white rounded-[3rem] border border-dashed border-gray-200 p-24 text-center">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
                <i class="fas fa-thin fa-ticket text-gray-200 text-3xl"></i>
            </div>
            <h3 class="display-font text-3xl text-[#112A46] mb-4">Agenda libre</h3>
            <p class="text-gray-400 max-w-xs mx-auto mb-10 font-medium">
                Vous n'avez aucune réservation pour le moment. Le monde vous attend !
            </p>
            <a href="{{ route('Ae.events.index') }}"
               class="inline-block bg-[#112A46] text-white px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-2xl hover:bg-[#ACC8E5] hover:text-[#112A46] transition-all">
                Explorer les événements
            </a>
        </div>
    @endif
</div>

<style>
    .display-font { font-family: 'Playfair Display', serif; } /* Assurez-vous d'avoir une font élégante */
    
    .animate-fadeIn {
        animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
    function confirmCancellation(id, title) {
        Swal.fire({
            title: 'ANNULATION',
            html: `<p class="text-sm text-gray-500">Souhaitez-vous vraiment annuler votre accès pour <br><b class="text-[#112A46] uppercase font-black">${title}</b> ?</p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'CONFIRMER L\'ANNULATION',
            cancelButtonText: 'GARDER MON BILLET',
            buttonsStyling: false,
            customClass: {
                popup: 'rounded-[2.5rem] p-12',
                confirmButton: 'mx-2 px-8 py-4 bg-red-500 text-white rounded-2xl text-[10px] font-black tracking-widest hover:bg-red-600 transition-all',
                cancelButton: 'mx-2 px-8 py-4 bg-gray-100 text-[#112A46] rounded-2xl text-[10px] font-black tracking-widest hover:bg-gray-200 transition-all'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('cancel-form-' + id).submit();
            }
        });
    }
</script>
@endsection