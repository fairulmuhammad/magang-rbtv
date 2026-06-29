@php
    $currentLocale = auth()->user()?->locale ?? app()->getLocale();
    $locales = [
        'en' => 'EN',
        'id' => 'ID',
    ];
    $localeNames = [
        'en' => 'English',
        'id' => 'Bahasa Indonesia',
    ];
@endphp

<div x-data="{ open: false }" class="relative">
    <button
        @click="open = !open"
        @click.outside="open = false"
        type="button"
        class="fi-topbar-group-btn flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-gray-500 transition-colors hover:bg-gray-100 hover:text-gray-700 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-gray-200"
    >
        <x-filament::icon
            :icon="\Filament\Support\Icons\Heroicon::OutlinedLanguage"
            class="h-5 w-5"
        />
        <span class="hidden sm:inline">{{ $locales[$currentLocale] ?? 'EN' }}</span>
        <x-filament::icon
            :icon="\Filament\Support\Icons\Heroicon::OutlinedChevronDown"
            class="h-4 w-4"
        />
    </button>

    <div
        x-show="open"
        x-transition
        class="absolute right-0 z-50 mt-1 min-w-[160px] overflow-hidden rounded-lg bg-white shadow-lg ring-1 ring-gray-950/5 dark:bg-gray-800 dark:ring-white/20"
    >
        @foreach ($locales as $code => $label)
            <form method="POST" action="{{ route('filament.admin.locale.switch') }}">
                @csrf
                <input type="hidden" name="locale" value="{{ $code }}">
                <button
                    type="submit"
                    @class([
                        'flex w-full items-center gap-3 px-4 py-2.5 text-sm font-medium transition-colors',
                        'text-primary-600 dark:text-primary-400' => $currentLocale === $code,
                        'text-gray-700 hover:bg-gray-50 dark:text-gray-300 dark:hover:bg-gray-700' => $currentLocale !== $code,
                    ])
                >
                    <x-filament::icon
                        :icon="$currentLocale === $code
                            ? \Filament\Support\Icons\Heroicon::OutlinedCheckCircle
                            : \Filament\Support\Icons\Heroicon::OutlinedLanguage"
                        class="h-5 w-5 shrink-0"
                    />
                    {{ $localeNames[$code] }}
                    @if ($currentLocale === $code)
                        <span class="ml-auto text-xs text-gray-400 dark:text-gray-500">✓</span>
                    @endif
                </button>
            </form>
        @endforeach
    </div>
</div>
