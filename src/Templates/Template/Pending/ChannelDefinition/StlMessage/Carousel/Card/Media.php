<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media\Type;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media\URL;

/**
 * @phpstan-import-type URLVariants from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media\URL
 * @phpstan-import-type URLShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media\URL
 *
 * @phpstan-type MediaShape = array{
 *   type: Type|value-of<Type>, url: URLShape, thumbnail?: string|null
 * }
 */
final class Media implements BaseModel
{
    /** @use SdkModel<MediaShape> */
    use SdkModel;

    /**
     * Aliases: Picture, Photos (image); File (document); GIF (animation); Voice note (voice). Group: Media attachments. Usage: Read it to pick the channel's media kind. Show the file the right way; where a channel lacks the kind, fall back (voice and videoNote to audio and video, livePhoto to image, animation to video) or drop the item.
     *
     * @var value-of<Type> $type
     */
    #[Required(enum: Type::class)]
    public string $type;

    /**
     * Aliases: Media URL. Group: Media attachments. Usage: Read it to fetch or upload the file for the channel. Point to the file; never remove it. May be a variable alone ({{name}}) or contain variables, filled per send, so an approved template can send a different file each time.
     *
     * @var URLVariants $url
     */
    #[Required(union: URL::class)]
    public mixed $url;

    /**
     * Aliases: Thumbnail. Group: Media attachments. Usage: Map it to the RCS thumbnail or the Viber video thumbnail. Show a preview while the file loads; drop it where a channel makes its own.
     */
    #[Optional]
    public ?string $thumbnail;

    /**
     * `new Media()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Media::with(type: ..., url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Media)->withType(...)->withURL(...)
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
     * @param URLShape $url
     */
    public static function with(
        Type|string $type,
        mixed $url,
        ?string $thumbnail = null
    ): self {
        $self = new self;

        $self['type'] = $type;
        $self['url'] = $url;

        null !== $thumbnail && $self['thumbnail'] = $thumbnail;

        return $self;
    }

    /**
     * Aliases: Picture, Photos (image); File (document); GIF (animation); Voice note (voice). Group: Media attachments. Usage: Read it to pick the channel's media kind. Show the file the right way; where a channel lacks the kind, fall back (voice and videoNote to audio and video, livePhoto to image, animation to video) or drop the item.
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
     * Aliases: Media URL. Group: Media attachments. Usage: Read it to fetch or upload the file for the channel. Point to the file; never remove it. May be a variable alone ({{name}}) or contain variables, filled per send, so an approved template can send a different file each time.
     *
     * @param URLShape $url
     */
    public function withURL(mixed $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Aliases: Thumbnail. Group: Media attachments. Usage: Map it to the RCS thumbnail or the Viber video thumbnail. Show a preview while the file loads; drop it where a channel makes its own.
     */
    public function withThumbnail(string $thumbnail): self
    {
        $self = clone $this;
        $self['thumbnail'] = $thumbnail;

        return $self;
    }
}
