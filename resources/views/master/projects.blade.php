@extends('layouts.app')

@section('title', 'Master Proyek & Sub-Proyek (Job Costing)')

@section('content')
<div class="space-y-6" x-data="{
    modalOpen: false,
    editMode: false,
    editId: null,
    projectType: 'parent', // 'parent' atau 'sub'
    parentProjectsList: {{ json_encode($allParentProjects->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'code' => $p->code])) }},
    form: {
        code: '',
        name: '',
        parent_id: '',
        department_id: '',
        contract_amount: '',
        start_date: '',
        end_date: '',
        status: 'active',
        description: ''
    },
    subSearch: {},
    expandedProjects: (() => {
        const hasFilter = {{ request('search') || request('parent_id') || request('status') || request('department_id') ? 'true' : 'false' }};
        if (hasFilter) {
            const allOpen = {};
            @foreach($parentProjects as $p)
                allOpen[{{ $p->id }}] = true;
            @endforeach
            return allOpen;
        }
        try {
            const saved = localStorage.getItem('projects_expanded_state');
            if (saved) {
                return JSON.parse(saved);
            }
        } catch (e) {}
        const defaultState = {};
        @foreach($parentProjects as $p)
            defaultState[{{ $p->id }}] = true;
        @endforeach
        return defaultState;
    })(),
    isExpanded(id) {
        return this.expandedProjects[id] !== false;
    },
    toggleProject(id) {
        this.expandedProjects[id] = !this.isExpanded(id);
        this.saveExpandedState();
    },
    expandAll() {
        @foreach($parentProjects as $p)
            this.expandedProjects[{{ $p->id }}] = true;
        @endforeach
        this.saveExpandedState();
    },
    collapseAll() {
        @foreach($parentProjects as $p)
            this.expandedProjects[{{ $p->id }}] = false;
        @endforeach
        this.saveExpandedState();
    },
    saveExpandedState() {
        try {
            localStorage.setItem('projects_expanded_state', JSON.stringify(this.expandedProjects));
        } catch (e) {}
    },
    openAddParentModal() {
        this.editMode = false;
        this.editId = null;
        this.projectType = 'parent';
        this.form = {
            code: '',
            name: '',
            parent_id: '',
            department_id: '{{ request('department_id', '') }}',
            contract_amount: '',
            start_date: '',
            end_date: '',
            status: 'active',
            description: ''
        };
        this.modalOpen = true;
    },
    openAddSubModal(defaultParentId = '') {
        this.editMode = false;
        this.editId = null;
        this.projectType = 'sub';
        let defaultPid = defaultParentId;
        if (!defaultPid && this.parentProjectsList.length > 0) {
            defaultPid = this.parentProjectsList[0].id;
        }
        this.form = {
            code: '',
            name: '',
            parent_id: defaultPid,
            department_id: '{{ request('department_id', '') }}',
            contract_amount: '',
            start_date: '',
            end_date: '',
            status: 'active',
            description: ''
        };
        this.modalOpen = true;
    },
    openEditModal(prj) {
        this.editMode = true;
        this.editId = prj.id;
        this.projectType = prj.parent_id ? 'sub' : 'parent';
        this.form = {
            code: prj.code || '',
            name: prj.name,
            parent_id: prj.parent_id || '',
            department_id: prj.department_id || '',
            contract_amount: prj.contract_amount ? Math.round(parseFloat(prj.contract_amount)) : '',
            start_date: prj.start_date ? prj.start_date.substring(0, 10) : '',
            end_date: prj.end_date ? prj.end_date.substring(0, 10) : '',
            status: prj.status || 'active',
            description: prj.description || ''
        };
        this.modalOpen = true;
    }
}">

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Card 1: Proyek Utama -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center space-x-3.5">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-folder-tree text-lg"></i>
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Proyek Utama</div>
                <div class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $stats['total_parents'] }} <span class="text-xs font-semibold text-slate-400 font-normal">Proyek</span></div>
            </div>
        </div>

        <!-- Card 2: Sub-Proyek -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center space-x-3.5">
            <div class="w-12 h-12 rounded-xl bg-purple-50 border border-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-code-branch text-lg"></i>
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Sub-Proyek</div>
                <div class="text-xl font-extrabold text-purple-700 mt-0.5">{{ $stats['total_subs'] }} <span class="text-xs font-semibold text-slate-400 font-normal">Pekerjaan</span></div>
            </div>
        </div>

        <!-- Card 3: Total Nilai Kontrak -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs flex items-center space-x-3.5">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-coins text-lg"></i>
            </div>
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Nilai Kontrak</div>
                <div class="text-lg font-extrabold text-slate-900 mt-0.5 font-mono">Rp {{ number_format($stats['total_budget'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- Toolbar: Tombol Aksi & Filter -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 flex flex-wrap items-center justify-between gap-3">
        <!-- Tombol Aksi & Toggle Buka/Tutup Semua -->
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" 
                    @click="openAddParentModal()" 
                    class="px-3.5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-indigo-600/20 flex items-center space-x-2 cursor-pointer">
                <i class="fa-solid fa-folder-plus text-sm"></i>
                <span>+ Proyek Utama</span>
            </button>
            <button type="button" 
                    @click="openAddSubModal()" 
                    class="px-3.5 py-2.5 bg-purple-600 hover:bg-purple-700 text-white rounded-xl text-xs font-bold transition shadow-sm shadow-purple-600/20 flex items-center space-x-2 cursor-pointer">
                <i class="fa-solid fa-code-branch text-sm"></i>
                <span>+ Sub-Proyek</span>
            </button>

            @if($parentProjects->count() > 0)
                <div class="h-6 w-px bg-slate-200 mx-1 hidden sm:block"></div>
                <!-- Toggle Accordion Semua -->
                <div class="inline-flex rounded-xl p-0.5 bg-slate-100 border border-slate-200/80">
                    <button type="button" 
                            @click="expandAll()" 
                            class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition flex items-center space-x-1.5 text-slate-600 hover:text-indigo-700 hover:bg-white cursor-pointer"
                            title="Buka seluruh sub-proyek">
                        <i class="fa-solid fa-angles-down text-[10px] text-indigo-500"></i>
                        <span class="hidden md:inline">Buka Semua</span>
                    </button>
                    <button type="button" 
                            @click="collapseAll()" 
                            class="px-2.5 py-1.5 text-xs font-semibold rounded-lg transition flex items-center space-x-1.5 text-slate-600 hover:text-slate-900 hover:bg-white cursor-pointer"
                            title="Tutup seluruh sub-proyek">
                        <i class="fa-solid fa-angles-up text-[10px] text-slate-400"></i>
                        <span class="hidden md:inline">Tutup Semua</span>
                    </button>
                </div>
            @endif
        </div>

        <!-- Form Filter & Pencarian -->
        <form method="GET" action="{{ route('master.projects') }}" class="flex flex-wrap items-center gap-2">
            <!-- Filter Proyek Utama -->
            <select name="parent_id" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">-- Semua Proyek Utama --</option>
                @foreach($allParentProjects as $pp)
                    <option value="{{ $pp->id }}" {{ request('parent_id') == $pp->id ? 'selected' : '' }}>
                        📁 {{ $pp->name }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Departemen -->
            <select name="department_id" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">-- Semua Departemen --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                        🏢 {{ $dept->name }}
                    </option>
                @endforeach
            </select>

            <!-- Filter Status -->
            <select name="status" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <option value="">-- Semua Status --</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif (Berjalan)</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="on_hold" {{ request('status') == 'on_hold' ? 'selected' : '' }}>Ditunda (On Hold)</option>
            </select>

            <!-- Input Pencarian -->
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari kode atau nama..." 
                       class="pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none w-44 sm:w-52 transition">
            </div>

            @if(request('search') || request('parent_id') || request('department_id') || request('status'))
                <a href="{{ route('master.projects') }}" class="px-2.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition" title="Reset Filter">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- DAFTAR PROYEK UTAMA & SUB-PROYEK (TAMPILAN STRUKTUR BERJENJANG / GROUPED CONTAINERS) -->
    <div class="space-y-4">
        @forelse($parentProjects as $index => $parent)
            <!-- CARD CONTAINER PROYEK UTAMA -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden transition-all duration-200 hover:border-slate-300 hover:shadow-sm">
                
                <!-- HEADER PROYEK UTAMA (BARIS INDUK DENGAN ACCORDION TOGGLE) -->
                <div @click="toggleProject({{ $parent->id }})"
                     class="bg-gradient-to-r from-slate-50 via-indigo-50/20 to-white px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 cursor-pointer select-none transition group hover:bg-indigo-50/25"
                     :class="isExpanded({{ $parent->id }}) ? 'border-b border-slate-200/80' : ''">
                    <div class="flex items-center space-x-3">
                        <!-- Indikator Panah Buka / Tutup -->
                        <div class="w-6 h-6 rounded-lg bg-slate-100 group-hover:bg-indigo-100 text-slate-400 group-hover:text-indigo-600 flex items-center justify-center shrink-0 transition"
                             title="Buka / Tutup Sub-Proyek">
                            <i class="fa-solid fa-chevron-right text-[10px] transition-transform duration-200"
                               :class="{ 'rotate-90 text-indigo-600': isExpanded({{ $parent->id }}) }"></i>
                        </div>

                        <!-- Icon Folder Proyek Utama -->
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-indigo-700 text-white flex items-center justify-center shrink-0 shadow-sm shadow-indigo-600/30">
                            <i class="fa-solid fa-folder text-base"></i>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-extrabold text-slate-900 tracking-tight group-hover:text-indigo-700 transition-colors">
                                    {{ $parent->name }}
                                </span>
                                @if($parent->code)
                                    <span class="px-2 py-0.5 rounded-md font-mono text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $parent->code }}
                                    </span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200 uppercase tracking-wide">
                                    📁 Proyek Utama
                                </span>
                                @if($parent->department)
                                    <span class="inline-flex items-center space-x-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200" title="Departemen Pelaksana">
                                        <i class="fa-solid fa-building-user text-[9px]"></i>
                                        <span>{{ $parent->department->name }}</span>
                                    </span>
                                @endif
                                @if($parent->status === 'active')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Berjalan
                                    </span>
                                @elseif($parent->status === 'completed')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        <i class="fa-solid fa-check text-[9px] mr-1"></i> Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        Ditunda
                                    </span>
                                @endif
                            </div>
                            @if($parent->description)
                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $parent->description }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Metrics Proyek Utama & Aksi -->
                    <div class="flex items-center space-x-3">
                        <div class="text-right pr-3 border-r border-slate-200">
                            <div class="text-[10px] uppercase font-bold text-slate-400">Nilai Kontrak Proyek</div>
                            <div class="text-sm font-extrabold font-mono text-slate-900">
                                Rp {{ number_format($parent->contract_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Pill Indikator / Toggle Sub-Proyek -->
                        <div class="pr-2 border-r border-slate-200 hidden sm:block">
                            <button type="button" 
                                    @click.stop="toggleProject({{ $parent->id }})" 
                                    class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center space-x-1.5 border cursor-pointer"
                                    :class="isExpanded({{ $parent->id }}) 
                                        ? 'bg-purple-100 text-purple-800 border-purple-200 hover:bg-purple-200' 
                                        : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-purple-50 hover:text-purple-700 hover:border-purple-200'"
                                    title="Klik untuk buka / tutup sub-proyek">
                                <i class="fa-solid fa-code-branch text-[10px] text-purple-600"></i>
                                <span>{{ $parent->sub_projects_count }} Sub</span>
                                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 text-slate-400"
                                   :class="{ 'rotate-180 text-purple-700': isExpanded({{ $parent->id }}) }"></i>
                            </button>
                        </div>

                        <!-- Tombol Aksi Proyek Utama (dengan @click.stop agar tidak trigger buka/tutup accordion) -->
                        <div class="flex items-center space-x-1.5" @click.stop>
                            <button type="button" 
                                    @click="openAddSubModal({{ $parent->id }})" 
                                    class="px-2.5 py-1.5 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-bold transition shadow-xs flex items-center space-x-1 cursor-pointer"
                                    title="Tambah Sub-Proyek untuk {{ $parent->name }}">
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Sub-Proyek</span>
                            </button>
                            <button type="button" 
                                    @click="openEditModal({{ json_encode($parent) }})" 
                                    class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition cursor-pointer" 
                                    title="Edit Proyek Utama">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <form method="POST" action="{{ route('master.projects.destroy', $parent->id) }}" class="inline-block" onsubmit="return confirm('Hapus proyek utama \'{{ $parent->name }}\'? Semua sub-proyek di bawahnya akan menjadi mandiri.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Proyek Utama">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- SUB-PROYEK SECTION (COLLAPSIBLE / ACCORDION) -->
                <div x-show="isExpanded({{ $parent->id }})" 
                     x-collapse 
                     class="bg-slate-50/70 p-4 border-t border-slate-100">
                    @if($parent->subProjects->count() > 0)
                        <!-- Header Bar Sub-Proyek: Info Summary & Live Filter Cepat -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 px-1">
                            <div class="flex items-center space-x-2 text-xs">
                                <span class="font-extrabold text-purple-950 flex items-center space-x-1.5">
                                    <i class="fa-solid fa-list-check text-purple-600 text-xs"></i>
                                    <span>Sub-Proyek Terdaftar ({{ $parent->subProjects->count() }})</span>
                                </span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-500 font-medium">
                                    Total Anggaran: <strong class="text-purple-700 font-mono font-bold">Rp {{ number_format($parent->subProjects->sum('contract_amount'), 0, ',', '.') }}</strong>
                                </span>
                            </div>

                            @if($parent->subProjects->count() > 4)
                                <!-- Filter Pencarian Cepat Khusus Sub-Proyek di Proyek ini -->
                                <div class="relative w-48 sm:w-64">
                                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[10px]"></i>
                                    <input type="text" 
                                           x-model="subSearch[{{ $parent->id }}]" 
                                           placeholder="Filter sub-proyek di sini..." 
                                           class="w-full pl-7 pr-3 py-1 bg-white border border-slate-200 rounded-lg text-xs placeholder:text-slate-400 focus:ring-1 focus:ring-purple-500 focus:outline-none transition">
                                </div>
                            @endif
                        </div>

                        <div class="overflow-x-auto bg-white rounded-xl border border-slate-200/80 shadow-2xs {{ $parent->subProjects->count() > 10 ? 'max-h-[500px] overflow-y-auto' : '' }}">
                            <table class="w-full text-left text-xs text-slate-600">
                                <thead class="bg-purple-50/70 text-purple-950 uppercase tracking-wider font-bold text-[10px] border-b border-purple-100 sticky top-0 z-10 backdrop-blur-xs">
                                    <tr>
                                        <th class="px-4 py-2.5 w-12 text-center">#</th>
                                        <th class="px-4 py-2.5 w-28">Kode Sub</th>
                                        <th class="px-4 py-2.5">Nama Sub-Proyek</th>
                                        <th class="px-4 py-2.5">Departemen</th>
                                        <th class="px-4 py-2.5 text-right">Nilai Kontrak / Budget</th>
                                        <th class="px-4 py-2.5 text-center">Masa Kerja</th>
                                        <th class="px-4 py-2.5 text-center">Status</th>
                                        <th class="px-4 py-2.5 text-center">Transaksi</th>
                                        <th class="px-4 py-2.5 text-right w-24">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($parent->subProjects as $subIndex => $sub)
                                        <tr class="hover:bg-purple-50/20 transition"
                                            x-show="!subSearch[{{ $parent->id }}] || '{{ strtolower(addslashes($sub->name . ' ' . $sub->code . ' ' . ($sub->department ? $sub->department->name : ''))) }}'.includes((subSearch[{{ $parent->id }}] || '').toLowerCase())">
                                            <td class="px-4 py-2.5 text-center text-slate-400 font-mono text-[11px]">{{ $subIndex + 1 }}</td>
                                            <td class="px-4 py-2.5 font-mono font-bold text-slate-700 whitespace-nowrap">
                                                @if($sub->code)
                                                    <span class="bg-purple-50 text-purple-700 border border-purple-200 px-2 py-0.5 rounded text-[11px]">
                                                        {{ $sub->code }}
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 italic">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <div class="flex items-center space-x-2">
                                                    <span class="text-purple-400 font-bold select-none text-sm leading-none">↳</span>
                                                    <div>
                                                        <div class="font-bold text-slate-900 leading-snug">{{ $sub->name }}</div>
                                                        @if($sub->description)
                                                            <div class="text-[11px] text-slate-400 truncate max-w-sm">{{ $sub->description }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2.5 whitespace-nowrap">
                                                @if($sub->department)
                                                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200" title="Departemen Pelaksana">
                                                        <i class="fa-solid fa-building-user text-[8px]"></i>
                                                        <span>{{ $sub->department->name }}</span>
                                                    </span>
                                                @else
                                                    <span class="text-slate-400 italic text-[11px]">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-right font-mono font-bold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format($sub->contract_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="px-4 py-2.5 text-center text-[11px] text-slate-500 whitespace-nowrap">
                                                @if($sub->start_date || $sub->end_date)
                                                    <span>{{ $sub->start_date ? $sub->start_date->format('d/m/Y') : '?' }}</span>
                                                    <span class="mx-1 text-slate-300">&rarr;</span>
                                                    <span>{{ $sub->end_date ? $sub->end_date->format('d/m/Y') : '?' }}</span>
                                                @else
                                                    <span class="text-slate-400">-</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-center whitespace-nowrap">
                                                @if($sub->status === 'active')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span> Berjalan
                                                    </span>
                                                @elseif($sub->status === 'completed')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                        <i class="fa-solid fa-check text-[9px] mr-1"></i> Selesai
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                        Ditunda
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-2.5 text-center text-slate-600 font-semibold">
                                                {{ $sub->transactions_count }}
                                            </td>
                                            <td class="px-4 py-2.5 text-right space-x-1 whitespace-nowrap">
                                                <button type="button" 
                                                        @click="openEditModal({{ json_encode($sub) }})" 
                                                        class="p-1.5 text-slate-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition cursor-pointer" 
                                                        title="Edit Sub-Proyek">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="{{ route('master.projects.destroy', $sub->id) }}" class="inline-block" onsubmit="return confirm('Hapus sub-proyek \'{{ $sub->name }}\'?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Hapus Sub-Proyek">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-slate-50/90 text-xs font-bold text-slate-700 border-t border-slate-200">
                                    <tr>
                                        <td colspan="4" class="px-4 py-2.5 text-right font-extrabold text-slate-500 uppercase tracking-wider text-[10px]">
                                            Total Budget Sub-Proyek:
                                        </td>
                                        <td class="px-4 py-2.5 text-right font-mono text-purple-700 font-extrabold whitespace-nowrap">
                                            Rp {{ number_format($parent->subProjects->sum('contract_amount'), 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-2.5 text-center text-slate-400">-</td>
                                        <td class="px-4 py-2.5 text-center whitespace-nowrap text-[10px] text-slate-600">
                                            {{ $parent->subProjects->where('status', 'active')->count() }} Berjalan
                                        </td>
                                        <td class="px-4 py-2.5 text-center font-mono text-slate-700">
                                            {{ $parent->subProjects->sum('transactions_count') }}
                                        </td>
                                        <td class="px-4 py-2.5 text-right"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <!-- Tampilan jika belum ada sub-proyek -->
                        <div class="border-2 border-dashed border-slate-200 rounded-xl p-4 text-center bg-white/70">
                            <p class="text-xs text-slate-500">
                                <i class="fa-solid fa-info-circle text-indigo-400 mr-1"></i>
                                Belum ada sub-proyek di bawah <strong>{{ $parent->name }}</strong>. Transaksi dicatat langsung ke Proyek Utama ini.
                            </p>
                            <button type="button" 
                                    @click="openAddSubModal({{ $parent->id }})" 
                                    class="mt-2 inline-flex items-center space-x-1 px-3 py-1.5 text-xs font-bold text-purple-700 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg transition cursor-pointer">
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Sub-Proyek Pertama</span>
                            </button>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-400">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-folder-open text-2xl"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Belum Ada Proyek Utama</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 leading-relaxed">
                    Mulai dengan membuat Proyek Utama (misal: <em>Kemitraan TJL, Proyek DTG, Proyek DASTAN</em>), kemudian Anda dapat menambahkan sub-proyek di dalamnya.
                </p>
                <button type="button" 
                        @click="openAddParentModal()" 
                        class="mt-4 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition shadow-sm cursor-pointer">
                    <i class="fa-solid fa-plus mr-1"></i> Tambah Proyek Utama Sekarang
                </button>
            </div>
        @endforelse
    </div>

    <!-- MODAL FORM TAMBAH / EDIT (USER-FRIENDLY & JELAS TERPISAH) -->
    <div x-show="modalOpen" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-150">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between"
                 :class="projectType === 'parent' ? 'bg-indigo-50/70' : 'bg-purple-50/70'">
                <h3 class="font-bold text-slate-900 text-sm flex items-center space-x-2">
                    <i :class="projectType === 'parent' ? 'fa-solid fa-folder text-indigo-600' : 'fa-solid fa-code-branch text-purple-600'"></i>
                    <span x-text="editMode 
                        ? (projectType === 'parent' ? 'Edit Proyek Utama' : 'Edit Sub-Proyek')
                        : (projectType === 'parent' ? 'Tambah Proyek Utama Baru' : 'Tambah Sub-Proyek Baru')"></span>
                </h3>
                <button type="button" @click="modalOpen = false" class="text-slate-400 hover:text-slate-600 text-sm cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form :action="editMode ? '{{ url('master/projects') }}/' + editId : '{{ route('master.projects.store') }}'" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="_method" value="PUT" :disabled="!editMode">

                <!-- Pilihan Tipe Proyek (Tab Switcher hanya tampil saat buat baru) -->
                <div x-show="!editMode" class="bg-slate-100 p-1 rounded-xl grid grid-cols-2 gap-1">
                    <button type="button" 
                            @click="projectType = 'parent'; form.parent_id = ''" 
                            :class="projectType === 'parent' ? 'bg-white text-indigo-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                            class="py-2 text-xs rounded-lg transition flex items-center justify-center space-x-1.5 cursor-pointer">
                        <i class="fa-solid fa-folder text-xs"></i>
                        <span>1. Proyek Utama</span>
                    </button>
                    <button type="button" 
                            @click="projectType = 'sub'; if(parentProjectsList.length > 0 && !form.parent_id) form.parent_id = parentProjectsList[0].id" 
                            :class="projectType === 'sub' ? 'bg-white text-purple-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                            class="py-2 text-xs rounded-lg transition flex items-center justify-center space-x-1.5 cursor-pointer">
                        <i class="fa-solid fa-code-branch text-xs"></i>
                        <span>2. Sub-Proyek</span>
                    </button>
                </div>

                <!-- JIKA SUB-PROYEK: PILIH PROYEK INDUK (WAJIB) -->
                <div x-show="projectType === 'sub'" class="bg-purple-50/70 p-3.5 rounded-xl border border-purple-200 space-y-1.5">
                    <label class="block text-xs font-bold text-purple-950">
                        Proyek Utama (Induk) <span class="text-rose-500">*</span>
                    </label>
                    <select name="parent_id" 
                            x-model="form.parent_id" 
                            :disabled="projectType === 'parent'"
                            :required="projectType === 'sub'"
                            class="w-full px-3 py-2 bg-white border border-purple-300 rounded-lg text-xs font-bold text-slate-800 focus:ring-2 focus:ring-purple-500 focus:outline-none transition">
                        <option value="" disabled>-- Pilih Proyek Utama --</option>
                        <template x-for="pp in parentProjectsList" :key="pp.id">
                            <option :value="pp.id" 
                                    :disabled="editMode && editId == pp.id" 
                                    :selected="form.parent_id == pp.id"
                                    x-text="'📁 ' + pp.name + (pp.code ? ' (' + pp.code + ')' : '')"></option>
                        </template>
                    </select>
                    <p class="text-[10px] text-purple-700 font-medium">Sub-proyek ini otomatis dikelompokkan di bawah proyek utama terpilih.</p>
                </div>
                <!-- Input hidden parent_id jika proyek utama -->
                <input type="hidden" name="parent_id" value="" x-show="projectType === 'parent'" :disabled="projectType === 'sub'">

                <!-- Kode & Nama -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kode (Opsional)</label>
                        <input type="text" 
                               name="code" 
                               x-model="form.code" 
                               :placeholder="projectType === 'parent' ? 'PRJ-TJL' : 'SUB-01'" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono uppercase focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            <span x-text="projectType === 'parent' ? 'Nama Proyek Utama' : 'Nama Sub-Proyek'"></span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="name" 
                               x-model="form.name" 
                               required 
                               :placeholder="projectType === 'parent' ? 'Contoh: Kemitraan TJL' : 'Contoh: lowongan ABC atau Pekerjaan Pondasi'" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>
                </div>

                <!-- Departemen Pelaksana (Opsional) -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        🏢 Departemen / Divisi Pelaksana (Opsional)
                    </label>
                    <select name="department_id" 
                            x-model="form.department_id" 
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                        <option value="">-- Tanpa Departemen Khusus (Proyek Mandiri) --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">🏢 {{ $dept->name }} {{ $dept->code ? '('.$dept->code.')' : '' }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1">Pilih jika pekerjaan ini dijalankan oleh divisi/departemen resmi tertentu (misal: Divisi Operasional, Divisi TJL).</p>
                </div>

                <!-- Nilai Kontrak & Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nilai Kontrak / Budget (Rp)</label>
                        <input type="number" 
                               step="any" 
                               name="contract_amount" 
                               x-model="form.contract_amount" 
                               placeholder="0" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                        <select name="status" 
                                x-model="form.status" 
                                required 
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                            <option value="active">Berjalan (Active)</option>
                            <option value="completed">Selesai (Completed)</option>
                            <option value="on_hold">Ditunda (On Hold)</option>
                        </select>
                    </div>
                </div>

                <!-- Masa Kerja Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" 
                               name="start_date" 
                               x-model="form.start_date" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Selesai</label>
                        <input type="date" 
                               name="end_date" 
                               x-model="form.end_date" 
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none transition">
                    </div>
                </div>

                <!-- Keterangan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Catatan</label>
                    <textarea name="description" 
                              x-model="form.description" 
                              rows="2" 
                              placeholder="Deskripsi ruang lingkup, detail pekerjaan, lokasi..." 
                              class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none transition"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" 
                            :class="projectType === 'parent' ? 'bg-indigo-600 hover:bg-indigo-700 shadow-indigo-600/20' : 'bg-purple-600 hover:bg-purple-700 shadow-purple-600/20'"
                            class="px-5 py-2 text-white rounded-xl text-xs font-bold transition shadow-md cursor-pointer">
                        <span x-text="editMode ? 'Simpan Perubahan' : (projectType === 'parent' ? 'Simpan Proyek Utama' : 'Simpan Sub-Proyek')"></span>
                    </button>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection
