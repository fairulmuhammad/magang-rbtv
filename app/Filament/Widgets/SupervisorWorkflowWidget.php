<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class SupervisorWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isEditor());
    }

    protected function getHeading(): string
    {
        return __('supervisor_queue');
    }

    protected function getDescription(): string
    {
        return __('supervisor_queue_desc');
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