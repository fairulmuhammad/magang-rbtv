<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class WriterWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isWriter() || $user?->isAdmin());
    }

    protected function getHeading(): string
    {
        return 'Writer Queue';
    }

    protected function getDescription(): string
    {
        return 'Drafts and revision work that still belongs to the writer.';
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
        return 'Writer';
    }

    protected function getItems(): array
    {
        $userId = $this->currentUserId();

        return [
            [
                'label' => 'Draft',
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::Draft->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'gray',
                'hint' => 'Unsubmitted articles',
            ],
            [
                'label' => 'Revision Requested',
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::RevisionRequested->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'warning',
                'hint' => 'Needs editorial changes',
            ],
            [
                'label' => 'Needs Resubmit',
                'count' => Article::query()->where('user_id', $userId)->where('workflow_status', WorkflowStatus::Revised->value)->count(),
                'url' => $this->queueUrl('writer_queue'),
                'tone' => 'info',
                'hint' => 'Ready to send back',
            ],
        ];
    }
}