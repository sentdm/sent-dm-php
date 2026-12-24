<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Aliases: Link preview, Rich link, URL message. Group: Other message types. Usage: Map it to an RCS link preview, an Apple rich link or a Viber URL message. Show a web page as a tappable preview; elsewhere a good candidate to simplify into the URL in the body.
 *
 * @phpstan-type LinkShape = array{url: string}
 */
final class Link implements BaseModel
{
    /** @use SdkModel<LinkShape> */
    use SdkModel;

    /**
     * Aliases: none. Group: Other message types. Usage: Map it to the previewed page's address. Open the page; never remove it.
     */
    #[Required]
    public string $url;

    /**
     * `new Link()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Link::with(url: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Link)->withURL(...)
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
    public static function with(string $url): self
    {
        $self = new self;

        $self['url'] = $url;

        return $self;
    }

    /**
     * Aliases: none. Group: Other message types. Usage: Map it to the previewed page's address. Open the page; never remove it.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
