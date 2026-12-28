<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Messages\MessageButton\Event;
use SentDm\Messages\MessageButton\Location;

/**
 * @phpstan-import-type EventShape from \SentDm\Messages\MessageButton\Event
 * @phpstan-import-type LocationShape from \SentDm\Messages\MessageButton\Location
 *
 * @phpstan-type MessageButtonShape = array{
 *   event?: null|Event|EventShape,
 *   location?: null|Location|LocationShape,
 *   postbackData?: string|null,
 *   text?: string|null,
 *   type?: string|null,
 *   value?: string|null,
 *   webview?: string|null,
 * }
 */
final class MessageButton implements BaseModel
{
    /** @use SdkModel<MessageButtonShape> */
    use SdkModel;

    /**
     * The event a calendar button adds: title, start and end as ISO 8601 date-times, and a description.
     */
    #[Optional(nullable: true)]
    public ?Event $event;

    /**
     * The place a view_location button shows: its coordinates, and the label on the pin.
     */
    #[Optional(nullable: true)]
    public ?Location $location;

    #[Optional(nullable: true)]
    public ?string $postbackData;

    #[Optional(nullable: true)]
    public ?string $text;

    #[Optional]
    public ?string $type;

    #[Optional]
    public ?string $value;

    /**
     * A url button whose page RCS opens inside the chat: FULL, HALF or TALL, as Google names the sizes. Null
     * opens it in the browser.
     */
    #[Optional(nullable: true)]
    public ?string $webview;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Event|EventShape|null $event
     * @param Location|LocationShape|null $location
     */
    public static function with(
        Event|array|null $event = null,
        Location|array|null $location = null,
        ?string $postbackData = null,
        ?string $text = null,
        ?string $type = null,
        ?string $value = null,
        ?string $webview = null,
    ): self {
        $self = new self;

        null !== $event && $self['event'] = $event;
        null !== $location && $self['location'] = $location;
        null !== $postbackData && $self['postbackData'] = $postbackData;
        null !== $text && $self['text'] = $text;
        null !== $type && $self['type'] = $type;
        null !== $value && $self['value'] = $value;
        null !== $webview && $self['webview'] = $webview;

        return $self;
    }

    /**
     * The event a calendar button adds: title, start and end as ISO 8601 date-times, and a description.
     *
     * @param Event|EventShape|null $event
     */
    public function withEvent(Event|array|null $event): self
    {
        $self = clone $this;
        $self['event'] = $event;

        return $self;
    }

    /**
     * The place a view_location button shows: its coordinates, and the label on the pin.
     *
     * @param Location|LocationShape|null $location
     */
    public function withLocation(Location|array|null $location): self
    {
        $self = clone $this;
        $self['location'] = $location;

        return $self;
    }

    public function withPostbackData(?string $postbackData): self
    {
        $self = clone $this;
        $self['postbackData'] = $postbackData;

        return $self;
    }

    public function withText(?string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withValue(string $value): self
    {
        $self = clone $this;
        $self['value'] = $value;

        return $self;
    }

    /**
     * A url button whose page RCS opens inside the chat: FULL, HALF or TALL, as Google names the sizes. Null
     * opens it in the browser.
     */
    public function withWebview(?string $webview): self
    {
        $self = clone $this;
        $self['webview'] = $webview;

        return $self;
    }
}
