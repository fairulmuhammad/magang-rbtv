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
        return __('supervisor');
    }

    protected function getItems(): array
    {
        return [
            [
                'label' => __('submitted'),
                'count' => Article::query()->where('workflow_status', WorkflowStatus::Submitted->value)->count(),
                'url' => $this->queueUrl('supervisor_queue'),
                'tone' => 'info',
                'hint' => __('waiting_first_review'),
            ],
            [
                'label' => __('revised_waiting_review'),
                'count' => Article::query()->where('workflow_status', WorkflowStatus::Revised->value)->count(),
                'url' => $this->queueUrl('supervisor_queue'),
                'tone' => 'warning',
                'hint' => __('returned_by_writer'),
            ],
        ];
    }
}