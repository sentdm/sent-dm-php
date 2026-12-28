<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageButton;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The event a calendar button adds: title, start and end as ISO 8601 date-times, and a description.
 *
 * @phpstan-type EventShape = array{
 *   description?: string|null,
 *   end?: string|null,
 *   start?: string|null,
 *   title?: string|null,
 * }
 */
final class Event implements BaseModel
{
    /** @use SdkModel<EventShape> */
    use SdkModel;

    #[Optional(nullable: true)]
    public ?string $description;

    #[Optional]
    public ?string $end;

    #[Optional]
    public ?string $start;

    #[Optional]
    public ?string $title;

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
        ?string $description = null,
        ?string $end = null,
        ?string $start = null,
        ?string $title = null,
    ): self {
        $self = new self;

        null !== $description && $self['description'] = $description;
        null !== $end && $self['end'] = $end;
        null !== $start && $self['start'] = $start;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    public function withEnd(string $end): self
    {
        $self = clone $this;
        $self['end'] = $end;

        return $self;
    }

    public function withStart(string $start): self
    {
        $self = clone $this;
        $self['start'] = $start;

        return $self;
    }

    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
