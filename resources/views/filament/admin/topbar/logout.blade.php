<form
    action="{{ filament()->getLogoutUrl() }}"
    method="post"
    class="fi-topbar-logout-form"
>
    @csrf

    <button
        type="submit"
        title="Sign out"
        class="fi-topbar-logout-btn"
    >
        <x-filament::icon
            icon="heroicon-o-arrow-left-on-rectangle"
            class="fi-topbar-logout-icon"
        />
    </button>
</form>