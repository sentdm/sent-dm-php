<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_\Section;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type ItemShape = array{
 *   id: string, title: string, image?: string|null, subtitle?: string|null
 * }
 */
final class Item implements BaseModel
{
    /** @use SdkModel<ItemShape> */
    use SdkModel;

    /**
     * Aliases: none. Group: Lists and pickers. Usage: Send it back as the answer when the option is picked. Keep it on every channel that has lists.
     */
    #[Required]
    public string $id;

    /**
     * Aliases: Item title. Group: Lists and pickers. Usage: Map it to the option's text. Name the option; never remove it.
     */
    #[Required]
    public string $title;

    /**
     * Aliases: Item image. Group: Lists and pickers. Usage: Map it to the Apple list picker item image (60×60 pt, 180 px @3x). Show a picture beside the option; drop it on Viber.
     */
    #[Optional]
    public ?string $image;

    /**
     * Aliases: Item subtitle. Group: Lists and pickers. Usage: Map it to the WhatsApp list row description (72 characters) or the Apple list picker item subtitle. Add a second line to the option; drop it on Viber.
     */
    #[Optional]
    public ?string $subtitle;

    /**
     * `new Item()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Item::with(id: ..., title: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Item)->withID(...)->withTitle(...)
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
    public static function with(
        string $id,
        string $title,
        ?string $image = null,
        ?string $subtitle = null
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['title'] = $title;

        null !== $image && $self['image'] = $image;
        null !== $subtitle && $self['subtitle'] = $subtitle;

        return $self;
    }

    /**
     * Aliases: none. Group: Lists and pickers. Usage: Send it back as the answer when the option is picked. Keep it on every channel that has lists.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Aliases: Item title. Group: Lists and pickers. Usage: Map it to the option's text. Name the option; never remove it.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Aliases: Item image. Group: Lists and pickers. Usage: Map it to the Apple list picker item image (60×60 pt, 180 px @3x). Show a picture beside the option; drop it on Viber.
     */
    public function withImage(string $image): self
    {
        $self = clone $this;
        $self['image'] = $image;

        return $self;
    }

    /**
     * Aliases: Item subtitle. Group: Lists and pickers. Usage: Map it to the WhatsApp list row description (72 characters) or the Apple list picker item subtitle. Add a second line to the option; drop it on Viber.
     */
    public function withSubtitle(string $subtitle): self
    {
        $self = clone $this;
        $self['subtitle'] = $subtitle;

        return $self;
    }
}
