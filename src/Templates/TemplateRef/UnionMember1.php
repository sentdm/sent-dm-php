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
     * Template variable parameters for personalization, keyed by variable name.
     *
     * Every variable the template declares is required; GET /v3/templates/{id} lists them.
     * Supplying a key the template does not declare is ignored.
     *
     * Media headers. A template whose header is an image (designed in WhatsApp Manager and
     * imported into Sent) declares a reserved header_image key. Its value is a publicly
     * reachable https URL that Meta fetches at send time — Sent does not host the asset, and the
     * sample approved with the template is not reused. The key is derived from the header's media type,
     * so header_video and header_document follow the same shape when those formats ship.
     *
     * "parameters": {
     *   "header_image": "https://cdn.example.com/banner.jpg",
     *   "name": "John Doe"
     * }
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
     * Template variable parameters for personalization, keyed by variable name.
     *
     * Every variable the template declares is required; GET /v3/templates/{id} lists them.
     * Supplying a key the template does not declare is ignored.
     *
     * Media headers. A template whose header is an image (designed in WhatsApp Manager and
     * imported into Sent) declares a reserved header_image key. Its value is a publicly
     * reachable https URL that Meta fetches at send time — Sent does not host the asset, and the
     * sample approved with the template is not reused. The key is derived from the header's media type,
     * so header_video and header_document follow the same shape when those formats ship.
     *
     * "parameters": {
     *   "header_image": "https://cdn.example.com/banner.jpg",
     *   "name": "John Doe"
     * }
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
