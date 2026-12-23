<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Messages\MessageButton\Event;
use SentDm\Messages\MessageButton\Location;

/**
 * @phpstan-import-type EventVariants from \SentDm\Messages\MessageButton\Event
 * @phpstan-import-type LocationVariants from \SentDm\Messages\MessageButton\Location
 * @phpstan-import-type EventShape from \SentDm\Messages\MessageButton\Event
 * @phpstan-import-type LocationShape from \SentDm\Messages\MessageButton\Location
 *
 * @phpstan-type MessageButtonShape = array{
 *   event?: EventShape|null,
 *   location?: LocationShape|null,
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
     * A calendar button's event, which RCS adds to the phone's calendar; null on every other button.
     *
     * @var EventVariants|null $event
     */
    #[Optional(union: Event::class, nullable: true)]
    public mixed $event;

    /**
     * A view_location button's place, which RCS opens in the phone's maps app; null on every other button.
     *
     * @var LocationVariants|null $location
     */
    #[Optional(union: Location::class, nullable: true)]
    public mixed $location;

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
     * @param EventShape|null $event
     * @param LocationShape|null $location
     */
    public static function with(
        mixed $event = null,
        mixed $location = null,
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
     * A calendar button's event, which RCS adds to the phone's calendar; null on every other button.
     *
     * @param EventShape|null $event
     */
    public function withEvent(mixed $event): self
    {
        $self = clone $this;
        $self['event'] = $event;

        return $self;
    }

    /**
     * A view_location button's place, which RCS opens in the phone's maps app; null on every other button.
     *
     * @param LocationShape|null $location
     */
    public function withLocation(mixed $location): self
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
