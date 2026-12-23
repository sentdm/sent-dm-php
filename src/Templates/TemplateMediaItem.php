<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * One attachment on an MMS template body.
 *
 * @phpstan-type TemplateMediaItemShape = array{
 *   mediaType?: string|null, url?: string|null
 * }
 */
final class TemplateMediaItem implements BaseModel
{
    /** @use SdkModel<TemplateMediaItemShape> */
    use SdkModel;

    /**
     * Optional, case-insensitive: image, video, document or contact.
     */
    #[Optional(nullable: true)]
    public ?string $mediaType;

    /**
     * When supplied, use a public HTTPS URL with a DNS hostname. IP literals are refused.
     */
    #[Optional]
    public ?string $url;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?string $mediaType = null,
        ?string $url = null
    ): self {
        $self = new self;

        null !== $mediaType && $self['mediaType'] = $mediaType;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * Optional, case-insensitive: image, video, document or contact.
     */
    public function withMediaType(?string $mediaType): self
    {
        $self = clone $this;
        $self['mediaType'] = $mediaType;

        return $self;
    }

    /**
     * When supplied, use a public HTTPS URL with a DNS hostname. IP literals are refused.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
