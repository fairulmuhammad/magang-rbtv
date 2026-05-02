@php
    $previousUrl = url()->previous();
@endphp

<x-filament-panels::page>
    <!-- Original form content -->
    @isset($this->form)
        <x-filament-panels::form wire:submit="save" :action="$this->getFormAction()">
            {{ $this->form }}

            <x-filament-panels::form.actions :actions="$this->getCachedFormActions()" :full-width="$this->hasFullWidthFormActions()" />
        </x-filament-panels::form>
    @endisset

    <!-- Audit Timeline -->
    <div class="mt-8 space-y-6">
        @include('filament.articles.audit-timeline', ['auditLogs' => $auditLogs])
    </div>
</x-filament-panels::page>
