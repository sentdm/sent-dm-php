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
     * Template slug (mutually exclusive with id and name): the stable name every template on this account carries
     * (GET /v3/templates lists them). Compared case-insensitively.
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

    /**
     * Template slug (mutually exclusive with id and name): the stable name every template on this account carries
     * (GET /v3/templates lists them). Compared case-insensitively.
     */
    public function withSlug(?string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }
}
