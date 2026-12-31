<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * SDK-style template reference: resolve by id, by slug or by name (exactly one), with optional parameters.
 *
 * @phpstan-type TemplateRefShape = array{
 *   id?: string|null,
 *   name?: string|null,
 *   parameters?: array<string,string>|null,
 *   slug?: string|null,
 * }
 */
final class TemplateRef implements BaseModel
{
    /** @use SdkModel<TemplateRefShape> */
    use SdkModel;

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
     * Values by variable name. Omit or leave blank to use a configured default. Missing media slots are required only when all resolved channels are WhatsApp. At most 100 values of up to 4,096 characters each, and 32,768 characters over all names and values. A value is inserted as it is: a placeholder written inside one is sent as text.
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
        ?string $id = null,
        ?string $name = null,
        ?array $parameters = null,
        ?string $slug = null,
    ): self {
        $self = new self;

        null !== $id && $self['id'] = $id;
        null !== $name && $self['name'] = $name;
        null !== $parameters && $self['parameters'] = $parameters;
        null !== $slug && $self['slug'] = $slug;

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
     * Values by variable name. Omit or leave blank to use a configured default. Missing media slots are required only when all resolved channels are WhatsApp. At most 100 values of up to 4,096 characters each, and 32,768 characters over all names and values. A value is inserted as it is: a placeholder written inside one is sent as text.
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
