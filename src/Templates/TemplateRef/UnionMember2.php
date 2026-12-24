<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateRef;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type UnionMember2Shape = array{
 *   name: string,
 *   id?: string|null,
 *   parameters?: array<string,string>|null,
 *   slug?: string|null,
 * }
 */
final class UnionMember2 implements BaseModel
{
    /** @use SdkModel<UnionMember2Shape> */
    use SdkModel;

    #[Required]
    public string $name;

    /**
     * Template ID (mutually exclusive with slug and name).
     */
    #[Optional(nullable: true)]
    public ?string $id;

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
     * `new UnionMember2()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * UnionMember2::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new UnionMember2)->withName(...)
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
        string $name,
        ?string $id = null,
        ?array $parameters = null,
        ?string $slug = null,
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $id && $self['id'] = $id;
        null !== $parameters && $self['parameters'] = $parameters;
        null !== $slug && $self['slug'] = $slug;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
