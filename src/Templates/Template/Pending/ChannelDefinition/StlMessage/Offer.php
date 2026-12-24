<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer\Expiry;

/**
 * Aliases: Limited-time offer. Group: Commerce and offers. Usage: Map it to the WhatsApp limited-time offer's expiry date and countdown timer; elsewhere write the expiry as a date in the body. Show how long an offer lasts; elsewhere a good candidate to simplify into a date in the body.
 *
 * @phpstan-import-type ExpiryVariants from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer\Expiry
 * @phpstan-import-type ExpiryShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer\Expiry
 *
 * @phpstan-type OfferShape = array{
 *   countdown?: bool|null, expiry?: ExpiryShape|null
 * }
 */
final class Offer implements BaseModel
{
    /** @use SdkModel<OfferShape> */
    use SdkModel;

    /**
     * Aliases: Countdown timer. Group: Commerce and offers. Usage: Map it to the offer's countdown timer (WhatsApp's has_expiration). Show the time left; false shows no expiry, and an offer without a countdown may leave out expiry.
     */
    #[Optional]
    public ?bool $countdown;

    /**
     * Aliases: Expiry date. Group: Commerce and offers. Usage: Map it to the offer's expiry date. Say when the offer ends. May be a variable ({{name}}) filled with an ISO 8601 date-time per send. Required unless countdown is false.
     *
     * @var ExpiryVariants|null $expiry
     */
    #[Optional(union: Expiry::class)]
    public mixed $expiry;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ExpiryShape|null $expiry
     */
    public static function with(
        ?bool $countdown = null,
        mixed $expiry = null
    ): self {
        $self = new self;

        null !== $countdown && $self['countdown'] = $countdown;
        null !== $expiry && $self['expiry'] = $expiry;

        return $self;
    }

    /**
     * Aliases: Countdown timer. Group: Commerce and offers. Usage: Map it to the offer's countdown timer (WhatsApp's has_expiration). Show the time left; false shows no expiry, and an offer without a countdown may leave out expiry.
     */
    public function withCountdown(bool $countdown): self
    {
        $self = clone $this;
        $self['countdown'] = $countdown;

        return $self;
    }

    /**
     * Aliases: Expiry date. Group: Commerce and offers. Usage: Map it to the offer's expiry date. Say when the offer ends. May be a variable ({{name}}) filled with an ISO 8601 date-time per send. Required unless countdown is false.
     *
     * @param ExpiryShape $expiry
     */
    public function withExpiry(mixed $expiry): self
    {
        $self = clone $this;
        $self['expiry'] = $expiry;

        return $self;
    }
}
