<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

abstract class WorkflowQueueWidget extends Widget
{
    protected string $view = 'filament.widgets.workflow-queue-widget';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return true;
    }

    abstract protected function getHeading(): string;

    abstract protected function getDescription(): string;

    abstract protected function getItems(): array;

    protected function getTone(): string
    {
        return 'primary';
    }

    protected function getIcon(): string
    {
        return 'heroicon-m-view-columns';
    }

    protected function getQuickLabel(): string
    {
        return __('queue');
    }

    protected function getViewData(): array
    {
        return [
            'heading' => $this->getHeading(),
            'description' => $this->getDescription(),
            'items' => $this->getItems(),
            'tone' => $this->getTone(),
            'icon' => $this->getIcon(),
            'quickLabel' => $this->getQuickLabel(),
            'totalCount' => array_sum(array_map(static fn (array $item): int => (int) ($item['count'] ?? 0), $this->getItems())),
        ];
    }

    protected function queueUrl(string $preset): string
    {
        return ArticleResource::getUrl('index') . '?' . http_build_query([
            'tableFilters' => [
                'queue_preset' => [
                    'value' => $preset,
                ],
            ],
        ]);
    }

    protected function currentUserId(): int|null
    {
        return Auth::id();
    }
}