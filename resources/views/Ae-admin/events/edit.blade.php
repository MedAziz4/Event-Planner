@extends('Ae-layouts.Ae-app')

@section('title', 'Modifier l\'Événement - Admin')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="max-w-5xl mx-auto px-6 py-12">

        <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 animate-fadeIn">
            <div>
                <a href="{{ route('Ae.admin.events.index') }}"
                    class="group flex items-center text-sm font-bold text-gray-400 hover:text-[#112A46] transition-colors mb-2">
                    <i class="fas fa-chevron-left mr-2 transition-transform group-hover:-translate-x-1"></i>
                    RETOUR À LA LISTE DES ÉVÉNEMENTS
                </a>
                <h1 class="text-4xl font-black text-[#112A46] tracking-tighter">
                    Modifier <span class="text-indigo-500">l'Événement</span>
                </h1>
            </div>

            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-gray-100">
                <i class="fas fa-edit text-[#112A46] ml-3"></i>
                <span class="text-[10px] font-black uppercase tracking-widest pr-4 text-gray-400">Édition en cours</span>
            </div>
        </div>

        <form method="POST" action="{{ route('Ae.admin.events.update', $event->id) }}" enctype="multipart/form-data"
            class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf
            @method('PUT')

            <div class="lg:col-span-2 space-y-6">
                {{-- Bloc Principal --}}
                <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100/50 p-8 md:p-10 border border-gray-50">
                    <div class="space-y-8">
                        <div class="relative group">
                            <label class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-3 ml-1">
                                Titre de l'événement <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title', $event->title) }}"
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#112A46] transition-all text-lg font-bold placeholder-gray-300 @error('title') ring-2 ring-red-500 @enderror">
                            @error('title')
                                <p class="mt-2 text-xs text-red-500 font-bold italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="relative">
                            <label class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-3 ml-1">
                                Description détaillée <span class="text-red-500">*</span>
                            </label>
                            <textarea name="description" rows="8"
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#112A46] transition-all font-medium leading-relaxed placeholder-gray-300 @error('description') ring-2 ring-red-500 @enderror">{{ old('description', $event->description) }}</textarea>
                            @error('description')
                                <p class="mt-2 text-xs text-red-500 font-bold italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-8">
                            <div class="relative">
                                <label
                                    class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-3 ml-1">Localisation</label>
                                <div class="group relative">
                                    <input type="text" name="place" value="{{ old('place', $event->place) }}"
                                        class="w-full px-6 py-5 bg-gray-50 border-none rounded-[1.5rem] focus:ring-2 focus:ring-[#112A46] font-bold text-[#112A46] shadow-inner transition-all">
                                    <div
                                        class="absolute right-6 top-1/2 -translate-y-1/2 text-gray-300 group-focus-within:text-[#112A46]">
                                        <i class="fas fa-map-pin animate-bounce-slow"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label
                                    class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-4 ml-1">Thématique</label>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                    @foreach ($categories as $category)
                                        <label class="relative cursor-pointer group">
                                            <input type="radio" name="category_id" value="{{ $category->id }}"
                                                class="peer hidden"
                                                {{ old('category_id', $event->category_id) == $category->id ? 'checked' : '' }}>
                                            <div
                                                class="flex flex-col items-center justify-center p-4 h-28 bg-white border-2 border-gray-100 rounded-[2rem] transition-all duration-300 
                                                peer-checked:bg-[#112A46] peer-checked:border-[#112A46] peer-checked:scale-95
                                                group-hover:border-gray-200 group-hover:bg-gray-50">
                                                <div
                                                    class="w-10 h-10 mb-2 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 peer-checked:bg-white/10 peer-checked:text-white transition-colors">
                                                    <i class="fas fa-shapes text-sm"></i>
                                                </div>
                                                <span
                                                    class="text-[9px] font-black uppercase tracking-widest text-gray-400 peer-checked:text-white transition-colors text-center leading-tight">
                                                    {{ $category->name }}
                                                </span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Bloc Horaire (Style Nuit) --}}
                <div
                    class="bg-gradient-to-br from-[#112A46] to-[#0d1f3b] rounded-[2.5rem] p-8 md:p-10 text-white shadow-xl shadow-blue-900/20">
                    <h3 class="flex items-center gap-3 text-xs font-black uppercase tracking-[0.3em] mb-8 text-indigo-300">
                        <i class="fas fa-calendar-day"></i> Planning Horaire
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold opacity-60 uppercase pl-1">Date de début</label>
                            <input type="datetime-local" name="start_date"
                                value="{{ old('start_date', $event->start_date ? \Carbon\Carbon::parse($event->start_date)->format('Y-m-d\TH:i') : '') }}"
                                class="w-full bg-white/10 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-400 text-white font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold opacity-60 uppercase pl-1">Date de fin</label>
                            <input type="datetime-local" name="end_date"
                                value="{{ old('end_date', $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d\TH:i') : '') }}"
                                class="w-full bg-white/10 border-none rounded-xl py-3 px-4 focus:ring-2 focus:ring-indigo-400 text-white font-bold">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                {{-- Visuel --}}
                <div class="bg-white rounded-[2rem] p-6 shadow-xl shadow-gray-100 border border-gray-50">
                    <label
                        class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-4 text-center">Visuel
                        Actuel</label>
                    <div
                        class="relative group cursor-pointer overflow-hidden rounded-2xl aspect-video bg-gray-100 mb-4 border-2 border-dashed border-gray-200 hover:border-[#112A46] transition-all">
                        <img id="previewImage"
                            src="{{ $event->image ? asset('storage/' . $event->image) : 'https://via.placeholder.com/400x225?text=Aucune+Image' }}"
                            class="w-full h-full object-cover transition-transform group-hover:scale-105">
                        <div
                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <span
                                class="bg-white text-[#112A46] px-4 py-2 rounded-full text-xs font-black uppercase tracking-tighter">Changer</span>
                        </div>
                        <input type="file" name="image" id="imageInput"
                            class="absolute inset-0 opacity-0 cursor-pointer" accept="image/*" onchange="previewFile()">
                    </div>
                </div>

                {{-- Billetterie --}}
                <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-gray-100 border border-gray-50">
                    <label
                        class="block text-[11px] font-black text-[#112A46] uppercase tracking-[0.2em] mb-6">Billetterie</label>
                    <div class="flex p-1 bg-gray-100 rounded-2xl mb-6">
                        <button type="button" onclick="setPricing(true)" id="btnFree"
                            class="flex-1 py-2 rounded-xl text-xs font-black transition-all">GRATUIT</button>
                        <button type="button" onclick="setPricing(false)" id="btnPaid"
                            class="flex-1 py-2 rounded-xl text-xs font-black transition-all">PAYANT</button>
                        <input type="hidden" name="is_free" id="is_free_val"
                            value="{{ old('is_free', $event->is_free) }}">
                    </div>

                    <div class="space-y-6">
                        <div id="priceContainer" class="transition-all duration-300">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Prix (DT)</label>
                            <input type="number" name="price" id="priceInput"
                                value="{{ old('price', $event->price) }}"
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-black text-xl text-indigo-600">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Capacité</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $event->capacity) }}"
                                class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-[#112A46] font-bold">
                        </div>
                        <div>
                            <label
                                class="block text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-widest">Statut</label>
                            <div class="grid grid-cols-2 gap-3 p-1.5 bg-gray-100 rounded-2xl relative">
                                <label class="cursor-pointer group relative">
                                    <input type="radio" name="status" value="active" class="peer hidden"
                                        {{ old('status', $event->status) == 'active' ? 'checked' : '' }}>
                                    <div
                                        class="py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 peer-checked:bg-white peer-checked:text-[#112A46] text-gray-400 font-black text-[11px] uppercase">
                                        Actif</div>
                                </label>
                                <label class="cursor-pointer group relative">
                                    <input type="radio" name="status" value="archived" class="peer hidden"
                                        {{ old('status', $event->status) == 'archived' ? 'checked' : '' }}>
                                    <div
                                        class="py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition-all duration-300 peer-checked:bg-white peer-checked:text-[#112A46] text-gray-400 font-black text-[11px] uppercase">
                                        Archivé</div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-3 mt-6">
                    <button type="submit"
                        class="group w-full py-5 bg-[#112A46] text-white rounded-[1.5rem] font-black uppercase tracking-[0.2em] shadow-xl transition-all duration-300 hover:bg-[#1a3d66] hover:-translate-y-1">
                        <i class="fas fa-check-double mr-2"></i> Enregistrer les modifications
                    </button>

                    <a href="{{ route('Ae.admin.events.index') }}"
                        class="group px-10 py-6 bg-gray-50 text-gray-400 rounded-[2rem] font-black uppercase text-[9px] tracking-[0.3em] text-center transition-all duration-300 hover:bg-red-50 hover:text-red-500 flex items-center justify-center">
                        Annuler
                    </a>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewFile() {
            const preview = document.getElementById('previewImage');
            const file = document.getElementById('imageInput').files[0];
            const reader = new FileReader();
            reader.onloadend = () => preview.src = reader.result;
            if (file) reader.readAsDataURL(file);
        }

        function setPricing(isFree) {
            const inputVal = document.getElementById('is_free_val');
            const priceCont = document.getElementById('priceContainer');
            const priceInput = document.getElementById('priceInput');
            const btnFree = document.getElementById('btnFree');
            const btnPaid = document.getElementById('btnPaid');

            inputVal.value = isFree ? 1 : 0;
            if (isFree) {
                priceCont.classList.add('opacity-30', 'pointer-events-none');
                priceInput.value = 0;
                btnFree.className = 'flex-1 py-2 rounded-xl text-xs font-black bg-white shadow-sm text-[#112A46]';
                btnPaid.className = 'flex-1 py-2 rounded-xl text-xs font-black text-gray-400';
            } else {
                priceCont.classList.remove('opacity-30', 'pointer-events-none');
                btnPaid.className = 'flex-1 py-2 rounded-xl text-xs font-black bg-white shadow-sm text-indigo-600';
                btnFree.className = 'flex-1 py-2 rounded-xl text-xs font-black text-gray-400';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            setPricing({{ old('is_free', $event->is_free) == '1' ? 'true' : 'false' }});
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s ease-out forwards;
        }

        @keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(-55%);
            }

            50% {
                transform: translateY(-45%);
            }
        }

        .animate-bounce-slow {
            animation: bounce-slow 2s infinite ease-in-out;
        }
    </style>
@endsection
