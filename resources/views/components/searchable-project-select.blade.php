@props([
    'name' => 'project_id',
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Tanpa Proyek --',
    'required' => false,
    'bgColor' => 'bg-white',
])

@php
    $formattedOptions = collect($options)->map(function($p) {
        if (is_array($p)) {
            return [
                'id' => (string)($p['id'] ?? ''),
                'name' => (string)($p['name'] ?? ''),
                'code' => (string)($p['code'] ?? ''),
                'parent_id' => $p['parent_id'] ?? null,
                'parent_name' => (string)($p['parent_name'] ?? ($p['parent']['name'] ?? '')),
                'department_id' => $p['department_id'] ?? null,
            ];
        }
        return [
            'id' => (string)($p->id ?? ''),
            'name' => (string)($p->name ?? ''),
            'code' => (string)($p->code ?? ''),
            'parent_id' => $p->parent_id ?? null,
            'parent_name' => (string)($p->parent?->name ?? ''),
            'department_id' => $p->department_id ?? null,
        ];
    })->values()->all();

    $initialSelected = (string)old($name, $selected ?? '');
@endphp

<div x-data="{
        open: false,
        dropUp: false,
        search: '',
        selected: '{{ $initialSelected }}',
        options: {{ Js::from($formattedOptions) }},
        checkPosition() {
            this.$nextTick(() => {
                let rect = this.$el.getBoundingClientRect();
                let spaceBelow = window.innerHeight - rect.bottom;
                let spaceAbove = rect.top;
                this.dropUp = (spaceBelow < 300 && spaceAbove > spaceBelow) || spaceBelow < 220;
            });
        },
        get filteredOptions() {
            if (!this.search) return this.options;
            let s = this.search.toLowerCase();
            return this.options.filter(p => 
                (p.name && p.name.toLowerCase().includes(s)) || 
                (p.code && p.code.toLowerCase().includes(s)) || 
                (p.parent_name && p.parent_name.toLowerCase().includes(s))
            );
        },
        getSelected() {
            return this.options.find(p => String(p.id) === String(this.selected));
        },
        selectProject(p) {
            if (p) {
                this.selected = String(p.id);
                this.$dispatch('project-selected', {
                    project_id: p.id,
                    department_id: p.department_id || null,
                    project: p
                });
            } else {
                this.selected = '';
                this.$dispatch('project-selected', {
                    project_id: null,
                    department_id: null,
                    project: null
                });
            }
            this.open = false;
            this.search = '';
        }
    }" 
    class="relative w-full text-left"
    :class="open ? 'z-40' : 'z-10'"
    @click.away="open = false">
    
    <input type="hidden" name="{{ $name }}" :value="selected" {{ $required ? 'required' : '' }}>

    <!-- Trigger Input / Display Box -->
    <div @click="open = !open; if(open) { checkPosition(); $nextTick(() => $refs.searchInput.focus()); }"
        class="w-full min-h-[38px] px-3.5 py-2 {{ $bgColor }} border border-slate-300 rounded-lg text-xs cursor-pointer flex items-center justify-between hover:bg-slate-100/80 transition focus-within:ring-2 focus-within:ring-indigo-500 shadow-2xs"
        :class="selected ? 'border-indigo-400 bg-indigo-50/20' : ''">
        
        <div class="flex items-center space-x-2 truncate pr-2">
            <template x-if="getSelected()">
                <div class="flex items-center space-x-1.5 truncate">
                    <!-- Icon Proyek Utama vs Sub-Proyek -->
                    <template x-if="!getSelected().parent_id">
                        <span class="inline-flex items-center text-indigo-700 font-bold text-xs truncate">
                            <span class="mr-1">📁</span>
                            <span x-text="getSelected().name"></span>
                        </span>
                    </template>
                    <template x-if="getSelected().parent_id">
                        <span class="inline-flex items-center text-purple-700 font-bold text-xs truncate">
                            <span class="text-purple-500 mr-1 font-bold">↳</span>
                            <span x-text="getSelected().name"></span>
                            <span class="text-[10px] text-slate-400 font-normal ml-1 truncate" x-text="'(' + getSelected().parent_name + ')'"></span>
                        </span>
                    </template>

                    <!-- Kode Proyek -->
                    <span x-show="getSelected().code" 
                          class="font-mono text-[10px] px-1.5 py-0.5 rounded font-semibold border"
                          :class="getSelected().parent_id ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200'"
                          x-text="getSelected().code"></span>
                </div>
            </template>
            <template x-if="!getSelected()">
                <span class="text-slate-400">{{ $placeholder }}</span>
            </template>
        </div>

        <div class="flex items-center space-x-1.5 text-slate-400 flex-shrink-0">
            <i class="fa-solid fa-diagram-project text-[11px] text-indigo-500"></i>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180 text-indigo-600' : ''"></i>
        </div>
    </div>

    <!-- Dropdown Menu with Search -->
    <div x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        :class="dropUp ? 'bottom-full mb-1.5' : 'top-full mt-1.5'"
        class="absolute z-50 left-0 right-0 bg-white border border-slate-300 rounded-xl shadow-2xl overflow-hidden">
        
        <!-- Search Input Header -->
        <div class="p-2 border-b border-slate-100 bg-slate-50">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                <input type="text" x-ref="searchInput" x-model="search"
                    placeholder="Cari proyek utama / sub-proyek (nama / kode)..."
                    @keydown.escape="open = false"
                    class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <!-- Options List -->
        <div class="max-h-60 overflow-y-auto divide-y divide-slate-50">
            @if(!$required)
                <div @click="selectProject(null)"
                    class="p-2.5 text-xs hover:bg-slate-50 cursor-pointer text-slate-400 italic flex items-center justify-between">
                    <span>-- Tanpa Proyek (Bukan Alokasi Proyek) --</span>
                    <i x-show="!selected" class="fa-solid fa-check text-slate-400 text-xs"></i>
                </div>
            @endif

            <template x-for="p in filteredOptions" :key="p.id">
                <div @click="selectProject(p)"
                    class="p-2.5 text-xs cursor-pointer flex items-center justify-between transition"
                    :class="[
                        String(selected) === String(p.id) ? (p.parent_id ? 'bg-purple-50/80 font-semibold' : 'bg-indigo-50/80 font-semibold') : 'hover:bg-slate-50',
                        p.parent_id ? 'pl-6' : 'bg-slate-50/40'
                    ]">
                    <div class="truncate pr-2">
                        <div class="flex items-center space-x-1.5 truncate">
                            <template x-if="!p.parent_id">
                                <span class="text-indigo-600 font-extrabold text-xs">📁</span>
                            </template>
                            <template x-if="p.parent_id">
                                <span class="text-purple-500 font-bold text-sm leading-none">↳</span>
                            </template>
                            
                            <span class="truncate"
                                  :class="p.parent_id ? 'text-slate-800 font-medium' : 'text-slate-900 font-bold'"
                                  x-text="p.name"></span>

                            <span x-show="p.parent_id" 
                                  class="text-[10px] text-slate-400 truncate font-normal" 
                                  x-text="'(' + p.parent_name + ')'"></span>

                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold border"
                                  :class="p.parent_id ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-indigo-50 text-indigo-700 border-indigo-200'"
                                  x-text="p.parent_id ? 'Sub' : 'Utama'"></span>
                        </div>

                        <div class="text-[10px] text-slate-400 mt-0.5 flex items-center space-x-2 pl-4">
                            <span x-show="p.code" class="font-mono font-semibold text-slate-600" x-text="'Kode: ' + p.code"></span>
                        </div>
                    </div>
                    <i x-show="String(selected) === String(p.id)" 
                       class="fa-solid fa-check text-xs flex-shrink-0"
                       :class="p.parent_id ? 'text-purple-600' : 'text-indigo-600'"></i>
                </div>
            </template>

            <div x-show="options.length > 0 && filteredOptions.length === 0" class="p-4 text-center text-xs text-slate-400">
                <i class="fa-solid fa-circle-exclamation mr-1 text-slate-300"></i> Tidak ada proyek yang cocok dengan kata kunci.
            </div>

            <div x-show="options.length === 0" class="p-4 text-center text-xs text-slate-400">
                <i class="fa-solid fa-folder-open text-slate-300 text-base mb-1 block"></i>
                <div class="font-medium text-slate-600">Belum ada data proyek aktif.</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Buat proyek utama dan sub-proyek terlebih dahulu.</div>
                <div class="mt-2.5">
                    <a href="{{ route('master.projects') }}" target="_blank" 
                       class="inline-flex items-center text-[11px] font-semibold text-indigo-600 hover:text-indigo-700 bg-indigo-50 hover:bg-indigo-100/80 px-2.5 py-1 rounded-md border border-indigo-200 transition">
                        <i class="fa-solid fa-plus mr-1 text-[9px]"></i> + Buat Proyek Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Dropdown Footer -->
        <div class="p-2 border-t border-slate-100 bg-slate-50/80 flex items-center justify-between text-[11px]">
            <span class="text-slate-400">Total: <strong class="text-slate-600" x-text="options.length"></strong> proyek & sub-proyek</span>
            <span class="text-[10px] text-slate-400">ESC untuk batal</span>
        </div>
    </div>
</div>
