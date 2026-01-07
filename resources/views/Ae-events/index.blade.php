@extends('Ae-layouts.Ae-app')

@section('title', 'Événements - Event Planner')

@section('content')
<div class="max-w-7xl mx-auto px-6 lg:px-12 py-10">

    <div class="mb-16 text-center lg:text-left flex flex-col lg:flex-row justify-between items-end gap-8">
        <div class="max-w-2xl">
            <h1 class="display-font text-5xl lg:text-7xl leading-tight mb-6">
                Explorez les <span class="text-[#ACC8E5]">moments</span> qui comptent.
            </h1>
            <p class="text-gray-400 font-medium text-lg uppercase tracking-widest text-sm">
                {{ $events->total() }} Expériences disponibles en ce moment
            </p>
        </div>
        

    </div>

    <section class="mb-20">
        <form method="GET" action="{{ route('Ae.events.index') }}" class="bg-[#112A46] p-8 lg:p-4 rounded-[2.5rem] shadow-2xl">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                
                <div class="md:col-span-5 relative group">
                    <i class="fas fa-search absolute left-6 top-1/2 -translate-y-1/2 text-[#ACC8E5]"></i>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Qu'est-ce qui vous fait vibrer ?"
                        class="w-full bg-white/5 border-transparent rounded-[1.5rem] py-4 pl-14 pr-6 text-white placeholder-white/30 focus:bg-white/10 focus:ring-2 focus:ring-[#ACC8E5]/50 outline-none transition-all">
                </div>

                <div class="md:col-span-3">
                    <select name="category" class="w-full bg-white/5 border-transparent rounded-[1.5rem] py-4 px-6 text-white/80 focus:bg-white/10 focus:ring-2 focus:ring-[#ACC8E5]/50 outline-none transition-all appearance-none cursor-pointer">
                        <option value="" class="bg-[#112A46]">Toutes les catégories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }} class="bg-[#112A46]">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <select name="price_filter" class="w-full bg-white/5 border-transparent rounded-[1.5rem] py-4 px-6 text-white/80 focus:bg-white/10 focus:ring-2 focus:ring-[#ACC8E5]/50 outline-none transition-all appearance-none cursor-pointer">
                        <option value="" class="bg-[#112A46]">Budget</option>
                        <option value="free" {{ request('price_filter') == 'free' ? 'selected' : '' }} class="bg-[#112A46]">Gratuit</option>
                        <option value="paid" {{ request('price_filter') == 'paid' ? 'selected' : '' }} class="bg-[#112A46]">Payant</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 bg-[#ACC8E5] text-[#112A46] font-black uppercase text-[10px] tracking-widest rounded-[1.5rem] py-4 hover:bg-white transition-colors">
                        Trouver
                    </button>
                    @if (request()->hasAny(['search', 'category', 'price_filter']))
                        <a href="{{ route('Ae.events.index') }}" class="w-12 h-12 flex items-center justify-center bg-white/10 text-white rounded-[1.5rem] hover:bg-red-500 transition-colors">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </section>

    @if ($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-20">
            @foreach ($events as $event)
                <div class="group relative bg-white rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-[0_30px_60px_rgba(17,42,70,0.1)] transition-all duration-500 overflow-hidden flex flex-col">
                    
                    <div class="relative h-72 overflow-hidden">
                        @if ($event->image)
                            <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-[#f8fafc] flex items-center justify-center">
                                <i class="fas fa-thin fa-image text-gray-200 text-6xl"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-6 left-6 flex flex-col gap-2">
                            <span class="bg-white/90 backdrop-blur-md text-[#112A46] text-[10px] font-black uppercase tracking-widest px-4 py-2 rounded-full shadow-sm">
                                {{ $event->category->name }}
                            </span>
                        </div>
                        
                        <div class="absolute bottom-6 right-6">
                            <div class="bg-[#112A46] text-[#ACC8E5] text-xs font-black px-4 py-2 rounded-xl">
                                @if ($event->is_free)
                                    GRATUIT
                                @else
                                    {{ number_format($event->price, 0) }} DT
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-8 flex flex-col flex-grow">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fas fa-circle text-[6px] text-[#ACC8E5]"></i>
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">
                                {{ $event->start_date->translatedFormat('d M Y') }}
                            </span>
                        </div>
                        
                        <h3 class="display-font text-2xl mb-4 text-[#112A46] group-hover:text-[#ACC8E5] transition-colors leading-tight">
                            {{ $event->title }}
                        </h3>
                        
                        <div class="mt-auto space-y-4">
                            <div class="flex items-center justify-between pt-6 border-t border-gray-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-map-marker-alt text-[10px]"></i>
                                    </div>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-gray-500">{{ Str::limit($event->place, 15) }}</span>
                                </div>
                                
                                <a href="{{ route('Ae.events.show', $event) }}" class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-[#112A46] hover:bg-[#112A46] hover:text-white transition-all duration-300">
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-center mt-10">
            {{ $events->links() }}
        </div>

    @else
        <div class="py-32 text-center bg-gray-50 rounded-[3rem] border-2 border-dashed border-gray-100">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
                <i class="fas fa-search text-gray-200 text-2xl"></i>
            </div>
            <h3 class="display-font text-3xl text-[#112A46] mb-2">Silence radio...</h3>
            <p class="text-gray-400 font-medium">Aucun événement ne correspond à vos critères actuels.</p>
        </div>
    @endif
</div>
@endsection