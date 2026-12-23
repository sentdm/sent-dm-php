<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type TemplateVariableShape from \SentDm\Templates\TemplateVariable
 *
 * @phpstan-type TemplateButtonPropsShape = array{
 *   activeFor?: int|null,
 *   autofillText?: string|null,
 *   countryCode?: string|null,
 *   offerCode?: string|null,
 *   otpType?: string|null,
 *   packageName?: string|null,
 *   phoneNumber?: string|null,
 *   quickReplyType?: string|null,
 *   signatureHash?: string|null,
 *   text?: string|null,
 *   url?: string|null,
 *   urlType?: string|null,
 *   variables?: list<TemplateVariable|TemplateVariableShape>|null,
 * }
 */
final class TemplateButtonProps implements BaseModel
{
    /** @use SdkModel<TemplateButtonPropsShape> */
    use SdkModel;

    #[Optional]
    public ?int $activeFor;

    #[Optional(nullable: true)]
    public ?string $autofillText;

    #[Optional]
    public ?string $countryCode;

    #[Optional]
    public ?string $offerCode;

    #[Optional(nullable: true)]
    public ?string $otpType;

    #[Optional(nullable: true)]
    public ?string $packageName;

    #[Optional]
    public ?string $phoneNumber;

    #[Optional]
    public ?string $quickReplyType;

    #[Optional(nullable: true)]
    public ?string $signatureHash;

    /**
     * The button's label. Required for every button type, and capped at
     * TemplateContentLimits.MaxButtonTextLength (25) characters.
     *
     * Meta accepts only static text here, so a label is refused when it contains a
     * {{...}} variable placeholder, a newline, an emoji, or WhatsApp formatting markup
     * (*, _, ~) — enforced by ApplyButtonLabelContentRules in
     * TemplateButtonValidator. Meta reports all four as one error: "Buttons can't have any
     * variables, newlines, emojis, or formatting characters."
     *
     * AUTHENTICATION OTP buttons are the exception: Meta auto-localizes their label from the
     * template language, and the converter drops whatever text was sent.
     */
    #[Optional]
    public ?string $text;

    /**
     * Static URLs have no variables. A dynamic URL ends in its single variable placeholder.
     */
    #[Optional]
    public ?string $url;

    #[Optional]
    public ?string $urlType;

    /**
     * Variables embedded in a dynamic URL button (only when UrlType = dynamic).
     * Count is capped by TemplateContentLimits.MaxUrlButtonVariables; the placeholder must
     * appear at the end of Url (validated in TemplateDefinitionValidator).
     *
     * @var list<TemplateVariable>|null $variables
     */
    #[Optional(list: TemplateVariable::class)]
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
     * @param list<TemplateVariable|TemplateVariableShape>|null $variables
     */
    public static function with(
        ?int $activeFor = null,
        ?string $autofillText = null,
        ?string $countryCode = null,
        ?string $offerCode = null,
        ?string $otpType = null,
        ?string $packageName = null,
        ?string $phoneNumber = null,
        ?string $quickReplyType = null,
        ?string $signatureHash = null,
        ?string $text = null,
        ?string $url = null,
        ?string $urlType = null,
        ?array $variables = null,
    ): self {
        $self = new self;

        null !== $activeFor && $self['activeFor'] = $activeFor;
        null !== $autofillText && $self['autofillText'] = $autofillText;
        null !== $countryCode && $self['countryCode'] = $countryCode;
        null !== $offerCode && $self['offerCode'] = $offerCode;
        null !== $otpType && $self['otpType'] = $otpType;
        null !== $packageName && $self['packageName'] = $packageName;
        null !== $phoneNumber && $self['phoneNumber'] = $phoneNumber;
        null !== $quickReplyType && $self['quickReplyType'] = $quickReplyType;
        null !== $signatureHash && $self['signatureHash'] = $signatureHash;
        null !== $text && $self['text'] = $text;
        null !== $url && $self['url'] = $url;
        null !== $urlType && $self['urlType'] = $urlType;
        null !== $variables && $self['variables'] = $variables;

        return $self;
    }

    public function withActiveFor(int $activeFor): self
    {
        $self = clone $this;
        $self['activeFor'] = $activeFor;

        return $self;
    }

    public function withAutofillText(?string $autofillText): self
    {
        $self = clone $this;
        $self['autofillText'] = $autofillText;

        return $self;
    }

    public function withCountryCode(string $countryCode): self
    {
        $self = clone $this;
        $self['countryCode'] = $countryCode;

        return $self;
    }

    public function withOfferCode(string $offerCode): self
    {
        $self = clone $this;
        $self['offerCode'] = $offerCode;

        return $self;
    }

    public function withOtpType(?string $otpType): self
    {
        $self = clone $this;
        $self['otpType'] = $otpType;

        return $self;
    }

    public function withPackageName(?string $packageName): self
    {
        $self = clone $this;
        $self['packageName'] = $packageName;

        return $self;
    }

    public function withPhoneNumber(string $phoneNumber): self
    {
        $self = clone $this;
        $self['phoneNumber'] = $phoneNumber;

        return $self;
    }

    public function withQuickReplyType(string $quickReplyType): self
    {
        $self = clone $this;
        $self['quickReplyType'] = $quickReplyType;

        return $self;
    }

    public function withSignatureHash(?string $signatureHash): self
    {
        $self = clone $this;
        $self['signatureHash'] = $signatureHash;

        return $self;
    }

    /**
     * The button's label. Required for every button type, and capped at
     * TemplateContentLimits.MaxButtonTextLength (25) characters.
     *
     * Meta accepts only static text here, so a label is refused when it contains a
     * {{...}} variable placeholder, a newline, an emoji, or WhatsApp formatting markup
     * (*, _, ~) — enforced by ApplyButtonLabelContentRules in
     * TemplateButtonValidator. Meta reports all four as one error: "Buttons can't have any
     * variables, newlines, emojis, or formatting characters."
     *
     * AUTHENTICATION OTP buttons are the exception: Meta auto-localizes their label from the
     * template language, and the converter drops whatever text was sent.
     */
    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * Static URLs have no variables. A dynamic URL ends in its single variable placeholder.
     */
    public function withURL(string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }

    public function withURLType(string $urlType): self
    {
        $self = clone $this;
        $self['urlType'] = $urlType;

        return $self;
    }

    /**
     * Variables embedded in a dynamic URL button (only when UrlType = dynamic).
     * Count is capped by TemplateContentLimits.MaxUrlButtonVariables; the placeholder must
     * appear at the end of Url (validated in TemplateDefinitionValidator).
     *
     * @param list<TemplateVariable|TemplateVariableShape> $variables
     */
    public function withVariables(array $variables): self
    {
        $self = clone $this;
        $self['variables'] = $variables;

        return $self;
    }
}
