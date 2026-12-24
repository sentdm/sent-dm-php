<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Aliases: Calendar event. Group: Buttons and suggested replies. Usage: Map it to the event an RCS create-calendar-event action adds. Save the event to the recipient's calendar; required for calendar.
 *
 * @phpstan-type EventShape = array{
 *   end: \DateTimeInterface,
 *   start: \DateTimeInterface,
 *   title: string,
 *   body?: string|null,
 * }
 */
final class Event implements BaseModel
{
    /** @use SdkModel<EventShape> */
    use SdkModel;

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the event's end time. Place the event in the calendar; never remove it.
     */
    #[Required]
    public \DateTimeInterface $end;

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the event's start time. Place the event in the calendar; never remove it.
     */
    #[Required]
    public \DateTimeInterface $start;

    /**
     * Aliases: Event title. Group: Buttons and suggested replies. Usage: Map it to the event title (RCS up to 100 characters). Name the event; never remove it.
     */
    #[Required]
    public string $title;

    /**
     * Aliases: Event description. Group: Buttons and suggested replies. Usage: Map it to the event description (RCS up to 500 characters). Describe the event; a good candidate to remove when space is short.
     */
    #[Optional]
    public ?string $body;

    /**
     * `new Event()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Event::with(end: ..., start: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Event)->withEnd(...)->withStart(...)->withTitle(...)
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
     */
    public static function with(
        \DateTimeInterface $end,
        \DateTimeInterface $start,
        string $title,
        ?string $body = null,
    ): self {
        $self = new self;

        $self['end'] = $end;
        $self['start'] = $start;
        $self['title'] = $title;

        null !== $body && $self['body'] = $body;

        return $self;
    }

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the event's end time. Place the event in the calendar; never remove it.
     */
    public function withEnd(\DateTimeInterface $end): self
    {
        $self = clone $this;
        $self['end'] = $end;

        return $self;
    }

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the event's start time. Place the event in the calendar; never remove it.
     */
    public function withStart(\DateTimeInterface $start): self
    {
        $self = clone $this;
        $self['start'] = $start;

        return $self;
    }

    /**
     * Aliases: Event title. Group: Buttons and suggested replies. Usage: Map it to the event title (RCS up to 100 characters). Name the event; never remove it.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Aliases: Event description. Group: Buttons and suggested replies. Usage: Map it to the event description (RCS up to 500 characters). Describe the event; a good candidate to remove when space is short.
     */
    public function withBody(string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }
}
