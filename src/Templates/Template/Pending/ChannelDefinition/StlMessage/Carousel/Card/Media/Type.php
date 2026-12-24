<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media;

/**
 * Aliases: Picture, Photos (image); File (document); GIF (animation); Voice note (voice). Group: Media attachments. Usage: Read it to pick the channel's media kind. Show the file the right way; where a channel lacks the kind, fall back (voice and videoNote to audio and video, livePhoto to image, animation to video) or drop the item.
 */
enum Type: string
{
    case IMAGE = 'image';

    case VIDEO = 'video';

    case AUDIO = 'audio';

    case DOCUMENT = 'document';

    case ANIMATION = 'animation';

    case STICKER = 'sticker';

    case VOICE = 'voice';

    case VIDEO_NOTE = 'videoNote';

    case LIVE_PHOTO = 'livePhoto';
}
