<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template\Category;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template\Variable;

/**
 * Aliases: Message template, Templates. Group: Approved templates and free-form messages. Usage: Map it to the channel's template object where one exists (WhatsApp; Viber in Russia, Ukraine and Belarus) to submit for approval; free-form channels read only its variables. Leave it out for a free-form message.
 *
 * @phpstan-import-type VariableShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template\Variable
 *
 * @phpstan-type TemplateShape = array{
 *   category?: null|Category|value-of<Category>,
 *   name?: string|null,
 *   variables?: array<string,Variable|VariableShape>|null,
 * }
 */
final class Template implements BaseModel
{
    /** @use SdkModel<TemplateShape> */
    use SdkModel;

    /**
     * Aliases: Template category. Group: Approved templates and free-form messages. Usage: Map it to the template category for review, and check category-only features against it (a carousel is marketing only; a location header is utility and marketing only). Drop it on free-form channels.
     *
     * @var value-of<Category>|null $category
     */
    #[Optional(enum: Category::class)]
    public ?string $category;

    /**
     * Aliases: Template name. Group: Approved templates and free-form messages. Usage: Map it to the template name when submitting for approval. Not used on free-form channels; drop it there.
     */
    #[Optional]
    public ?string $name;

    /**
     * Aliases: Variables. Group: Approved templates and free-form messages. Usage: Read it to find each {{name}} in the text and its example value; send the examples for template review and fill the real values at send time. Keep it on every channel that sends personalized text.
     *
     * @var array<string,Variable>|null $variables
     */
    #[Optional(map: Variable::class)]
    public ?array $variables;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Category|value-of<Category>|null $category
     * @param array<string,Variable|VariableShape>|null $variables
     */
    public static function with(
        Category|string|null $category = null,
        ?string $name = null,
        ?array $variables = null,
    ): self {
        $self = new self;

        null !== $category && $self['category'] = $category;
        null !== $name && $self['name'] = $name;
        null !== $variables && $self['variables'] = $variables;

        return $self;
    }

    /**
     * Aliases: Template category. Group: Approved templates and free-form messages. Usage: Map it to the template category for review, and check category-only features against it (a carousel is marketing only; a location header is utility and marketing only). Drop it on free-form channels.
     *
     * @param Category|value-of<Category> $category
     */
    public function withCategory(Category|string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * Aliases: Template name. Group: Approved templates and free-form messages. Usage: Map it to the template name when submitting for approval. Not used on free-form channels; drop it there.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Aliases: Variables. Group: Approved templates and free-form messages. Usage: Read it to find each {{name}} in the text and its example value; send the examples for template review and fill the real values at send time. Keep it on every channel that sends personalized text.
     *
     * @param array<string,Variable|VariableShape> $variables
     */
    public function withVariables(array $variables): self
    {
        $self = clone $this;
        $self['variables'] = $variables;

        return $self;
    }
}
