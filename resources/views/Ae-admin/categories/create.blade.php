@extends('Ae-layouts.Ae-app')

@section('title', 'Nouvelle Catégorie - Event Planner')

@section('content')
    <div class="max-w-6xl mx-auto px-6 py-12">

        <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8 animate-fadeIn">
            <div>
                <a href="{{ route('Ae.admin.categories.index') }}"
                    class="group inline-flex items-center text-[10px] font-black tracking-[0.3em] text-gray-400 hover:text-[#112A46] transition-colors mb-4">
                    <i class="fas fa-arrow-left mr-2 transition-transform group-hover:-translate-x-1"></i>
                    RETOUR AU PAGE DES CATÉGORIES
                </a>
                <h1 class="text-5xl font-black text-[#112A46] tracking-tighter">
                    Nouvelle <span class="text-[#ACC8E5]">Catégorie</span>
                </h1>
                <p class="text-gray-400 font-medium italic mt-2 text-lg">Définissez une nouvelle Catégorie pour vos futurs
                    événements.</p>
            </div>

            <div class="flex items-center gap-4 bg-white p-3 rounded-[2rem] shadow-sm border border-gray-100">
                <div class="w-12 h-12 rounded-2xl bg-[#112A46] flex items-center justify-center text-[#ACC8E5]">
                    <i class="fas fa-tag"></i>
                </div>
                <div class="pr-6">
                    <p class="text-[9px] font-black uppercase tracking-widest text-gray-400 leading-none">Structure</p>
                    <p class="text-xl font-black text-[#112A46]">Classification</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <div class="lg:col-span-2">
                <form method="POST" action="{{ route('Ae.admin.categories.store') }}"
                    class="bg-white rounded-[3rem] shadow-2xl shadow-[#112A46]/5 p-10 border border-gray-50 relative overflow-hidden animate-fadeIn">
                    @csrf

                    <div class="relative z-10 space-y-10">
                        <div class="group">
                            <label class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.3em] mb-4 ml-1">
                                Désignation de la catégorie <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" name="name" id="category_name" value="{{ old('name') }}"
                                    autofocus
                                    class="w-full px-8 py-5 bg-gray-50 border-none rounded-2xl focus:ring-4 focus:ring-[#ACC8E5]/30 transition-all text-xl font-black text-[#112A46] placeholder-gray-300 @error('name') ring-2 ring-red-500 @enderror"
                                    placeholder="Ex: Gala de bienfaisance...">
                                <div class="absolute right-6 top-1/2 -translate-y-1/2 text-[#ACC8E5] opacity-50">
                                    <i class="fas fa-plus-circle text-lg"></i>
                                </div>
                            </div>

                            @error('name')
                                <p
                                    class="mt-3 text-[11px] text-red-500 font-black uppercase tracking-widest flex items-center gap-2">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror

                            <p class="mt-4 flex items-center text-[10px] text-gray-400 font-bold uppercase tracking-wider">
                                <i class="fas fa-info-circle mr-2 text-[#ACC8E5]"></i> Ce nom servira de filtre principal
                                pour vos clients.
                            </p>
                        </div>

                        <div class="pt-10 border-t border-gray-50 flex flex-col sm:flex-row gap-4">
                            <button type="submit"
                                class="group flex-1 py-6 bg-[#112A46] text-white rounded-[2rem] font-black uppercase tracking-[0.3em] shadow-2xl shadow-[#112A46]/20 transition-all duration-500 hover:bg-black hover:-translate-y-1 flex items-center justify-center text-[11px]">
                                <i class="fas fa-save mr-3 text-[#ACC8E5] transition-transform group-hover:scale-125"></i>
                                Enregistrer la création
                            </button>

                            <a href="{{ route('Ae.admin.categories.index') }}"
                                class="group px-10 py-6 bg-gray-50 text-gray-400 rounded-[2rem] font-black uppercase text-[9px] tracking-[0.3em] text-center transition-all duration-300 hover:bg-red-50 hover:text-red-500 flex items-center justify-center">
                                Annuler
                            </a>
                        </div>
                    </div>
                    <div class="absolute -top-20 -right-20 w-64 h-64 bg-[#ACC8E5]/5 rounded-full blur-3xl"></div>
                </form>
            </div>

            <div class="space-y-6 animate-fadeIn" style="animation-delay: 0.1s">
                <div class="bg-[#112A46] rounded-[3rem] p-10 text-white shadow-xl relative overflow-hidden">
                    <h3
                        class="flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.4em] mb-8 text-[#ACC8E5]">
                        <i class="fas fa-magic"></i> Suggestions
                    </h3>

                    <div class="flex flex-wrap gap-2 relative z-10">
                        @php
                            $suggestions = [
                                'Conférence',
                                'Workshop',
                                'Concert',
                                'Networking',
                                'Formation',
                                'Gala',
                                'Exposition',
                                'Festival',
                            ];
                        @endphp

                        @foreach ($suggestions as $suggest)
                            <button type="button"
                                onclick="document.getElementById('category_name').value = '{{ $suggest }}'"
                                class="px-4 py-2 bg-white/5 hover:bg-[#ACC8E5] hover:text-[#112A46] border border-white/10 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all duration-300">
                                {{ $suggest }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-10 pt-8 border-t border-white/10">
                        <div class="flex items-start gap-4">
                            <div class="w-8 h-8 rounded-lg bg-[#ACC8E5]/10 flex items-center justify-center shrink-0">
                                <i class="fas fa-lightbulb text-[#ACC8E5] text-xs"></i>
                            </div>
                            <p class="text-[11px] leading-relaxed text-gray-400 font-medium italic">
                                Astuce : Utilisez des noms courts et explicites pour optimiser l'affichage sur mobile.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 text-center">
                    <p class="text-[9px] font-black text-gray-300 uppercase tracking-[0.3em]">
                        Système de classification <br> Event Planner Premium
                    </p>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        input:focus::placeholder {
            opacity: 0;
            transition: 0.3s;
        }
    </style>
@endsection
