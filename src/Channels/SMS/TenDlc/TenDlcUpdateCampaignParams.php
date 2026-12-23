<?php

declare(strict_types=1);

namespace SentDm\Channels\SMS\TenDlc;

use SentDm\Channels\SMS\TenDlc\TenDlcUpdateCampaignParams\Body;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Changes **one campaign of your own** on the US `TEN_DLC` market, named by its `id` in the market's `compliance.campaigns`.
 *
 * ## What to send
 *
 * The fields to change, at the top level of the body, under their keys (`description`, `message_flow`, `use_cases`, `help_message`, …). A field you leave out keeps its value, and a rejected one is keyed by its name. `id` and `"inherit": false` are ignored, so an entry of `campaigns` can be sent as read; `"inherit": true` is `400`, because this call changes a campaign's fields, not whose campaign you run on. The campaign only: add numbers with `POST /v3/channels/sms/US/TEN_DLC/numbers`, and change the brand or documents with `PATCH /v3/channels/sms/US/TEN_DLC`.
 *
 * ## When it can be changed
 *
 * Until it is filed with The Campaign Registry, and again when we ask you to correct it. That correction sends it back for review. A filed campaign is otherwise `409`, and so is a change between low and high volume once it is registered. A campaign you run on from your organization is `409` too: it is the organization's to change. So is one out of service: expired, deactivated or released.
 *
 * Returns **the market**, in the shape `GET /v3/channels/sms/US/TEN_DLC` returns.
 *
 * @see SentDm\Services\Channels\SMS\TenDlcService::updateCampaign()
 *
 * @phpstan-import-type BodyShape from \SentDm\Channels\SMS\TenDlc\TenDlcUpdateCampaignParams\Body
 *
 * @phpstan-type TenDlcUpdateCampaignParamsShape = array{
 *   body: Body|BodyShape, idempotencyKey?: string|null, xProfileID?: string|null
 * }
 */
final class TenDlcUpdateCampaignParams implements BaseModel
{
    /** @use SdkModel<TenDlcUpdateCampaignParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The fields to change, at the top level. Partial: a field left out keeps its value.
     */
    #[Required]
    public Body $body;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new TenDlcUpdateCampaignParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TenDlcUpdateCampaignParams::with(body: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TenDlcUpdateCampaignParams)->withBody(...)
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
        ?string $idempotencyKey = null,
        ?string $xProfileID = null
    ): self {
        $self = new self;

        $self['body'] = $body;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * The fields to change, at the top level. Partial: a field left out keeps its value.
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
