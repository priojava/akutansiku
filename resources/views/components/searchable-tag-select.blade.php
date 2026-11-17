@props([
    'name' => 'tag_id',
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Tanpa Tag Label --',
    'required' => false,
    'bgColor' => 'bg-slate-50',
])

@php
    $formattedOptions = collect($options)->map(function($t) {
        if (is_array($t)) {
            return [
                'id' => (string)($t['id'] ?? ''),
                'name' => (string)($t['name'] ?? ''),
                'description' => (string)($t['description'] ?? ''),
            ];
        }
        return [
            'id' => (string)($t->id ?? ''),
            'name' => (string)($t->name ?? ''),
            'description' => (string)($t->description ?? ''),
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
            return this.options.filter(t => 
                (t.name && t.name.toLowerCase().includes(s)) || 
                (t.description && t.description.toLowerCase().includes(s))
            );
        },
        getSelected() {
            return this.options.find(t => String(t.id) === String(this.selected));
        },
        selectTag(t) {
            this.selected = t ? String(t.id) : '';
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
        class="w-full min-h-[38px] px-3.5 py-2 {{ $bgColor }} border border-slate-300 rounded-lg text-xs cursor-pointer flex items-center justify-between hover:bg-slate-100/80 transition focus-within:ring-2 focus-within:ring-blue-500 shadow-2xs"
        :class="selected ? 'border-blue-400 bg-blue-50/20' : ''">
        
        <div class="flex items-center space-x-2 truncate pr-2">
            <template x-if="getSelected()">
                <div class="flex items-center space-x-1.5 truncate">
                    <span class="text-xs">🏷️</span>
                    <span class="font-bold text-slate-800" x-text="getSelected().name"></span>
                    <span x-show="getSelected().description" class="text-[10px] text-slate-400 truncate" x-text="'(' + getSelected().description + ')'"></span>
                </div>
            </template>
            <template x-if="!getSelected()">
                <span class="text-slate-400">{{ $placeholder }}</span>
            </template>
        </div>

        <div class="flex items-center space-x-1.5 text-slate-400 flex-shrink-0">
            <i class="fa-solid fa-tags text-[11px] text-slate-400"></i>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180 text-blue-600' : ''"></i>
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
                    placeholder="Cari tag / label bebas..."
                    @keydown.escape="open = false"
                    class="w-full pl-8 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <!-- Options List -->
        <div class="max-h-56 overflow-y-auto divide-y divide-slate-50">
            @if(!$required)
                <div @click="selectTag(null)"
                    class="p-2.5 text-xs hover:bg-slate-50 cursor-pointer text-slate-400 italic flex items-center justify-between">
                    <span>-- Tanpa Tag Label --</span>
                    <i x-show="!selected" class="fa-solid fa-check text-slate-400 text-xs"></i>
                </div>
            @endif

            <template x-for="t in filteredOptions" :key="t.id">
                <div @click="selectTag(t)"
                    class="p-2.5 text-xs hover:bg-blue-50 cursor-pointer flex items-center justify-between transition"
                    :class="String(selected) === String(t.id) ? 'bg-blue-50/70 font-semibold' : ''">
                    <div class="truncate pr-2">
                        <div class="flex items-center space-x-1.5">
                            <span>🏷️</span>
                            <span class="text-slate-800 font-medium" x-text="t.name"></span>
                        </div>
                        <div x-show="t.description" class="text-[10px] text-slate-400 mt-0.5 pl-5 truncate" x-text="t.description"></div>
                    </div>
                    <i x-show="String(selected) === String(t.id)" class="fa-solid fa-check text-blue-600 text-xs flex-shrink-0"></i>
                </div>
            </template>

            <div x-show="options.length > 0 && filteredOptions.length === 0" class="p-4 text-center text-xs text-slate-400">
                <i class="fa-solid fa-circle-exclamation mr-1 text-slate-300"></i> Tidak ada tag yang cocok.
            </div>

            <div x-show="options.length === 0" class="p-4 text-center text-xs text-slate-400">
                <i class="fa-solid fa-tag text-slate-300 text-base mb-1 block"></i>
                <div class="font-medium text-slate-600">Belum ada master tag.</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Tag digunakan untuk pelabelan bebas transaksi.</div>
                <div class="mt-2.5">
                    <a href="{{ route('master.tags') }}" target="_blank" 
                       class="inline-flex items-center text-[11px] font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100/80 px-2.5 py-1 rounded-md border border-blue-200 transition">
                        <i class="fa-solid fa-plus mr-1 text-[9px]"></i> + Buat Tag Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Dropdown Footer -->
        <div class="p-2 border-t border-slate-100 bg-slate-50/80 flex items-center justify-between text-[11px]">
            <span class="text-slate-400">Total: <strong class="text-slate-600" x-text="options.length"></strong> tag</span>
            <span class="text-[10px] text-slate-400">ESC untuk batal</span>
        </div>
    </div>
</div>
