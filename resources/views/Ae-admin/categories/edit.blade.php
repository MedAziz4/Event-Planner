@extends('Ae-layouts.Ae-app')

@section('title', 'Modifier la catégorie - Event Planner')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="max-w-6xl mx-auto px-6 py-12">

    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8 animate-fadeIn">
        <div>
            <a href="{{ route('Ae.admin.categories.index') }}"
                class="group inline-flex items-center text-[10px] font-black tracking-[0.3em] text-gray-400 hover:text-[#112A46] transition-colors mb-4">
                <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
                RETOUR AU  PAGE DES CATÉGORIES
            </a>
            <h1 class="text-5xl font-black text-[#112A46] tracking-tighter">
                Éditer <span class="text-[#ACC8E5]">Catégorie</span>
            </h1>
            <p class="text-gray-400 font-medium italic mt-2 text-lg italic">Modification de la thématique : "{{ $category->name }}"</p>
        </div>

        <div class="flex items-center gap-4 bg-white p-3 rounded-[2rem] shadow-sm border border-gray-100">
            <div class="w-12 h-12 rounded-2xl bg-[#ACC8E5]/20 flex items-center justify-center text-[#112A46]">
                <i class="fas fa-link"></i>
            </div>
            <div class="pr-6">
                <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 leading-none">Usage actuel</p>
                <p class="text-xl font-black text-[#112A46]">{{ $category->events->count() }} <span class="text-[10px] opacity-40 uppercase">Événements</span></p>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('Ae.admin.categories.update', $category) }}"
        class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        @csrf
        @method('PUT')

        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[3rem] shadow-2xl shadow-[#112A46]/5 p-10 border border-gray-50 relative overflow-hidden">
                <div class="relative z-10 space-y-8">
                    <div class="group">
                        <label class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.3em] mb-4 ml-1">
                            Désignation de la catégorie
                        </label>
                        <div class="relative">
                            <input type="text" name="name" value="{{ old('name', $category->name) }}"
                                class="w-full px-8 py-5 bg-gray-50 border-none rounded-2xl focus:ring-4 focus:ring-[#ACC8E5]/30 transition-all text-xl font-black text-[#112A46] placeholder-gray-300 @error('name') ring-2 ring-red-500 @enderror"
                                placeholder="Ex: Masterclass Premium..." autofocus>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 text-[#ACC8E5] opacity-50">
                                <i class="fas fa-pen-nib text-lg"></i>
                            </div>
                        </div>

                        @error('name')
                            <p class="mt-3 text-[11px] text-red-500 font-black uppercase tracking-widest flex items-center gap-2">
                                <i class="fas fa-times-circle"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="pt-6 border-t border-gray-50 flex items-center gap-4 text-gray-400">
                        <div class="w-10 h-10 rounded-full border border-gray-100 flex items-center justify-center">
                            <i class="fas fa-info text-[10px]"></i>
                        </div>
                        <p class="text-[10px] font-bold uppercase tracking-widest">
                            Toute modification sera répercutée instantanément sur le portail client.
                        </p>
                    </div>
                </div>
                <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#ACC8E5]/5 rounded-full blur-3xl"></div>
            </div>

            <div class="bg-[#112A46] rounded-[3rem] p-10 text-white shadow-xl">
                <div class="flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.4em] mb-8 text-[#ACC8E5]">
                    <i class="fas fa-history"></i> Métadonnées de l'archive
                </div>
                <div class="grid grid-cols-2 gap-12">
                    <div class="relative pl-6 border-l-2 border-[#ACC8E5]/30">
                        <p class="text-[9px] font-bold text-[#ACC8E5]/50 uppercase tracking-widest mb-1">Identifiant Unique</p>
                        <p class="text-2xl font-black tracking-tighter">#{{ str_pad($category->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="relative pl-6 border-l-2 border-[#ACC8E5]/30">
                        <p class="text-[9px] font-bold text-[#ACC8E5]/50 uppercase tracking-widest mb-1">Date d'entrée</p>
                        <p class="text-2xl font-black tracking-tighter">{{ $category->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @if ($category->events->count() > 0)
                <div class="bg-amber-50/50 rounded-[2.5rem] p-8 border border-amber-100/50 backdrop-blur-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center">
                            <i class="fas fa-exclamation-circle text-xs"></i>
                        </div>
                        <span class="text-[11px] font-black text-amber-900 uppercase tracking-widest">Zone Critique</span>
                    </div>
                    <p class="text-xs text-amber-800 leading-relaxed font-medium">
                        Cette catégorie est actuellement active. Renommer modifiera l'indexation de 
                        <span class="font-black px-1.5 py-0.5 bg-amber-200/50 rounded-md">{{ $category->events->count() }} événements</span>.
                    </p>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] p-4 shadow-sm border border-gray-100 space-y-3">
                <button type="submit"
                    class="group w-full py-6 bg-[#112A46] text-white rounded-[2rem] font-black uppercase tracking-[0.3em] shadow-2xl shadow-[#112A46]/20 transition-all duration-500 hover:bg-black hover:-translate-y-1 flex items-center justify-center text-[11px]">
                    <i class="fas fa-check-circle mr-3 text-[#ACC8E5] transition-transform group-hover:rotate-[360deg] duration-700"></i>
                    Confirmer les changements
                </button>

                <a href="{{ route('Ae.admin.categories.index') }}"
                    class="group w-full py-5 bg-gray-50 text-gray-400 rounded-[2rem] font-black uppercase text-[9px] tracking-[0.3em] text-center transition-all duration-300 hover:bg-red-50 hover:text-red-500 flex items-center justify-center">
                    <i class="fas fa-times mr-3 opacity-0 group-hover:opacity-100 transition-all -translate-x-2 group-hover:translate-x-0"></i>
                    Annuler l'édition
                </a>
            </div>

            <div class="px-8 text-center">
                <p class="text-[9px] font-bold text-gray-300 uppercase tracking-[0.2em] leading-relaxed">
                    Event Planner Admin System <br> v2.0 - 2026
                </p>
            </div>
        </div>
    </form>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    
    input:focus::placeholder { opacity: 0; transition: 0.3s; }
</style>

<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: '<span style="font-family: inherit; font-weight: 900; text-transform: uppercase; letter-spacing: 1px;">Succès</span>',
            html: '<p style="font-weight: 500; color: #64748b;">{{ session('success') }}</p>',
            confirmButtonColor: '#112A46',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-[3rem] p-8',
                confirmButton: 'rounded-2xl px-10 py-4 font-black uppercase text-[10px] tracking-widest'
            }
        });
    @endif
</script>
@endsection