<?php

declare(strict_types=1);

namespace SentDm\Channels\SMS\TenDlc;

use SentDm\Channels\SMS\TenDlc\TenDlcAddCampaignParams\Body;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Registers **a new campaign** on the US `TEN_DLC` market you already hold — the one market that registers campaigns. Use it when you want numbers for a different use case than the market's existing campaign covers. The campaign is filed under the brand the market files under — your organization's when you inherit its identity.
 *
 * ## What to send
 *
 * The new campaign's fields, at the top level of the body: use cases, consent narrative, volume, sample messages and keywords, under their keys (`description`, `message_flow`, `use_cases`, `volume`, …). It has to be complete. A rejected field is keyed by its name (`description`). `id` and `inherit` are ignored, so an entry of `campaigns` can be sent as read.
 *
 * The identity is the market's and is not sent here. A market whose identity has no registration yet, or one not yet submitted for review, is `400`.
 *
 * ## What happens
 *
 * The campaign is recorded and goes for review; it is not filed with The Campaign Registry by this call. **It comes without numbers**: send its `id` from `compliance.campaigns` to `POST /v3/channels/sms/{country}/{type}/numbers` to give it some. **The campaign you already have, and its numbers, are not touched** — including a campaign you run on from your organization.
 *
 * **Each accepted creation adds a new campaign**, charged on submission. Reuse an `Idempotency-Key` to replay a stored success. If the outcome is unclear, check the market before retrying.
 *
 * To change a campaign, use `PATCH /v3/channels/sms/US/TEN_DLC/campaigns/{campaignId}`; `PATCH /v3/channels/sms/US/TEN_DLC` changes the brand and documents only, and refuses a campaign or numbers (`400`).
 *
 * Returns **the market**, in the shape `GET /v3/channels/sms/US/TEN_DLC` returns, with `202`.
 *
 * @see SentDm\Services\Channels\SMS\TenDlcService::addCampaign()
 *
 * @phpstan-import-type BodyShape from \SentDm\Channels\SMS\TenDlc\TenDlcAddCampaignParams\Body
 *
 * @phpstan-type TenDlcAddCampaignParamsShape = array{
 *   body: Body|BodyShape, idempotencyKey: string, xProfileID?: string|null
 * }
 */
final class TenDlcAddCampaignParams implements BaseModel
{
    /** @use SdkModel<TenDlcAddCampaignParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The campaign's fields, at the top level. Reuse an `Idempotency-Key` on identical retries to replay a stored success.
     */
    #[Required]
    public Body $body;

    #[Required]
    public string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new TenDlcAddCampaignParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TenDlcAddCampaignParams::with(body: ..., idempotencyKey: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TenDlcAddCampaignParams)->withBody(...)->withIdempotencyKey(...)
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
     * @param Body|BodyShape $body
     */
    public static function with(
        Body|array $body,
        string $idempotencyKey,
        ?string $xProfileID = null
    ): self {
        $self = new self;

        $self['body'] = $body;
        $self['idempotencyKey'] = $idempotencyKey;

        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * The campaign's fields, at the top level. Reuse an `Idempotency-Key` on identical retries to replay a stored success.
     *
     * @param Body|BodyShape $body
     */
    public function withBody(Body|array $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
