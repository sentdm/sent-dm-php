<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts;

use SentDm\Channels\SMS\MarketCompliance;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;
use SentDm\SenderProfiles\APIResponseOfSenderProfile;
use SentDm\SenderProfiles\SenderProfile;
use SentDm\SenderProfiles\SenderProfileBillingRequest;
use SentDm\SenderProfiles\SenderProfileChannels;
use SentDm\SenderProfilesPage;

/**
 * @phpstan-import-type SenderProfileBillingRequestShape from \SentDm\SenderProfiles\SenderProfileBillingRequest
 * @phpstan-import-type SenderProfileChannelsShape from \SentDm\SenderProfiles\SenderProfileChannels
 * @phpstan-import-type MarketComplianceShape from \SentDm\Channels\SMS\MarketCompliance
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface SenderProfilesContract
{
    /**
     * @api
     *
     * @param string|null $agentTemplateID Body param: One of the organization's agent templates (GET /v3/agents/templates with the organization's key) to
     * make an agent from on the new profile as soon as it exists. The agent is a draft with the template's
     * definition; give it the profile's numbers and activate it through /v3/agents with the profile's
     * x-profile-id. Agents must be enabled for the organization. A sender profile's own template cannot be
     * used: it is that profile's alone.
     * @param SenderProfileBillingRequest|SenderProfileBillingRequestShape|null $billing Body param: Who pays for what a sender profile sends.
     *
     * Ownership reads the same way as BrandRequest and CampaignRequest:
     * inherit: true is the organization paying; inherit: false (or an empty block) is the
     * profile paying for itself.
     *
     * An absent block is the one place billing differs from brand and campaign: a profile still has to be
     * paid for, so omitting billing stores ProfileAndOrganizationBilling — the profile pays first
     * and its organization covers what the profile's balance cannot (see
     * ResolveStored). { "name": "..." } stays a complete request.
     *
     * Billing carries no fields of its own yet, so a profile paying for itself is
     * { "inherit": false } — or an empty block, which means the same. That is thinner than brand and
     * campaign, where supplying data is the act of owning; it becomes ordinary the moment billing gains a
     * contact or a payment method to carry.
     * @param SenderProfileChannels|SenderProfileChannelsShape|null $channels Body param: The channels the profile sends on. Each is independently the profile's own or absent — none can be
     * inherited, so none carries a mode and presence is the whole of the request.
     *
     * A profile can send SMS in several markets, but create takes one — the market it starts in.
     * Further markets are added through POST /v3/channels/sms with x-profile-id, and a read returns
     * them all as a list. Create stays singular permanently rather than being a list that accepts one entry:
     * the constraint is in the type, and there is no later widening to break the contract.
     * @param MarketCompliance|MarketComplianceShape $compliance Body param: The compliance values a market registers with. `brand` and `campaign` apply to US `TEN_DLC`; other markets use keys from their own requirements for answers. Upload files separately.
     * @param string|null $description Body param
     * @param string $name Body param: Display name for the profile. Required.
     * @param string|null $notifications Body param: Who is notified about this profile's events: ORGANIZATION, SENDER_PROFILE, or
     * ORGANIZATION_AND_SENDER_PROFILE. Omitting it leaves the profile on the Organization default.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $shortName Body param: SMS sender ID. After trimming, use 3–11 ASCII letters, digits or spaces with at least one letter.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        ?string $agentTemplateID = null,
        SenderProfileBillingRequest|array|null $billing = null,
        SenderProfileChannels|array|null $channels = null,
        MarketCompliance|array|null $compliance = null,
        ?string $description = null,
        ?string $name = null,
        ?string $notifications = null,
        ?bool $sandbox = null,
        ?string $shortName = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfSenderProfile;

    /**
     * @api
     *
     * @param string $id identifier of the profile, as returned by POST /v3/sender-profiles
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        RequestOptions|array|null $requestOptions = null
    ): APIResponseOfSenderProfile;

    /**
     * @api
     *
     * @param string $id Path param
     * @param string|null $description Body param
     * @param string $name Body param
     * @param string|null $notifications Body param: Who is notified about this profile's events: ORGANIZATION, SENDER_PROFILE, or
     * ORGANIZATION_AND_SENDER_PROFILE. Cannot be cleared — a supplied value must be one of those.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string|null $shortName Body param: SMS sender ID. After trimming, use 3–11 ASCII letters, digits or spaces with at least one letter.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?string $description = null,
        ?string $name = null,
        ?string $notifications = null,
        ?bool $sandbox = null,
        ?string $shortName = null,
        ?string $idempotencyKey = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfSenderProfile;

    /**
     * @api
     *
     * @param int $page page number, 1-indexed
     * @param int $pageSize Profiles per page. Between 1 and 100.
     * @param RequestOpts|null $requestOptions
     *
     * @return SenderProfilesPage<SenderProfile>
     *
     * @throws APIException
     */
    public function list(
        ?int $page = null,
        ?int $pageSize = null,
        RequestOptions|array|null $requestOptions = null,
    ): SenderProfilesPage;

    /**
     * @api
     *
     * @param string $id identifier of the profile
     * @param bool $sandbox Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        ?bool $sandbox = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
