<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type ContactShape = array{name: string, phone?: string|null}
 */
final class Contact implements BaseModel
{
    /** @use SdkModel<ContactShape> */
    use SdkModel;

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the contact card's name. Name the contact; never remove it.
     */
    #[Required]
    public string $name;

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the contact card's phone number. Let the recipient save or call the number; keep it where the channel's card takes one.
     */
    #[Optional]
    public ?string $phone;

    /**
     * `new Contact()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Contact::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Contact)->withName(...)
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
    public static function with(string $name, ?string $phone = null): self
    {
        $self = new self;

        $self['name'] = $name;

        null !== $phone && $self['phone'] = $phone;

        return $self;
    }

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the contact card's name. Name the contact; never remove it.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the contact card's phone number. Let the recipient save or call the number; keep it where the channel's card takes one.
     */
    public function withPhone(string $phone): self
    {
        $self = clone $this;
        $self['phone'] = $phone;

        return $self;
    }
}
