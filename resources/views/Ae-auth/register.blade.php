@extends('Ae-layouts.Ae-app')

@section('title', 'Inscription - Event Planner')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-20">
    <div class="max-w-xl w-full">
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(17,42,70,0.1)] border border-gray-50 overflow-hidden">
            
            <div class="flex flex-col md:flex-row">
                <div class="hidden md:flex md:w-1/3 bg-[#112A46] p-10 flex-col justify-between text-white">
                    <div>
                        <i class="fas fa-thin fa-sparkles text-[#ACC8E5] text-4xl mb-6"></i>
                        <h2 class="display-font text-3xl leading-tight">Rejoignez l'aventure.</h2>
                    </div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#ACC8E5]">Premium Experience</p>
                </div>

                <div class="flex-1 p-8 lg:p-12">
                    <div class="mb-10">
                        <h2 class="text-2xl font-black uppercase tracking-tighter text-[#112A46]">Inscription</h2>
                        <p class="text-sm text-gray-400 mt-2">
                            Déjà membre ? 
                            <a href="{{ route('Ae.login') }}" class="text-[#ACC8E5] font-bold hover:underline underline-offset-4 transition">Se connecter</a>
                        </p>
                    </div>

                    <form action="{{ route('Ae.register.post') }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <div class="group">
                            <label for="name" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Nom complet</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300">
                                    <i class="fas fa-user text-xs"></i>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Jean Dupont"
                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none @error('name') border-red-500 @enderror">
                            </div>
                            @error('name') <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p> @enderror
                        </div>

                        <div class="group">
                            <label for="email" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Adresse email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300">
                                    <i class="fas fa-envelope text-xs"></i>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="jean@exemple.com"
                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none @error('email') border-red-500 @enderror">
                            </div>
                            @error('email') <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p> @enderror
                        </div>

                        <div class="group">
                            <label for="phone" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Téléphone (Optionnel)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300">
                                    <i class="fas fa-phone text-xs"></i>
                                </span>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+216 -- --- ---"
                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="group">
                                <label for="password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Mot de passe</label>
                                <input id="password" name="password" type="password" placeholder="••••••••"
                                    class="w-full px-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none @error('password') border-red-500 @enderror">
                            </div>
                            <div class="group">
                                <label for="password_confirmation" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Confirmation</label>
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="••••••••"
                                    class="w-full px-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none">
                            </div>
                        </div>
                        @error('password') <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p> @enderror

                        <div class="pt-4">
                            <button type="submit" class="w-full btn-signature py-4 text-xs uppercase tracking-[0.2em] flex items-center justify-center gap-3 group">
                                Créer mon compte
                                <i class="fas fa-arrow-right transition-transform group-hover:translate-x-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-center mt-8 text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} Sécurisé par Event Planner Protocol
        </p>
    </div>
</div>
@endsection