<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\StlList\Section;

/**
 * Aliases: List message, List picker. Group: Lists and pickers. Usage: Map it to the Viber list message or the Apple list picker; the body is the list's prompt. Let the recipient pick from a menu; elsewhere a good candidate to simplify into reply buttons or numbered lines in the body.
 *
 * @phpstan-import-type SectionShape from \SentDm\Templates\StlList\Section
 *
 * @phpstan-type StlListShape = array{sections: list<Section|SectionShape>}
 */
final class StlList implements BaseModel
{
    /** @use SdkModel<StlListShape> */
    use SdkModel;

    /**
     * Aliases: Sections. Group: Lists and pickers. Usage: Map each item to an Apple list picker section; Viber takes one section. Group the options; merge them into one section where a channel has no sections.
     *
     * @var list<Section> $sections
     */
    #[Required(list: Section::class)]
    public array $sections;

    /**
     * `new StlList()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StlList::with(sections: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StlList)->withSections(...)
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
     * @param list<Section|SectionShape> $sections
     */
    public static function with(array $sections): self
    {
        $self = new self;

        $self['sections'] = $sections;

        return $self;
    }

    /**
     * Aliases: Sections. Group: Lists and pickers. Usage: Map each item to an Apple list picker section; Viber takes one section. Group the options; merge them into one section where a channel has no sections.
     *
     * @param list<Section|SectionShape> $sections
     */
    public function withSections(array $sections): self
    {
        $self = clone $this;
        $self['sections'] = $sections;

        return $self;
    }
}
