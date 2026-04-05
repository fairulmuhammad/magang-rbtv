<?php

namespace App\Support;

final class Permissions
{
    public const ARTICLE_VIEW_ANY = 'article.view_any';

    public const ARTICLE_VIEW_OWN = 'article.view_own';

    public const ARTICLE_CREATE = 'article.create';

    public const ARTICLE_UPDATE_ANY = 'article.update_any';

    public const ARTICLE_UPDATE_OWN = 'article.update_own';

    public const ARTICLE_SUBMIT = 'article.submit';

    public const ARTICLE_REVIEW = 'article.review';

    public const ARTICLE_APPROVE = 'article.approve';

    public const ARTICLE_PUBLISH = 'article.publish';

    public const ARTICLE_ARCHIVE = 'article.archive';

    public const CATEGORY_MANAGE = 'category.manage';

    public const TAG_MANAGE = 'tag.manage';

    public const AD_MANAGE = 'ad.manage';

    public const USER_MANAGE = 'user.manage';

    public const ROLE_MANAGE = 'role.manage';

    public const AUDIT_VIEW = 'audit.view';

    public const WORKFLOW_MANAGE = 'workflow.manage';

    /**
     * @return array<int, string>
     */
    public static function all(): array
    {
        return [
            self::ARTICLE_VIEW_ANY,
            self::ARTICLE_VIEW_OWN,
            self::ARTICLE_CREATE,
            self::ARTICLE_UPDATE_ANY,
            self::ARTICLE_UPDATE_OWN,
            self::ARTICLE_SUBMIT,
            self::ARTICLE_REVIEW,
            self::ARTICLE_APPROVE,
            self::ARTICLE_PUBLISH,
            self::ARTICLE_ARCHIVE,
            self::CATEGORY_MANAGE,
            self::TAG_MANAGE,
            self::AD_MANAGE,
            self::USER_MANAGE,
            self::ROLE_MANAGE,
            self::AUDIT_VIEW,
            self::WORKFLOW_MANAGE,
        ];
    }
}
