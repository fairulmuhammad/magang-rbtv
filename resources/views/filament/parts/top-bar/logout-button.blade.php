<button 
    type="button" 
    class="logout-button flex items-center gap-1 px-2 py-1.5 text-sm font-medium rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition-colors" 
    onclick="event.preventDefault(); document.getElementById('logout-form').submit()"
    title="Sign out"
>
    <x-filament::icon icon="heroicon-o-arrow-right-on-rectangle" class="h-4 w-4" />
</button>
<form id="logout-form" action="{{ route('filament.auth.logout') }}" method="POST" class="hidden">
    @csrf
</form>