<form
    action="{{ filament()->getLogoutUrl() }}"
    method="post"
    class="fi-topbar-logout-form"
>
    @csrf

    <x-filament::button
        color="gray"
        :icon="\Filament\Support\Icons\Heroicon::ArrowLeftOnRectangle"
        labeled-from="sm"
        tag="button"
        type="submit"
    >
        Sign out
    </x-filament::button>
</form>
