@php
    $currentLocale = auth()->user()?->locale ?? app()->getLocale();
    $targetLocale = $currentLocale === 'id' ? 'en' : 'id';
    $localeFlags = [
        'en' => '🇬🇧',
        'id' => '🇮🇩',
    ];
    $localeLabels = [
        'en' => 'EN',
        'id' => 'ID',
    ];
    $localeNames = [
        'en' => 'English',
        'id' => 'Bahasa Indonesia',
    ];
@endphp

<form method="POST" action="{{ route('filament.admin.locale.switch') }}" class="fi-lang-switcher-form">
    @csrf
    <input type="hidden" name="locale" value="{{ $targetLocale }}">
    <button
        type="submit"
        title="Pilihan Bahasa: {{ $localeNames[$currentLocale] ?? 'English' }}"
        class="fi-lang-switcher-btn"
    >
        <span class="fi-lang-switcher-flag">{{ $localeFlags[$currentLocale] ?? '🇬🇧' }}</span>
        <span class="fi-lang-switcher-text">{{ $localeLabels[$currentLocale] ?? 'EN' }}</span>
    </button>
</form>
