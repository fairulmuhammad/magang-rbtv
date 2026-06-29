<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class WriterWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isWriter());
    }

    protected function getHeading(): string
    {
        return __('writer_queue');
    }

    protected function getDescription(): string
    {
        return __('writer_queue_desc');
    }

    protected function getTone(): string
    {
        return 'gray';
    }

    protected function getIcon(): string
    {
        return 'heroicon-m-pencil-square';
    }

    protected function getQuickLabel(): string
    {
        return __('writer');
    }

    protected function getItems(): array
    {
        $userId = $this->currentUserId();

        return [
            [
                'label' => __('draft'),
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::Draft->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'gray',
                'hint' => __('unsubmitted_articles'),
            ],
            [
                'label' => __('revision_requested'),
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::RevisionRequested->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'warning',
                'hint' => __('needs_editorial_changes'),
            ],
            [
                'label' => __('needs_resubmit'),
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::Revised->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'info',
                'hint' => __('ready_to_send_back'),
            ],
        ];
    }
}