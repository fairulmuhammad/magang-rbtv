@php
    $previousUrl = url()->previous();
@endphp

<x-filament::page>
    <!-- Original form content -->
    @isset($this->form)
        <x-filament::form wire:submit="save" :action="$this->getFormAction()">
            {{ $this->form }}

            {{-- Form actions rendered by Filament; custom actions removed to avoid missing component error. --}}
        </x-filament::form>
    @endisset

    <!-- Audit Timeline -->
    <div class="mt-8 space-y-6">
        @include('filament.articles.audit-timeline', ['auditLogs' => $auditLogs])
    </div>
</x-filament::page>
