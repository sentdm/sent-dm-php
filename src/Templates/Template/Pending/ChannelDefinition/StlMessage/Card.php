<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Button;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Media;

/**
 * @phpstan-import-type ButtonShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Button
 * @phpstan-import-type LayoutShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout
 * @phpstan-import-type MediaShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Media
 *
 * @phpstan-type CardShape = array{
 *   body?: string|null,
 *   buttons?: list<\SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Button|ButtonShape>|null,
 *   layout?: null|Layout|LayoutShape,
 *   media?: null|Media|MediaShape,
 *   title?: string|null,
 * }
 */
final class Card implements BaseModel
{
    /** @use SdkModel<CardShape> */
    use SdkModel;

    /**
     * Aliases: Card body. Group: Rich card. Usage: Map it to the card text (RCS description 2,000; WhatsApp card body 160; Viber content 1,000, 200 recommended). Describe the card; shorten it to the channel's limit.
     */
    #[Optional]
    public ?string $body;

    /**
     * Aliases: Card buttons, Card suggestions. Group: Rich card. Usage: Map each item to a card button (RCS up to 4, WhatsApp carousel up to 2). Let the recipient act on this card; past the limit, drop the last items.
     *
     * @var list<Button>|null $buttons
     */
    #[Optional(
        list: Button::class,
    )]
    public ?array $buttons;

    /**
     * Aliases: Card layout. Group: Rich card. Usage: Map it to the RCS standalone card's orientation and media height. Arrange the card; drop it on every other channel.
     */
    #[Optional]
    public ?Layout $layout;

    #[Optional]
    public ?Media $media;

    /**
     * Aliases: Title, Card title. Group: Rich card. Usage: Map it to the card title (RCS 200 characters; Viber 38). Name the card; a good candidate to fold into the card text where a channel has no card title (WhatsApp).
     */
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
     *
     * @param list<Button|ButtonShape>|null $buttons
     * @param Layout|LayoutShape|null $layout
     * @param Media|MediaShape|null $media
     */
    public static function with(
        ?string $body = null,
        ?array $buttons = null,
        Layout|array|null $layout = null,
        Media|array|null $media = null,
        ?string $title = null,
    ): self {
        $self = new self;

        null !== $body && $self['body'] = $body;
        null !== $buttons && $self['buttons'] = $buttons;
        null !== $layout && $self['layout'] = $layout;
        null !== $media && $self['media'] = $media;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    /**
     * Aliases: Card body. Group: Rich card. Usage: Map it to the card text (RCS description 2,000; WhatsApp card body 160; Viber content 1,000, 200 recommended). Describe the card; shorten it to the channel's limit.
     */
    public function withBody(string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * Aliases: Card buttons, Card suggestions. Group: Rich card. Usage: Map each item to a card button (RCS up to 4, WhatsApp carousel up to 2). Let the recipient act on this card; past the limit, drop the last items.
     *
     * @param list<Button|ButtonShape> $buttons
     */
    public function withButtons(array $buttons): self
    {
        $self = clone $this;
        $self['buttons'] = $buttons;

        return $self;
    }

    /**
     * Aliases: Card layout. Group: Rich card. Usage: Map it to the RCS standalone card's orientation and media height. Arrange the card; drop it on every other channel.
     *
     * @param Layout|LayoutShape $layout
     */
    public function withLayout(Layout|array $layout): self
    {
        $self = clone $this;
        $self['layout'] = $layout;

        return $self;
    }

    /**
     * @param Media|MediaShape $media
     */
    public function withMedia(Media|array $media): self
    {
        $self = clone $this;
        $self['media'] = $media;

        return $self;
    }

    /**
     * Aliases: Title, Card title. Group: Rich card. Usage: Map it to the card title (RCS 200 characters; Viber 38). Name the card; a good candidate to fold into the card text where a channel has no card title (WhatsApp).
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
