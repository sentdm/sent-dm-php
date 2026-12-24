<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

/**
 * Aliases: Formatting; Markdown (markdown). Group: Text formatting. Usage: Read it to turn STL marks in the text into the channel's markup. Where a channel has no formatting, strip the marks and keep the words; a good candidate to simplify to plain.
 */
enum Format: string
{
    case PLAIN = 'plain';

    case MARKDOWN = 'markdown';
}
