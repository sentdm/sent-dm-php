<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateRef;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type UnionMember0Shape = array{
 *   id: string,
 *   name?: string|null,
 *   parameters?: array<string,string>|null,
 *   slug?: string|null,
 * }
 */
final class UnionMember0 implements BaseModel
{
    /** @use SdkModel<UnionMember0Shape> */
    use SdkModel;

    #[Required]
    public string $id;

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
     * Trimmed and lowercased. If nonblank, use up to 100 letters, digits and underscores, starting with a letter or digit. A UUID must be supplied as id.
     */
    #[Optional(nullable: true)]
    public ?string $slug;

    /**
     * `new UnionMember0()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UnionMember0::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UnionMember0)->withID(...)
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
        string $id,
        ?string $name = null,
        ?array $parameters = null,
        ?string $slug = null,
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $name && $self['name'] = $name;
        null !== $parameters && $self['parameters'] = $parameters;
        null !== $slug && $self['slug'] = $slug;

        return $self;
    }

    public function withID(string $id): self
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

    /**
     * Trimmed and lowercased. If nonblank, use up to 100 letters, digits and underscores, starting with a letter or digit. A UUID must be supplied as id.
     */
    public function withSlug(?string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
