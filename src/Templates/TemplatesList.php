<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Webhooks\PaginationMeta;

/**
 * A paginated list of templates.
 *
 * @phpstan-import-type PaginationMetaShape from \SentDm\Webhooks\PaginationMeta
 * @phpstan-import-type TemplateListItemShape from \SentDm\Templates\TemplateListItem
 *
 * @phpstan-type TemplatesListShape = array{
 *   pagination?: null|PaginationMeta|PaginationMetaShape,
 *   templates?: list<TemplateListItem|TemplateListItemShape>|null,
 * }
 */
final class TemplatesList implements BaseModel
{
    /** @use SdkModel<TemplatesListShape> */
    use SdkModel;

    /**
     * Pagination metadata for list responses.
     */
    #[Optional]
    public ?PaginationMeta $pagination;

    /**
     * The templates on this page.
     *
     * @var list<TemplateListItem>|null $templates
     */
    #[Optional(list: TemplateListItem::class)]
    public ?array $templates;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param PaginationMeta|PaginationMetaShape|null $pagination
     * @param list<TemplateListItem|TemplateListItemShape>|null $templates
     */
    public static function with(
        PaginationMeta|array|null $pagination = null,
        ?array $templates = null
    ): self {
        $self = new self;

        null !== $pagination && $self['pagination'] = $pagination;
        null !== $templates && $self['templates'] = $templates;

        return $self;
    }

    /**
     * Pagination metadata for list responses.
     *
     * @param PaginationMeta|PaginationMetaShape $pagination
     */
    public function withPagination(PaginationMeta|array $pagination): self
    {
        $self = clone $this;
        $self['pagination'] = $pagination;

        return $self;
    }

    /**
     * The templates on this page.
     *
     * @param list<TemplateListItem|TemplateListItemShape> $templates
     */
    public function withTemplates(array $templates): self
    {
        $self = clone $this;
        $self['templates'] = $templates;

        return $self;
    }
}
