<?php

namespace App\Enums;

enum WorkflowStatus: string
{
    // Writer stage
    case Draft = 'draft';
    case Submitted = 'submitted';

    // Supervisor stage
    case UnderReview = 'under_review';
    case RevisionRequested = 'revision_requested';
    case Revised = 'revised';
    case ApprovedByEditor = 'approved_by_editor';

    // Redaktur stage
    case FinalReview = 'final_review';
    case Published = 'published';
    case Archived = 'archived';

    /**
     * Get human-readable label for display in UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Submitted => 'Submitted to Supervisor',
            self::UnderReview => 'Under Review',
            self::RevisionRequested => 'Revision Requested',
            self::Revised => 'Revised',
            self::ApprovedByEditor => 'Approved by Supervisor',
            self::FinalReview => 'Final Review by Redaktur',
            self::Published => 'Published',
            self::Archived => 'Archived',
        };
    }

    /**
     * Get badge color for UI display (Filament compatible).
     */
    public function color(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Submitted => 'info',
            self::UnderReview => 'warning',
            self::RevisionRequested => 'danger',
            self::Revised => 'info',
            self::ApprovedByEditor => 'success',
            self::FinalReview => 'warning',
            self::Published => 'success',
            self::Archived => 'gray',
        };
    }

    /**
     * Get icon for UI display (Heroicon name).
     */
    public function icon(): string
    {
        return match ($this) {
            self::Draft => 'heroicon-o-document-text',
            self::Submitted => 'heroicon-o-paper-airplane',
            self::UnderReview => 'heroicon-o-eye',
            self::RevisionRequested => 'heroicon-o-exclamation-circle',
            self::Revised => 'heroicon-o-document-duplicate',
            self::ApprovedByEditor => 'heroicon-o-check-circle',
            self::FinalReview => 'heroicon-o-document-check',
            self::Published => 'heroicon-o-rocket-launch',
            self::Archived => 'heroicon-o-archive-box',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $status) => $status->value, self::cases());
    }

    /**
     * Get key/value options for selects and filters.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_reduce(self::cases(), static function (array $options, self $status): array {
            $options[$status->value] = $status->label();

            return $options;
        }, []);
    }
}
