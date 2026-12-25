<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Channels\SMS;

use SentDm\Channels\Markets\APIResponseOfChannelMarket;
use SentDm\Channels\SMS\TenDlc\TenDlcCampaignUseCase;
use SentDm\Channels\SMS\TenDlc\TenDlcListCampaignsResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type TenDlcCampaignUseCaseShape from \SentDm\Channels\SMS\TenDlc\TenDlcCampaignUseCase
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface TenDlcContract
{
    /**
     * @api
     *
     * @param string $description Body param: What this programme sends. TCR description: what recipients will get and why, in a sentence. The only one of these TCR takes verbatim as a description of the programme, which is why it is asked for rather than derived from the customer's name.
     * @param string $helpKeywords Body param: Help keywords. TCR helpKeywords, comma separated, e.g. HELP,INFO.
     * @param string $helpMessage Body param: Help reply. TCR helpMessage. Its presence is what sets subscriberHelp.
     * @param string $messageFlow Body param: Consent narrative. TCR messageFlow: how recipients opt in, in prose. Under 40 characters is refused, and carriers reject vague descriptions — say where opt-in happens, that the box is unchecked by default, and that consent is not a condition of purchase.
     * @param string $optInKeywords Body param: Opt-in keywords. TCR optinKeywords, comma separated, e.g. START,YES.
     * @param string $optInMessage Body param: Opt-in confirmation. TCR optinMessage. Should state message frequency and that rates may apply. Its presence is what sets subscriberOptin.
     * @param string $optOutKeywords Body param: Opt-out keywords. TCR optoutKeywords, comma separated. STOP, END, CANCEL, UNSUBSCRIBE and QUIT are honoured regardless of what is declared.
     * @param string $optOutMessage Body param: Opt-out confirmation. TCR optoutMessage. Its presence is what sets subscriberOptout.
     * @param string $privacyPolicyLink Body param: Privacy policy URL. TCR privacyPolicyLink.
     * @param string $termsAndConditionsLink Body param: Terms and conditions URL. TCR termsAndConditionsLink.
     * @param list<TenDlcCampaignUseCase|TenDlcCampaignUseCaseShape> $useCases Body param: Use cases. What the campaign sends, and an example of each. One to five entries; how they register is decided by volume, never declared.
     * @param string $volume Body param: Expected daily volume. Required for a new campaign. Send the expected messages per day as a positive whole number in a string, e.g. "1000". Omit on a partial update to keep the stored value. Below 2000 messages per day the campaign registers as LOW_VOLUME. At or above that threshold the standard tier applies: a single use case or MIXED. Submission to TCR locks the volume tier.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addCampaign(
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
        string $idempotencyKey,
        ?bool $sandbox = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;

    /**
     * @api
     *
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCampaigns(
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): TenDlcListCampaignsResponse;

    /**
     * @api
     *
     * @param string $campaignID Path param: The campaign: its id in the market's compliance.campaigns.
     * @param string $description Body param: What this programme sends. TCR description: what recipients will get and why, in a sentence. The only one of these TCR takes verbatim as a description of the programme, which is why it is asked for rather than derived from the customer's name.
     * @param string $helpKeywords Body param: Help keywords. TCR helpKeywords, comma separated, e.g. HELP,INFO.
     * @param string $helpMessage Body param: Help reply. TCR helpMessage. Its presence is what sets subscriberHelp.
     * @param string $messageFlow Body param: Consent narrative. TCR messageFlow: how recipients opt in, in prose. Under 40 characters is refused, and carriers reject vague descriptions — say where opt-in happens, that the box is unchecked by default, and that consent is not a condition of purchase.
     * @param string $optInKeywords Body param: Opt-in keywords. TCR optinKeywords, comma separated, e.g. START,YES.
     * @param string $optInMessage Body param: Opt-in confirmation. TCR optinMessage. Should state message frequency and that rates may apply. Its presence is what sets subscriberOptin.
     * @param string $optOutKeywords Body param: Opt-out keywords. TCR optoutKeywords, comma separated. STOP, END, CANCEL, UNSUBSCRIBE and QUIT are honoured regardless of what is declared.
     * @param string $optOutMessage Body param: Opt-out confirmation. TCR optoutMessage. Its presence is what sets subscriberOptout.
     * @param string $privacyPolicyLink Body param: Privacy policy URL. TCR privacyPolicyLink.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $termsAndConditionsLink Body param: Terms and conditions URL. TCR termsAndConditionsLink.
     * @param list<TenDlcCampaignUseCase|TenDlcCampaignUseCaseShape> $useCases Body param: Use cases. What the campaign sends, and an example of each. One to five entries; how they register is decided by volume, never declared.
     * @param string $volume Body param: Expected daily volume. Required for a new campaign. Send the expected messages per day as a positive whole number in a string, e.g. "1000". Omit on a partial update to keep the stored value. Below 2000 messages per day the campaign registers as LOW_VOLUME. At or above that threshold the standard tier applies: a single use case or MIXED. Submission to TCR locks the volume tier.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateCampaign(
        string $campaignID,
        ?string $description = null,
        ?string $helpKeywords = null,
        ?string $helpMessage = null,
        ?string $messageFlow = null,
        ?string $optInKeywords = null,
        ?string $optInMessage = null,
        ?string $optOutKeywords = null,
        ?string $optOutMessage = null,
        ?string $privacyPolicyLink = null,
        ?bool $sandbox = null,
        ?string $termsAndConditionsLink = null,
        ?array $useCases = null,
        ?string $volume = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;
}
