<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class SupervisorWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 5;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isEditor() || $user?->isAdmin());
    }

    protected function getHeading(): string
    {
        return 'Supervisor Queue';
    }

    protected function getDescription(): string
    {
        return 'Submissions waiting for review and revised articles waiting to be checked again.';
    }

    protected function getTone(): string
    {
        return 'info';
    }

    protected function getIcon(): string
    {
        return 'heroicon-m-eye';
    }

    protected function getQuickLabel(): string
    {
        return 'Supervisor';
    }

    protected function getItems(): array
    {
        return [
            [
                'label' => 'Submitted',
                'count' => Article::query()->where('workflow_status', WorkflowStatus::Submitted->value)->count(),
                'url' => $this->queueUrl('supervisor_queue'),
                'tone' => 'info',
                'hint' => 'Waiting for the first review',
            ],
            [
                'label' => 'Revised Waiting Review',
                'count' => Article::query()->where('workflow_status', WorkflowStatus::Revised->value)->count(),
                'url' => $this->queueUrl('supervisor_queue'),
                'tone' => 'warning',
                'hint' => 'Returned by the writer and ready again',
            ],
        ];
    }
}