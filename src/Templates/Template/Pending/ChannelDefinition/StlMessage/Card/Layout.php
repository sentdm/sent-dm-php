<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout\MediaHeight;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout\Orientation;

/**
 * Aliases: Card layout. Group: Rich card. Usage: Map it to the RCS standalone card's orientation and media height. Arrange the card; drop it on every other channel.
 *
 * @phpstan-type LayoutShape = array{
 *   mediaHeight?: null|MediaHeight|value-of<MediaHeight>,
 *   orientation?: null|Orientation|value-of<Orientation>,
 * }
 */
final class Layout implements BaseModel
{
    /** @use SdkModel<LayoutShape> */
    use SdkModel;

    /**
     * Aliases: Media height. Group: Rich card. Usage: Map it to the RCS media height (short 112, medium 168, tall 264 DP). Size the card's media; drop it elsewhere.
     *
     * @var value-of<MediaHeight>|null $mediaHeight
     */
    #[Optional(enum: MediaHeight::class)]
    public ?string $mediaHeight;

    /**
     * Aliases: Card orientation. Group: Rich card. Usage: Map it to the RCS card orientation. Put the media above or beside the text; drop it elsewhere.
     *
     * @var value-of<Orientation>|null $orientation
     */
    #[Optional(enum: Orientation::class)]
    public ?string $orientation;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param MediaHeight|value-of<MediaHeight>|null $mediaHeight
     * @param Orientation|value-of<Orientation>|null $orientation
     */
    public static function with(
        MediaHeight|string|null $mediaHeight = null,
        Orientation|string|null $orientation = null,
    ): self {
        $self = new self;

        null !== $mediaHeight && $self['mediaHeight'] = $mediaHeight;
        null !== $orientation && $self['orientation'] = $orientation;

        return $self;
    }

    /**
     * Aliases: Media height. Group: Rich card. Usage: Map it to the RCS media height (short 112, medium 168, tall 264 DP). Size the card's media; drop it elsewhere.
     *
     * @param MediaHeight|value-of<MediaHeight> $mediaHeight
     */
    public function withMediaHeight(MediaHeight|string $mediaHeight): self
    {
        $self = clone $this;
        $self['mediaHeight'] = $mediaHeight;

        return $self;
    }

    /**
     * Aliases: Card orientation. Group: Rich card. Usage: Map it to the RCS card orientation. Put the media above or beside the text; drop it elsewhere.
     *
     * @param Orientation|value-of<Orientation> $orientation
     */
    public function withOrientation(Orientation|string $orientation): self
    {
        $self = clone $this;
        $self['orientation'] = $orientation;

        return $self;
    }
}
