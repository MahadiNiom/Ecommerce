@props([
    'name',
    'label',
    'options' => [],
    'initial' => '',
    'placeholder' => 'All',
    'searchPlaceholder' => 'Search…',
])

@php
    $normalizedOptions = collect($options)
        ->map(fn ($option) => [
            'value' => (string) \Illuminate\Support\Arr::get($option, 'value'),
            'label' => (string) \Illuminate\Support\Arr::get($option, 'label'),
        ])
        ->values()
        ->all();
@endphp

<div x-data="searchableSelect({
        initial: @js((string) $initial),
        options: @js($normalizedOptions),
        placeholder: @js($placeholder),
     })"
     @click.outside="open = false"
     @keydown.escape.stop="open = false">
    <label for="{{ $name }}-filter" class="label">{{ $label }}</label>

    <input type="hidden" name="{{ $name }}" value="{{ $initial }}" :value="selected">

    <div class="relative">
        <button type="button" id="{{ $name }}-filter" @click="toggle()"
                class="input flex items-center justify-between gap-2 text-left"
                aria-haspopup="listbox"
                :aria-expanded="open ? 'true' : 'false'">
            <span class="truncate" :class="selectedLabel ? 'text-stone-800' : 'text-stone-400'" x-text="selectedLabel || @js($placeholder)"></span>
            <svg class="h-4 w-4 shrink-0 text-stone-400 transition-transform" :class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
        </button>

        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="absolute left-0 right-0 z-50 mt-2 rounded-2xl border border-stone-200 bg-white p-1.5 shadow-lift">
            <div class="p-1">
                <input type="text" x-ref="search" x-model="query"
                       placeholder="{{ $searchPlaceholder }}" autocomplete="off"
                       class="input !py-2 text-sm" aria-label="{{ $searchPlaceholder }}">
            </div>

            <ul class="max-h-60 overflow-y-auto" role="listbox" aria-label="{{ $label }}">
                <li>
                    <button type="button" @click="clear()"
                            class="flex w-full items-center justify-between rounded-xl px-3 py-2 text-left text-sm text-stone-600 transition-colors hover:bg-emerald-50 hover:text-emerald-800"
                            :class="selected === '' && 'font-semibold text-emerald-800'">
                        <span>{{ $placeholder }}</span>
                        <svg x-show="selected === ''" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    </button>
                </li>

                <template x-for="option in filteredOptions" :key="option.value">
                    <li>
                        <button type="button" @click="choose(option)"
                                class="flex w-full items-center justify-between gap-2 rounded-xl px-3 py-2 text-left text-sm text-stone-600 transition-colors hover:bg-emerald-50 hover:text-emerald-800"
                                :class="String(option.value) === selected && 'font-semibold text-emerald-800'">
                            <span class="truncate" x-text="option.label"></span>
                            <svg x-show="String(option.value) === selected" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </button>
                    </li>
                </template>

                <li x-show="filteredOptions.length === 0" class="px-3 py-4 text-center text-sm text-stone-500">
                    No matches
                </li>
            </ul>
        </div>
    </div>
</div>
