<?php

namespace App\Filament\Widgets;

use App\Enums\WorkflowStatus;
use App\Models\Article;

class RedakturWorkflowWidget extends WorkflowQueueWidget
{
    protected static ?int $sort = 6;

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->isAdmin());
    }

    protected function getHeading(): string
    {
        return 'Redaktur Queue';
    }

    protected function getDescription(): string
    {
        return 'Final review articles waiting for publication.';
    }

    protected function getTone(): string
    {
        return 'danger';
    }

    protected function getIcon(): string
    {
        return 'heroicon-m-document-check';
    }

    protected function getQuickLabel(): string
    {
        return 'Redaktur';
    }

    protected function getItems(): array
    {
        return [
            [
                'label' => 'Final Review Queue',
                'count' => Article::query()->whereIn('workflow_status', [
                    WorkflowStatus::ApprovedByEditor->value,
                    WorkflowStatus::FinalReview->value,
                ])->count(),
                'url' => $this->queueUrl('redaktur_queue'),
                'tone' => 'danger',
                'hint' => 'Ready for final approval or publish',
            ],
        ];
    }
}