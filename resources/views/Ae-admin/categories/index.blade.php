@extends('Ae-layouts.Ae-app')

@section('title', 'Gestion des catégories - Event Planner')

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-10">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <div
            class="bg-[#112A46] rounded-[3rem] shadow-2xl p-12 mb-10 text-white relative overflow-hidden border border-white/5">
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="text-center md:text-left">
                    <div class="flex items-center justify-center md:justify-start gap-3 mb-4">
                        <span class="h-[1px] w-8 bg-[#ACC8E5]"></span>
                        <span class="text-[10px] font-black uppercase tracking-[0.4em] text-[#ACC8E5]">Organisation</span>
                    </div>
                    <h1 class="text-5xl md:text-6xl font-black mb-4 tracking-tighter">Catégories</h1>
                    <p class="text-lg text-[#ACC8E5]/60 font-medium italic">Structurez vos événements par Catégorie pour
                        une meilleure navigation.</p>
                </div>

                <a href="{{ route('Ae.admin.categories.create') }}"
                    class="group flex items-center px-8 py-4 bg-[#ACC8E5] text-[#112A46] rounded-2xl shadow-xl hover:bg-white transition-all duration-300 transform hover:-translate-y-1 font-black text-xs uppercase tracking-widest">
                    <i class="fas fa-plus mr-3 group-hover:rotate-90 transition-transform"></i>
                    Nouvelle catégorie
                </a>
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
                        ['route' => 'Ae.admin.registrations', 'label' => 'Inscriptions', 'icon' => 'fa-list'],
                    ];
                @endphp

                @foreach ($tabs as $tab)
                    <a href="{{ route($tab['route']) }}"
                        class="flex items-center gap-3 px-8 py-4 rounded-2xl transition-all duration-300 whitespace-nowrap {{ request()->routeIs($tab['route'] . '*') ? 'bg-[#112A46] text-white shadow-xl shadow-[#112A46]/20' : 'bg-white text-gray-400 hover:text-[#112A46] border border-gray-100' }}">
                        <i class="fas {{ $tab['icon'] }} text-sm"></i>
                        <span class="text-xs font-black uppercase tracking-widest">{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        @if ($categories->count() > 0)
            <div class="bg-white rounded-[3rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-gray-400">ID
                                </th>
                                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-gray-400">Nom de
                                    la catégorie</th>
                                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-gray-400">Impact
                                </th>
                                <th class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-gray-400">Date
                                    de création</th>
                                <th
                                    class="px-10 py-6 text-[10px] font-black uppercase tracking-widest text-gray-400 text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($categories as $category)
                                <tr class="group hover:bg-[#ACC8E5]/5 transition-all">
                                    <td class="px-10 py-6">
                                        <span class="text-[10px] font-black text-gray-300">#{{ $category->id }}</span>
                                    </td>
                                    <td class="px-10 py-6">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 rounded-xl bg-gray-50 text-[#112A46] flex items-center justify-center group-hover:bg-[#112A46] group-hover:text-white transition-colors">
                                                <i class="fas fa-folder-open text-xs"></i>
                                            </div>
                                            <span
                                                class="text-sm font-black text-[#112A46] tracking-tight">{{ $category->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-10 py-6">
                                        <span
                                            class="inline-flex items-center px-4 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $category->events_count > 0 ? 'bg-blue-50 text-blue-600' : 'bg-gray-50 text-gray-400' }}">
                                            {{ $category->events_count }} événement(s)
                                        </span>
                                    </td>
                                    <td class="px-10 py-6">
                                        <span
                                            class="text-xs font-bold text-[#112A46]">{{ $category->created_at->format('d M Y') }}</span>
                                    </td>
                                    <td class="px-10 py-6">
                                        <div class="flex justify-end items-center gap-2">
                                            <a href="{{ route('Ae.admin.categories.edit', $category) }}"
                                                class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-100 text-[#112A46] hover:bg-[#112A46] hover:text-white transition-all shadow-sm">
                                                <i class="fas fa-edit text-xs"></i>
                                            </a>

                                            <form id="delete-form-cat-{{ $category->id }}" method="POST"
                                                action="{{ route('Ae.admin.categories.destroy', $category) }}"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    onclick="confirmDeleteCategory('{{ $category->id }}', '{{ addslashes($category->name) }}', '{{ $category->events_count }}')"
                                                    class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-100 text-red-500 hover:bg-red-500 hover:text-white transition-all shadow-sm">
                                                    <i class="fas fa-trash-alt text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="px-10 py-8 bg-gray-50/30 border-t border-gray-50">
                        {{ $categories->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-[3rem] shadow-sm border border-dashed border-gray-200 p-24 text-center">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-tags text-gray-200 text-4xl"></i>
                </div>
                <h3 class="text-xl font-black text-[#112A46] mb-2 tracking-tight">Aucune catégorie</h3>
                <p class="text-gray-400 mb-10 max-w-sm mx-auto font-medium italic">Commencez par organiser votre univers en
                    créant votre première catégorie.</p>
                <a href="{{ route('Ae.admin.categories.create') }}"
                    class="inline-flex items-center px-10 py-4 bg-[#112A46] text-white rounded-2xl hover:bg-black transition-all font-black text-xs uppercase tracking-[0.2em]">
                    <i class="fas fa-plus mr-3"></i>Lancer la création
                </a>
            </div>
        @endif
    </div>

    <script>
        function confirmDeleteCategory(id, name, count) {
            Swal.fire({
                title: 'Désactiver la catégorie ?',
                html: `
                    <div class="text-center">
                        <p class="mb-4 text-gray-500 font-medium">Vous êtes sur le point de supprimer <br> <b class="text-[#112A46] text-lg font-black italic">"${name}"</b></p>
                        <div class="p-6 bg-red-50 rounded-[2rem] border border-red-100">
                            <i class="fas fa-exclamation-triangle text-red-500 mb-3 text-2xl"></i>
                            <p class="text-[11px] text-red-700 font-black uppercase tracking-widest leading-relaxed">
                                Impact critique : <span class="text-lg underline">${count}</span> événement(s) <br> seront supprimés définitivement.
                            </p>
                        </div>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#112A46',
                cancelButtonColor: '#f8fafc',
                confirmButtonText: 'CONFIRMER LA SUPPRESSION',
                cancelButtonText: '<span class="text-gray-400 font-black uppercase tracking-widest text-[10px]">Annuler</span>',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-[3rem] shadow-2xl border-none p-8',
                    confirmButton: 'px-8 py-4 rounded-2xl font-black text-[10px] tracking-[0.2em] transition-all duration-300',
                    cancelButton: 'px-8 py-4 rounded-2xl border border-gray-100 transition-all duration-300'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Traitement...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    document.getElementById('delete-form-cat-' + id).submit();
                }
            })
        }
    </script>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
@endsection
