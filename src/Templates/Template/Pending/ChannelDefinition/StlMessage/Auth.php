<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth\App;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth\Delivery;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth\Method;

/**
 * Aliases: Authentication template. Group: Payments and authentication. Usage: Map it to the WhatsApp authentication template or an RCS one-time code read by the SMS Retriever API. Give the recipient a one-time code; where a channel has no code feature, a good candidate to fall back to a code in the body.
 *
 * @phpstan-import-type AppShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth\App
 *
 * @phpstan-type AuthShape = array{
 *   code: string,
 *   method: Method|value-of<Method>,
 *   apps?: list<App|AppShape>|null,
 *   delivery?: null|Delivery|value-of<Delivery>,
 *   expiryMinutes?: int|null,
 *   label?: string|null,
 *   securityNote?: bool|null,
 * }
 */
final class Auth implements BaseModel
{
    /** @use SdkModel<AuthShape> */
    use SdkModel;

    /**
     * Aliases: OTP code. Group: Payments and authentication. Usage: Map it to the one-time code (on WhatsApp, the only variable). Give the recipient the code; never remove it.
     */
    #[Required]
    public string $code;

    /**
     * Aliases: OTP (otp). Group: Payments and authentication. Usage: Read it to choose the kind of authentication; STL 1.0 has one-time codes only. Never remove it.
     *
     * @var value-of<Method> $method
     */
    #[Required(enum: Method::class)]
    public string $method;

    /**
     * Aliases: Supported apps, Autofill apps. Group: Payments and authentication. Usage: Map it to WhatsApp's supported apps for a one-tap button. Needed for one-tap; other channels ignore it today.
     *
     * @var list<App>|null $apps
     */
    #[Optional(list: App::class)]
    public ?array $apps;

    /**
     * Aliases: OTP button; Copy code (copyCode); One-tap (oneTap). Group: Payments and authentication. Usage: Map it to the WhatsApp authentication button type. Let the recipient copy or autofill the code in one tap; drop it on channels without code buttons.
     *
     * @var value-of<Delivery>|null $delivery
     */
    #[Optional(enum: Delivery::class)]
    public ?string $delivery;

    /**
     * Aliases: Code expiration, Expiry note. Group: Payments and authentication. Usage: Map it to the expiry footer WhatsApp adds ("This code expires in 10 minutes."). Say how long the code lasts; other channels ignore it, since their text is the body.
     */
    #[Optional]
    public ?int $expiryMinutes;

    /**
     * Aliases: Button label. Group: Payments and authentication. Usage: Map it to the label of the code button. Name the action; channels that set their own label ignore it.
     */
    #[Optional]
    public ?string $label;

    /**
     * Aliases: Security recommendation. Group: Payments and authentication. Usage: Map it to the security line WhatsApp adds after the code ("For your security, do not share this code."). Warn the recipient not to share the code; other channels ignore it, since their text is the body.
     */
    #[Optional]
    public ?bool $securityNote;

    /**
     * `new Auth()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Auth::with(code: ..., method: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Auth)->withCode(...)->withMethod(...)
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
     * @param Method|value-of<Method> $method
     * @param list<App|AppShape>|null $apps
     * @param Delivery|value-of<Delivery>|null $delivery
     */
    public static function with(
        string $code,
        Method|string $method,
        ?array $apps = null,
        Delivery|string|null $delivery = null,
        ?int $expiryMinutes = null,
        ?string $label = null,
        ?bool $securityNote = null,
    ): self {
        $self = new self;

        $self['code'] = $code;
        $self['method'] = $method;

        null !== $apps && $self['apps'] = $apps;
        null !== $delivery && $self['delivery'] = $delivery;
        null !== $expiryMinutes && $self['expiryMinutes'] = $expiryMinutes;
        null !== $label && $self['label'] = $label;
        null !== $securityNote && $self['securityNote'] = $securityNote;

        return $self;
    }

    /**
     * Aliases: OTP code. Group: Payments and authentication. Usage: Map it to the one-time code (on WhatsApp, the only variable). Give the recipient the code; never remove it.
     */
    public function withCode(string $code): self
    {
        $self = clone $this;
        $self['code'] = $code;

        return $self;
    }

    /**
     * Aliases: OTP (otp). Group: Payments and authentication. Usage: Read it to choose the kind of authentication; STL 1.0 has one-time codes only. Never remove it.
     *
     * @param Method|value-of<Method> $method
     */
    public function withMethod(Method|string $method): self
    {
        $self = clone $this;
        $self['method'] = $method;

        return $self;
    }

    /**
     * Aliases: Supported apps, Autofill apps. Group: Payments and authentication. Usage: Map it to WhatsApp's supported apps for a one-tap button. Needed for one-tap; other channels ignore it today.
     *
     * @param list<App|AppShape> $apps
     */
    public function withApps(array $apps): self
    {
        $self = clone $this;
        $self['apps'] = $apps;

        return $self;
    }

    /**
     * Aliases: OTP button; Copy code (copyCode); One-tap (oneTap). Group: Payments and authentication. Usage: Map it to the WhatsApp authentication button type. Let the recipient copy or autofill the code in one tap; drop it on channels without code buttons.
     *
     * @param Delivery|value-of<Delivery> $delivery
     */
    public function withDelivery(Delivery|string $delivery): self
    {
        $self = clone $this;
        $self['delivery'] = $delivery;

        return $self;
    }

    /**
     * Aliases: Code expiration, Expiry note. Group: Payments and authentication. Usage: Map it to the expiry footer WhatsApp adds ("This code expires in 10 minutes."). Say how long the code lasts; other channels ignore it, since their text is the body.
     */
    public function withExpiryMinutes(int $expiryMinutes): self
    {
        $self = clone $this;
        $self['expiryMinutes'] = $expiryMinutes;

        return $self;
    }

    /**
     * Aliases: Button label. Group: Payments and authentication. Usage: Map it to the label of the code button. Name the action; channels that set their own label ignore it.
     */
    public function withLabel(string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    /**
     * Aliases: Security recommendation. Group: Payments and authentication. Usage: Map it to the security line WhatsApp adds after the code ("For your security, do not share this code."). Warn the recipient not to share the code; other channels ignore it, since their text is the body.
     */
    public function withSecurityNote(bool $securityNote): self
    {
        $self = clone $this;
        $self['securityNote'] = $securityNote;

        return $self;
    }
}
