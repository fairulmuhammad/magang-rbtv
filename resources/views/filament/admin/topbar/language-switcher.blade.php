@php
    $currentLocale = auth()->user()?->locale ?? app()->getLocale();
    $localeNames = [
        'en' => 'English',
        'id' => 'Bahasa Indonesia',
    ];
@endphp

<x-filament::dropdown
    placement="bottom-end"
    teleport
    class="fi-lang-switcher"
>
    <x-slot name="trigger">
        <button
            aria-label="Switch language"
            type="button"
            class="fi-lang-switcher-trigger"
        >
            <x-filament::icon
                :icon="\Filament\Support\Icons\Heroicon::OutlinedLanguage"
                class="fi-lang-switcher-icon"
            />
            <span class="fi-lang-switcher-label">{{ $localeNames[$currentLocale] ?? 'English' }}</span>
            <x-filament::icon
                :icon="\Filament\Support\Icons\Heroicon::OutlinedChevronDown"
                class="fi-lang-switcher-chevron"
            />
        </button>
    </x-slot>

    <x-filament::dropdown.header
        icon="heroicon-o-language"
    >
        Pilihan Bahasa
    </x-filament::dropdown.header>

    <x-filament::dropdown.list>
        @foreach ($localeNames as $code => $name)
            <form method="POST" action="{{ route('filament.admin.locale.switch') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $code }}">
                <x-filament::dropdown.list.item
                    :color="$currentLocale === $code ? 'primary' : 'gray'"
                    tag="button"
                    type="submit"
                    :icon="$currentLocale === $code
                        ? \Filament\Support\Icons\Heroicon::OutlinedCheckCircle
                        : \Filament\Support\Icons\Heroicon::OutlinedLanguage"
                >
                    {{ $name }}
                    @if ($currentLocale === $code)
                        <span class="ml-auto text-xs text-gray-400 dark:text-gray-500">✓</span>
                    @endif
                </x-filament::dropdown.list.item>
            </form>
        @endforeach
    </x-filament::dropdown.list>
</x-filament::dropdown>
