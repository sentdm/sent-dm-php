<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type VariableShape = array{
 *   example: string, default?: string|null, pattern?: string|null
 * }
 */
final class Variable implements BaseModel
{
    /** @use SdkModel<VariableShape> */
    use SdkModel;

    /**
     * Aliases: Sample value. Group: Approved templates and free-form messages. Usage: Send it as the variable's sample for template review, and show it in previews. Not needed on free-form channels.
     */
    #[Required]
    public string $example;

    /**
     * Aliases: Fallback value, Saved value. Group: Approved templates and free-form messages. Usage: Fill the variable with it when a send gives no value, so the variable is optional; a send that gives one overrides it. Leave it out to make every send give a value.
     */
    #[Optional]
    public ?string $default;

    /**
     * Aliases: Format, Validation, Regex. Group: Approved templates and free-form messages. Usage: Refuse a send whose value for the variable does not match this regular expression, which is not anchored: write ^ and $ to match the whole value. The example and the default must match it. Only for a variable standing for text; a file's address, a coordinate or a date-time has its own format.
     */
    #[Optional]
    public ?string $pattern;

    /**
     * `new Variable()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Variable::with(example: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Variable)->withExample(...)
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
        string $example,
        ?string $default = null,
        ?string $pattern = null
    ): self {
        $self = new self;

        $self['example'] = $example;

        null !== $default && $self['default'] = $default;
        null !== $pattern && $self['pattern'] = $pattern;

        return $self;
    }

    /**
     * Aliases: Sample value. Group: Approved templates and free-form messages. Usage: Send it as the variable's sample for template review, and show it in previews. Not needed on free-form channels.
     */
    public function withExample(string $example): self
    {
        $self = clone $this;
        $self['example'] = $example;

        return $self;
    }

    /**
     * Aliases: Fallback value, Saved value. Group: Approved templates and free-form messages. Usage: Fill the variable with it when a send gives no value, so the variable is optional; a send that gives one overrides it. Leave it out to make every send give a value.
     */
    public function withDefault(string $default): self
    {
        $self = clone $this;
        $self['default'] = $default;

        return $self;
    }

    /**
     * Aliases: Format, Validation, Regex. Group: Approved templates and free-form messages. Usage: Refuse a send whose value for the variable does not match this regular expression, which is not anchored: write ^ and $ to match the whole value. The example and the default must match it. Only for a variable standing for text; a file's address, a coordinate or a date-time has its own format.
     */
    public function withPattern(string $pattern): self
    {
        $self = clone $this;
        $self['pattern'] = $pattern;

        return $self;
    }
}
