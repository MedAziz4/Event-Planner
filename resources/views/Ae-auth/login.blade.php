@extends('Ae-layouts.Ae-app')

@section('title', 'Connexion - Event Planner')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-20">
    <div class="max-w-xl w-full">
        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(17,42,70,0.1)] border border-gray-50 overflow-hidden">
            
            <div class="flex flex-col md:flex-row">
                <div class="hidden md:flex md:w-1/3 bg-[#112A46] p-10 flex-col justify-between text-white">
                    <div>
                        <i class="fas fa-thin fa-key text-[#ACC8E5] text-4xl mb-6"></i>
                        <h2 class="display-font text-3xl leading-tight">Bon retour parmi nous.</h2>
                    </div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#ACC8E5]">Espace Sécurisé</p>
                </div>

                <div class="flex-1 p-8 lg:p-12">
                    <div class="mb-10">
                        <h2 class="text-2xl font-black uppercase tracking-tighter text-[#112A46]">Connexion</h2>
                        <p class="text-sm text-gray-400 mt-2">
                            Nouveau ici ? 
                            <a href="{{ route('Ae.register') }}" class="text-[#ACC8E5] font-bold hover:underline underline-offset-4 transition">Créer un compte</a>
                        </p>
                    </div>

                    <form action="{{ route('Ae.login.post') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="group">
                            <label for="email" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2 group-focus-within:text-[#112A46] transition-colors">Votre email</label>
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
                            <div class="flex justify-between items-center mb-2">
                                <label for="password" class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 group-focus-within:text-[#112A46] transition-colors">Mot de passe</label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-300">
                                    <i class="fas fa-lock text-xs"></i>
                                </span>
                                <input id="password" name="password" type="password" placeholder="••••••••"
                                    class="w-full pl-11 pr-4 py-3.5 bg-gray-50 border-transparent rounded-2xl text-sm focus:bg-white focus:ring-2 focus:ring-[#ACC8E5]/30 focus:border-[#ACC8E5] transition-all outline-none @error('password') border-red-500 @enderror">
                            </div>
                            @error('password') <p class="mt-1 text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center">
                            <input id="remember" name="remember" type="checkbox"
                                class="w-4 h-4 text-[#112A46] border-gray-200 rounded-lg focus:ring-[#ACC8E5]">
                            <label for="remember" class="ml-3 text-xs font-bold text-gray-400 uppercase tracking-tighter">Rester connecté</label>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full btn-signature py-4 text-xs uppercase tracking-[0.2em] flex items-center justify-center gap-3 group">
                                Se connecter
                                <i class="fas fa-sign-in-alt transition-transform group-hover:translate-x-2"></i>
                            </button>
                        </div>
                    </form>

                    <div class="mt-10 p-4 bg-[#ACC8E5]/10 rounded-2xl border border-[#ACC8E5]/20">
                        <div class="flex gap-3">
                            <i class="fas fa-info-circle text-[#112A46] mt-1"></i>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-[#112A46]">Accès Démo Admin</p>
                                <p class="text-xs text-[#112A46]/70 mt-1 font-medium italic">aziz@gmail.com / admin123</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-center mt-8 text-[10px] font-bold text-gray-400 uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} Event Planner . Privacy First
        </p>
    </div>
</div>
@endsection