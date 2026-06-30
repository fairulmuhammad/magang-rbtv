<form
    action="{{ filament()->getLogoutUrl() }}"
    method="post"
    class="fi-topbar-logout-form flex items-center"
>
    @csrf

    <x-filament::icon-button
        color="gray"
        icon="heroicon-o-arrow-left-on-rectangle"
        label="Sign out"
        tag="button"
        type="submit"
        tooltip="Sign out"
    />
</form>