<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Event;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Open;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Size;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Type;

/**
 * @phpstan-import-type EventShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Event
 * @phpstan-import-type LocationShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location
 *
 * @phpstan-type ButtonShape = array{
 *   label: string,
 *   type: Type|value-of<Type>,
 *   code?: string|null,
 *   event?: null|Event|EventShape,
 *   flowID?: string|null,
 *   location?: null|Location|LocationShape,
 *   open?: null|Open|value-of<Open>,
 *   payload?: string|null,
 *   phone?: string|null,
 *   size?: null|Size|value-of<Size>,
 *   url?: mixed,
 * }
 */
final class Button implements BaseModel
{
    /** @use SdkModel<ButtonShape> */
    use SdkModel;

    /**
     * Aliases: Button label. Group: Buttons and suggested replies. Usage: Map it to the button's text. Name the action; never remove it, and shorten it to the channel's limit (25 on WhatsApp and RCS, 30 on Viber).
     */
    #[Required]
    public string $label;

    /**
     * Aliases: Quick reply, Suggested reply, Callback (reply); URL button, Open URL, Mini App, Web app (url); Phone number, Dial (call); Copy code, Copy-text, Coupon code (copyCode); Share location, Request location (shareLocation); View location (viewLocation); Create calendar event (calendar); WhatsApp Flow (flow). Group: Buttons and suggested replies. Usage: Read it to pick the channel's button kind. Do the right thing on tap; drop the button where a channel lacks the kind.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Aliases: Code. Group: Buttons and suggested replies. Usage: Map it to the code a copyCode button copies (WhatsApp up to 20 characters). Put the code on the clipboard; required for copyCode.
     */
    #[Optional]
    public ?string $code;

    /**
     * Aliases: Calendar event. Group: Buttons and suggested replies. Usage: Map it to the event an RCS create-calendar-event action adds. Save the event to the recipient's calendar; required for calendar.
     */
    #[Optional]
    public ?Event $event;

    /**
     * Aliases: Flow ID. Group: Buttons and suggested replies. Usage: Map it to the flow_id of a WhatsApp FLOW button: the id WhatsApp Manager shows for a Flow published on the WhatsApp account that sends the template. Open the Flow; required for flow. Only WhatsApp shows a flow button; drop it on every other channel.
     */
    #[Optional('flowId')]
    public ?string $flowID;

    #[Optional]
    public ?Location $location;

    /**
     * Aliases: Webview (webview). Group: Buttons and suggested replies. Usage: Map it to the RCS browser or webview choice, or a Telegram Mini App for webview. Open the page in a browser or inside the chat; where a channel opens a browser only, a good candidate to remove.
     *
     * @var value-of<Open>|null $open
     */
    #[Optional(enum: Open::class)]
    public ?string $open;

    /**
     * Aliases: Postback data, Callback data. Group: Buttons and suggested replies. Usage: Send it back when a reply button is tapped (RCS up to 2,048 characters; Telegram 1–64 bytes). Tell the replies apart; where a channel sends back the label only, a good candidate to remove.
     */
    #[Optional]
    public ?string $payload;

    /**
     * Aliases: Number. Group: Buttons and suggested replies. Usage: Map it to the number a call button dials (WhatsApp 20 characters). Start a phone call; required for call.
     */
    #[Optional]
    public ?string $phone;

    /**
     * Aliases: Webview mode. Group: Buttons and suggested replies. Usage: Map it to the RCS webview mode. Size the in-chat page; drop it on every other channel.
     *
     * @var value-of<Size>|null $size
     */
    #[Optional(enum: Size::class)]
    public ?string $size;

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the address a url button opens (WhatsApp up to 2,000 characters with 1 variable at the end; Viber 1,000). Open the page; required for url.
     */
    #[Optional]
    public mixed $url;

    /**
     * `new Button()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Button::with(label: ..., type: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Button)->withLabel(...)->withType(...)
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
     * @param Type|value-of<Type> $type
     * @param Event|EventShape|null $event
     * @param Location|LocationShape|null $location
     * @param Open|value-of<Open>|null $open
     * @param Size|value-of<Size>|null $size
     */
    public static function with(
        string $label,
        Type|string $type,
        ?string $code = null,
        Event|array|null $event = null,
        ?string $flowID = null,
        Location|array|null $location = null,
        Open|string|null $open = null,
        ?string $payload = null,
        ?string $phone = null,
        Size|string|null $size = null,
        mixed $url = null,
    ): self {
        $self = new self;

        $self['label'] = $label;
        $self['type'] = $type;

        null !== $code && $self['code'] = $code;
        null !== $event && $self['event'] = $event;
        null !== $flowID && $self['flowID'] = $flowID;
        null !== $location && $self['location'] = $location;
        null !== $open && $self['open'] = $open;
        null !== $payload && $self['payload'] = $payload;
        null !== $phone && $self['phone'] = $phone;
        null !== $size && $self['size'] = $size;
        null !== $url && $self['url'] = $url;

        return $self;
    }

    /**
     * Aliases: Button label. Group: Buttons and suggested replies. Usage: Map it to the button's text. Name the action; never remove it, and shorten it to the channel's limit (25 on WhatsApp and RCS, 30 on Viber).
     */
    public function withLabel(string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * Aliases: Quick reply, Suggested reply, Callback (reply); URL button, Open URL, Mini App, Web app (url); Phone number, Dial (call); Copy code, Copy-text, Coupon code (copyCode); Share location, Request location (shareLocation); View location (viewLocation); Create calendar event (calendar); WhatsApp Flow (flow). Group: Buttons and suggested replies. Usage: Read it to pick the channel's button kind. Do the right thing on tap; drop the button where a channel lacks the kind.
     *
     * @param Type|value-of<Type> $type
     */
    public function withType(Type|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Aliases: Code. Group: Buttons and suggested replies. Usage: Map it to the code a copyCode button copies (WhatsApp up to 20 characters). Put the code on the clipboard; required for copyCode.
     */
    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * Aliases: Calendar event. Group: Buttons and suggested replies. Usage: Map it to the event an RCS create-calendar-event action adds. Save the event to the recipient's calendar; required for calendar.
     *
     * @param Event|EventShape $event
     */
    public function withEvent(Event|array $event): self
    {
        $self = clone $this;
        $self['event'] = $event;

        return $self;
    }

    /**
     * Aliases: Flow ID. Group: Buttons and suggested replies. Usage: Map it to the flow_id of a WhatsApp FLOW button: the id WhatsApp Manager shows for a Flow published on the WhatsApp account that sends the template. Open the Flow; required for flow. Only WhatsApp shows a flow button; drop it on every other channel.
     */
    public function withFlowID(string $flowID): self
    {
        $self = clone $this;
        $self['flowID'] = $flowID;

        return $self;
    }

    /**
     * @param Location|LocationShape $location
     */
    public function withLocation(Location|array $location): self
    {
        $self = clone $this;
        $self['location'] = $location;

        return $self;
    }

    /**
     * Aliases: Webview (webview). Group: Buttons and suggested replies. Usage: Map it to the RCS browser or webview choice, or a Telegram Mini App for webview. Open the page in a browser or inside the chat; where a channel opens a browser only, a good candidate to remove.
     *
     * @param Open|value-of<Open> $open
     */
    public function withOpen(Open|string $open): self
    {
        $self = clone $this;
        $self['open'] = $open;

        return $self;
    }

    /**
     * Aliases: Postback data, Callback data. Group: Buttons and suggested replies. Usage: Send it back when a reply button is tapped (RCS up to 2,048 characters; Telegram 1–64 bytes). Tell the replies apart; where a channel sends back the label only, a good candidate to remove.
     */
    public function withPayload(string $payload): self
    {
        $self = clone $this;
        $self['payload'] = $payload;

        return $self;
    }

    /**
     * Aliases: Number. Group: Buttons and suggested replies. Usage: Map it to the number a call button dials (WhatsApp 20 characters). Start a phone call; required for call.
     */
    public function withPhone(string $phone): self
    {
        $self = clone $this;
        $self['phone'] = $phone;

        return $self;
    }

    /**
     * Aliases: Webview mode. Group: Buttons and suggested replies. Usage: Map it to the RCS webview mode. Size the in-chat page; drop it on every other channel.
     *
     * @param Size|value-of<Size> $size
     */
    public function withSize(Size|string $size): self
    {
        $self = clone $this;
        $self['size'] = $size;

        return $self;
    }

    /**
     * Aliases: none. Group: Buttons and suggested replies. Usage: Map it to the address a url button opens (WhatsApp up to 2,000 characters with 1 variable at the end; Viber 1,000). Open the page; required for url.
     */
    public function withURL(mixed $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
