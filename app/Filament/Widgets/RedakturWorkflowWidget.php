<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class RedakturWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isAdmin());
    }

    protected function getHeading(): string
    {
        return __('redaktur_queue');
    }

    protected function getDescription(): string
    {
        return __('redaktur_queue_desc');
    }

    protected function getTone(): string
    {
        return 'info';
    }

    protected function getIcon(): string
    {
        return 'heroicon-m-document-check';
    }

    protected function getQuickLabel(): string
    {
        return __('redaktur');
    }

    protected function getItems(): array
    {
        return [
            [
                'label' => __('final_review_queue'),
                'count' => Article::query()->where('workflow_status', WorkflowStatus::FinalReview->value)->count(),
                'url' => $this->queueUrl('redaktur_queue'),
                'tone' => 'gray',
                'hint' => __('ready_final_approval'),
            ],
        ];
    }
}