<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Width;

/**
 * Aliases: Carousel, Media card carousel, Rich media, Slideshow. Group: Carousel. Usage: Map it to the WhatsApp media card carousel, the RCS carousel, the Viber carousel or a Telegram media group or slideshow. Show several cards to swipe through; where a channel has no carousel, a good candidate to cut to its first card or to turn into a list.
 *
 * @phpstan-import-type CardShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card
 *
 * @phpstan-type CarouselShape = array{
 *   cards: list<\SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card|CardShape>,
 *   width?: null|Width|value-of<Width>,
 * }
 */
final class Carousel implements BaseModel
{
    /** @use SdkModel<CarouselShape> */
    use SdkModel;

    /**
     * Aliases: Cards. Group: Carousel. Usage: Map each item to one carousel card, in order. Show one swipeable card per item; past a channel's count (Viber 2–5), drop the last cards.
     *
     * @var list<Card> $cards
     */
    #[Required(
        list: Card::class,
    )]
    public array $cards;

    /**
     * Aliases: Card width. Group: Carousel. Usage: Map it to the RCS carousel card width (small 180 DP, medium 296 DP). Size the cards; drop it on every other channel.
     *
     * @var value-of<Width>|null $width
     */
    #[Optional(enum: Width::class)]
    public ?string $width;

    /**
     * `new Carousel()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Carousel::with(cards: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Carousel)->withCards(...)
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
     * @param list<Card|CardShape> $cards
     * @param Width|value-of<Width>|null $width
     */
    public static function with(array $cards, Width|string|null $width = null): self
    {
        $self = new self;

        $self['cards'] = $cards;

        null !== $width && $self['width'] = $width;

        return $self;
    }

    /**
     * Aliases: Cards. Group: Carousel. Usage: Map each item to one carousel card, in order. Show one swipeable card per item; past a channel's count (Viber 2–5), drop the last cards.
     *
     * @param list<Card|CardShape> $cards
     */
    public function withCards(array $cards): self
    {
        $self = clone $this;
        $self['cards'] = $cards;

        return $self;
    }

    /**
     * Aliases: Card width. Group: Carousel. Usage: Map it to the RCS carousel card width (small 180 DP, medium 296 DP). Size the cards; drop it on every other channel.
     *
     * @param Width|value-of<Width> $width
     */
    public function withWidth(Width|string $width): self
    {
        $self = clone $this;
        $self['width'] = $width;

        return $self;
    }
}
