<?php

declare(strict_types=1);

namespace SentDm\Channels\Markets;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Reads one market you send in — its sender, where that sender stands, and everything its compliance holds.
 *
 * ## What `compliance` carries
 *
 * For US 10DLC, `brand` is the registered identity and `campaigns` lists the campaigns filed under it. `inherit` tells you whether each belongs to your organization. The legacy `campaign` field shows only one campaign and has no `id`.
 *
 * `compliance.brand.vetting` is the brand's external vetting at The Campaign Registry, read-only: `score` (0-100, the figure US carriers set 10DLC throughput by), `status` (`PENDING`, `UNSCORE`, `ACTIVE`, `FAILED` or `EXPIRED`; carriers read the score of an `ACTIVE` vet only), `vetted_at` and `expires_at`. It is `null` while no vetting record is held for the brand, and `score` is `null` for a vet that has none yet. A profile on your organization's brand reads your organization's vetting.
 *
 * Markets without a registration regime omit the brand and campaign fields. Check `documents` for uploaded files.
 *
 * In any market, your answers to the fields its requirements list (`GET /v3/channels/{channel}/{country}/compliance`) sit directly under `compliance`, each by the field's key, beside the members above.
 *
 * ## Making corrections
 *
 * Use `PATCH` on this path for brand fields, answers and documents. Omit unchanged fields. For example, to correct a brand's tax ID:
 *
 * ```json
 * { "compliance": { "brand": { "tax_id": "12-3456789" } } }
 * ```
 *
 * The market `PATCH` rejects `compliance.campaign` and `numbers` with `400`. For US 10DLC, choose the `id` of a campaign you own from `compliance.campaigns` and send the changed fields at the top level of `PATCH /v3/channels/sms/US/TEN_DLC/campaigns/{campaignId}`. Once filed, a campaign can be edited only when Sent requests a correction.
 *
 * Use `POST /v3/channels/sms/{country}/{type}/numbers` to add numbers or `PATCH` on that path to replace the request. For US 10DLC, include `campaign_id`.
 *
 * Send `x-profile-id` with an organization key to read one of your profiles' markets.
 *
 * @see SentDm\Services\Channels\MarketsService::retrieve()
 *
 * @phpstan-type MarketRetrieveParamsShape = array{
 *   channel: string, country: string, xProfileID?: string|null
 * }
 */
final class MarketRetrieveParams implements BaseModel
{
    /** @use SdkModel<MarketRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    #[Required]
    public string $channel;

    #[Required]
    public string $country;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new MarketRetrieveParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MarketRetrieveParams::with(channel: ..., country: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MarketRetrieveParams)->withChannel(...)->withCountry(...)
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
        string $channel,
        string $country,
        ?string $xProfileID = null
    ): self {
        $self = new self;

        $self['channel'] = $channel;
        $self['country'] = $country;

        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    public function withChannel(string $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    public function withCountry(string $country): self
    {
        $self = clone $this;
        $self['country'] = $country;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
