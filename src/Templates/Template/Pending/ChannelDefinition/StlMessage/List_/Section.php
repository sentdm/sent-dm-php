<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_\Section\Item;

/**
 * @phpstan-import-type ItemShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_\Section\Item
 *
 * @phpstan-type SectionShape = array{
 *   items: list<Item|ItemShape>, multiple?: bool|null, title?: string|null
 * }
 */
final class Section implements BaseModel
{
    /** @use SdkModel<SectionShape> */
    use SdkModel;

    /**
     * Aliases: Selectable replies, Items. Group: Lists and pickers. Usage: Map each item to one list option. Show the options to pick from; past a channel's count (Viber 2–5), drop the last items.
     *
     * @var list<Item> $items
     */
    #[Required(list: Item::class)]
    public array $items;

    /**
     * Aliases: Multi-select. Group: Lists and pickers. Usage: Map it to the Apple per-section multi-select flag. Let the recipient pick more than one option; where a channel allows one pick only, a good candidate to remove.
     */
    #[Optional]
    public ?bool $multiple;

    /**
     * Aliases: Section title. Group: Lists and pickers. Usage: Map it to the Apple list picker section title. Name a group of options; drop it where a channel has no sections.
     */
    #[Optional]
    public ?string $title;

    /**
     * `new Section()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Section::with(items: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Section)->withItems(...)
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
     * @param list<Item|ItemShape> $items
     */
    public static function with(
        array $items,
        ?bool $multiple = null,
        ?string $title = null
    ): self {
        $self = new self;

        $self['items'] = $items;

        null !== $multiple && $self['multiple'] = $multiple;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    /**
     * Aliases: Selectable replies, Items. Group: Lists and pickers. Usage: Map each item to one list option. Show the options to pick from; past a channel's count (Viber 2–5), drop the last items.
     *
     * @param list<Item|ItemShape> $items
     */
    public function withItems(array $items): self
    {
        $self = clone $this;
        $self['items'] = $items;

        return $self;
    }

    /**
     * Aliases: Multi-select. Group: Lists and pickers. Usage: Map it to the Apple per-section multi-select flag. Let the recipient pick more than one option; where a channel allows one pick only, a good candidate to remove.
     */
    public function withMultiple(bool $multiple): self
    {
        $self = clone $this;
        $self['multiple'] = $multiple;

        return $self;
    }

    /**
     * Aliases: Section title. Group: Lists and pickers. Usage: Map it to the Apple list picker section title. Name a group of options; drop it where a channel has no sections.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
