<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateRef;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type UnionMember1Shape = array{
 *   slug: string,
 *   id?: string|null,
 *   name?: string|null,
 *   parameters?: array<string,string>|null,
 * }
 */
final class UnionMember1 implements BaseModel
{
    /** @use SdkModel<UnionMember1Shape> */
    use SdkModel;

    #[Required]
    public string $slug;

    /**
     * Template ID (mutually exclusive with slug and name).
     */
    #[Optional(nullable: true)]
    public ?string $id;

    /**
     * Template name (mutually exclusive with id and slug).
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * Values by variable name. Omit or leave blank to use a configured default. Missing media slots are required only when all resolved channels are WhatsApp.
     *
     * @var array<string,string>|null $parameters
     */
    #[Optional(map: 'string', nullable: true)]
    public ?array $parameters;

    /**
     * `new UnionMember1()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UnionMember1::with(slug: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UnionMember1)->withSlug(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,string>|null $parameters
     */
    public static function with(
        string $slug,
        ?string $id = null,
        ?string $name = null,
        ?array $parameters = null,
    ): self {
        $self = new self;

        $self['slug'] = $slug;

        null !== $id && $self['id'] = $id;
        null !== $name && $self['name'] = $name;
        null !== $parameters && $self['parameters'] = $parameters;

        return $self;
    }

    public function withSlug(string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    /**
     * Template ID (mutually exclusive with slug and name).
     */
    public function withID(?string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Template name (mutually exclusive with id and slug).
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Values by variable name. Omit or leave blank to use a configured default. Missing media slots are required only when all resolved channels are WhatsApp.
     *
     * @param array<string,string>|null $parameters
     */
    public function withParameters(?array $parameters): self
    {
        $self = clone $this;
        $self['parameters'] = $parameters;

        return $self;
    }
}
