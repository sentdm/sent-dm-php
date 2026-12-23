<?php

declare(strict_types=1);

namespace SentDm\Channels\SMS\TenDlc\TenDlcAddCampaignParams;

use SentDm\Channels\SMS\TenDlc\TenDlcCampaignUseCase;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The campaign's fields, at the top level. Reuse an `Idempotency-Key` on identical retries to replay a stored success.
 *
 * @phpstan-import-type TenDlcCampaignUseCaseShape from \SentDm\Channels\SMS\TenDlc\TenDlcCampaignUseCase
 *
 * @phpstan-type BodyShape = array{
 *   description: string,
 *   helpKeywords: string,
 *   helpMessage: string,
 *   messageFlow: string,
 *   optInKeywords: string,
 *   optInMessage: string,
 *   optOutKeywords: string,
 *   optOutMessage: string,
 *   privacyPolicyLink: string,
 *   termsAndConditionsLink: string,
 *   useCases: list<TenDlcCampaignUseCase|TenDlcCampaignUseCaseShape>,
 *   volume: string,
 *   sandbox?: bool|null,
 * }
 */
final class Body implements BaseModel
{
    /** @use SdkModel<BodyShape> */
    use SdkModel;

    /**
     * What this programme sends. TCR description: what recipients will get and why, in a sentence. The only one of these TCR takes verbatim as a description of the programme, which is why it is asked for rather than derived from the customer's name.
     */
    #[Required]
    public string $description;

    /**
     * Help keywords. TCR helpKeywords, comma separated, e.g. HELP,INFO.
     */
    #[Required('help_keywords')]
    public string $helpKeywords;

    /**
     * Help reply. TCR helpMessage. Its presence is what sets subscriberHelp.
     */
    #[Required('help_message')]
    public string $helpMessage;

    /**
     * Consent narrative. TCR messageFlow: how recipients opt in, in prose. Under 40 characters is refused, and carriers reject vague descriptions — say where opt-in happens, that the box is unchecked by default, and that consent is not a condition of purchase.
     */
    #[Required('message_flow')]
    public string $messageFlow;

    /**
     * Opt-in keywords. TCR optinKeywords, comma separated, e.g. START,YES.
     */
    #[Required('opt_in_keywords')]
    public string $optInKeywords;

    /**
     * Opt-in confirmation. TCR optinMessage. Should state message frequency and that rates may apply. Its presence is what sets subscriberOptin.
     */
    #[Required('opt_in_message')]
    public string $optInMessage;

    /**
     * Opt-out keywords. TCR optoutKeywords, comma separated. STOP, END, CANCEL, UNSUBSCRIBE and QUIT are honoured regardless of what is declared.
     */
    #[Required('opt_out_keywords')]
    public string $optOutKeywords;

    /**
     * Opt-out confirmation. TCR optoutMessage. Its presence is what sets subscriberOptout.
     */
    #[Required('opt_out_message')]
    public string $optOutMessage;

    /**
     * Privacy policy URL. TCR privacyPolicyLink.
     */
    #[Required('privacy_policy_link')]
    public string $privacyPolicyLink;

    /**
     * Terms and conditions URL. TCR termsAndConditionsLink.
     */
    #[Required('terms_and_conditions_link')]
    public string $termsAndConditionsLink;

    /**
     * Use cases. What the campaign sends, and an example of each. One to five entries; how they register is decided by volume, never declared.
     *
     * @var list<TenDlcCampaignUseCase> $useCases
     */
    #[Required('use_cases', list: TenDlcCampaignUseCase::class)]
    public array $useCases;

    /**
     * Expected monthly volume. Required when submitting a campaign. Omit on a partial update to keep the stored value. A whole number of messages, e.g. 1000 or 10000. Decides how the campaign registers and which fee tier applies: below the low-volume threshold it registers as LOW_VOLUME with sub-use-cases, above it as a single use case or MIXED.
     */
    #[Required]
    public string $volume;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * `new Body()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Body::with(
     *   description: ...,
     *   helpKeywords: ...,
     *   helpMessage: ...,
     *   messageFlow: ...,
     *   optInKeywords: ...,
     *   optInMessage: ...,
     *   optOutKeywords: ...,
     *   optOutMessage: ...,
     *   privacyPolicyLink: ...,
     *   termsAndConditionsLink: ...,
     *   useCases: ...,
     *   volume: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Body)
     *   ->withDescription(...)
     *   ->withHelpKeywords(...)
     *   ->withHelpMessage(...)
     *   ->withMessageFlow(...)
     *   ->withOptInKeywords(...)
     *   ->withOptInMessage(...)
     *   ->withOptOutKeywords(...)
     *   ->withOptOutMessage(...)
     *   ->withPrivacyPolicyLink(...)
     *   ->withTermsAndConditionsLink(...)
     *   ->withUseCases(...)
     *   ->withVolume(...)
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
     * @param list<TenDlcCampaignUseCase|TenDlcCampaignUseCaseShape> $useCases
     */
    public static function with(
        string $description,
        string $helpKeywords,
        string $helpMessage,
        string $messageFlow,
        string $optInKeywords,
        string $optInMessage,
        string $optOutKeywords,
        string $optOutMessage,
        string $privacyPolicyLink,
        string $termsAndConditionsLink,
        array $useCases,
        string $volume,
        ?bool $sandbox = null,
    ): self {
        $self = new self;

        $self['description'] = $description;
        $self['helpKeywords'] = $helpKeywords;
        $self['helpMessage'] = $helpMessage;
        $self['messageFlow'] = $messageFlow;
        $self['optInKeywords'] = $optInKeywords;
        $self['optInMessage'] = $optInMessage;
        $self['optOutKeywords'] = $optOutKeywords;
        $self['optOutMessage'] = $optOutMessage;
        $self['privacyPolicyLink'] = $privacyPolicyLink;
        $self['termsAndConditionsLink'] = $termsAndConditionsLink;
        $self['useCases'] = $useCases;
        $self['volume'] = $volume;

        null !== $sandbox && $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * What this programme sends. TCR description: what recipients will get and why, in a sentence. The only one of these TCR takes verbatim as a description of the programme, which is why it is asked for rather than derived from the customer's name.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Help keywords. TCR helpKeywords, comma separated, e.g. HELP,INFO.
     */
    public function withHelpKeywords(string $helpKeywords): self
    {
        $self = clone $this;
        $self['helpKeywords'] = $helpKeywords;

        return $self;
    }

    /**
     * Help reply. TCR helpMessage. Its presence is what sets subscriberHelp.
     */
    public function withHelpMessage(string $helpMessage): self
    {
        $self = clone $this;
        $self['helpMessage'] = $helpMessage;

        return $self;
    }

    /**
     * Consent narrative. TCR messageFlow: how recipients opt in, in prose. Under 40 characters is refused, and carriers reject vague descriptions — say where opt-in happens, that the box is unchecked by default, and that consent is not a condition of purchase.
     */
    public function withMessageFlow(string $messageFlow): self
    {
        $self = clone $this;
        $self['messageFlow'] = $messageFlow;

        return $self;
    }

    /**
     * Opt-in keywords. TCR optinKeywords, comma separated, e.g. START,YES.
     */
    public function withOptInKeywords(string $optInKeywords): self
    {
        $self = clone $this;
        $self['optInKeywords'] = $optInKeywords;

        return $self;
    }

    /**
     * Opt-in confirmation. TCR optinMessage. Should state message frequency and that rates may apply. Its presence is what sets subscriberOptin.
     */
    public function withOptInMessage(string $optInMessage): self
    {
        $self = clone $this;
        $self['optInMessage'] = $optInMessage;

        return $self;
    }

    /**
     * Opt-out keywords. TCR optoutKeywords, comma separated. STOP, END, CANCEL, UNSUBSCRIBE and QUIT are honoured regardless of what is declared.
     */
    public function withOptOutKeywords(string $optOutKeywords): self
    {
        $self = clone $this;
        $self['optOutKeywords'] = $optOutKeywords;

        return $self;
    }

    /**
     * Opt-out confirmation. TCR optoutMessage. Its presence is what sets subscriberOptout.
     */
    public function withOptOutMessage(string $optOutMessage): self
    {
        $self = clone $this;
        $self['optOutMessage'] = $optOutMessage;

        return $self;
    }

    /**
     * Privacy policy URL. TCR privacyPolicyLink.
     */
    public function withPrivacyPolicyLink(string $privacyPolicyLink): self
    {
        $self = clone $this;
        $self['privacyPolicyLink'] = $privacyPolicyLink;

        return $self;
    }

    /**
     * Terms and conditions URL. TCR termsAndConditionsLink.
     */
    public function withTermsAndConditionsLink(
        string $termsAndConditionsLink
    ): self {
        $self = clone $this;
        $self['termsAndConditionsLink'] = $termsAndConditionsLink;

        return $self;
    }

    /**
     * Use cases. What the campaign sends, and an example of each. One to five entries; how they register is decided by volume, never declared.
     *
     * @param list<TenDlcCampaignUseCase|TenDlcCampaignUseCaseShape> $useCases
     */
    public function withUseCases(array $useCases): self
    {
        $self = clone $this;
        $self['useCases'] = $useCases;

        return $self;
    }

    /**
     * Expected monthly volume. Required when submitting a campaign. Omit on a partial update to keep the stored value. A whole number of messages, e.g. 1000 or 10000. Decides how the campaign registers and which fee tier applies: below the low-volume threshold it registers as LOW_VOLUME with sub-use-cases, above it as a single use case or MIXED.
     */
    public function withVolume(string $volume): self
    {
        $self = clone $this;
        $self['volume'] = $volume;

        return $self;
    }

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }
}
