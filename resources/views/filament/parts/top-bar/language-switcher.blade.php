<div class="language-switcher">
    <form method="POST" action="{{ route('filament.admin.locale.switch') }}" class="flex items-center">
        @csrf
        <input type="hidden" name="locale" value="id">
        <button type="submit" class="language-switcher-btn inline-flex items-center gap-1 px-2 py-1.5 text-sm font-medium rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-colors">
            <x-filament::icon icon="heroicon-o-globe" class="h-4 w-4" />
            <span>ID</span>
            <x-filament::icon icon="heroicon-o-chevron-down" class="h-4 w-4" />
        </button>
    </form>
</div>
