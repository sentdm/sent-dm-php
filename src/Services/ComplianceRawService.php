<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Compliance\APIResponseOfComplianceRequirements;
use SentDm\Compliance\ComplianceRetrieveRequirementsParams;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\ComplianceRawContract;

/**
 * What a market demands, before you have it.
 *
 * Requirements vary enormously and change without notice. US `TEN_DLC` registers a brand and a campaign with The Campaign Registry and asks a substantial set of questions; an alphanumeric sender pre-registers with documents in one country and needs nothing in another.
 *
 * This is the authoritative answer for whichever market you ask about, and it is generated from the same declaration that validates the calls themselves — so it cannot drift from what is actually enforced. The response includes the request body to send, with every key that market wants already present and blank.
 *
 * What you supplied, as opposed to what is asked of you, is reported on the market under **Channels**.
 *
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class ComplianceRawService implements ComplianceRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** Use `GET /v3/channels/{channel}/{country}/compliance` instead, and expect this to be removed in a future release. It answers exactly as before, so nothing needs to change today.
     *
     * Returns the requirements for a channel, country and sender type. Use `setup[]` to build the request and fill in the required values before sending it.
     *
     * ## Channel
     *
     * Only `sms` (the default) has published requirements here. Recognized alternatives including `mms`, `whatsapp` and `rcs` return 501. An unknown nonblank country can return 200 with an empty list and `required: false`. That result does not establish market availability.
     *
     * `type` is an SMS sender type, and SMS is the only channel whose senders have one.
     *
     * Requirements vary enormously. US `TEN_DLC` registers a brand and a campaign with The Campaign Registry and asks for a substantial set of values. An alphanumeric sender in one country pre-registers with supporting documents; in another it needs nothing at all. This is the authoritative answer for whichever market you are asking about, and it is the same declaration used to validate the calls themselves — so it can never drift from what is actually enforced.
     *
     * ## `setup[]` — what to do
     *
     * `POST /v3/channels/sms` adds a market. For US 10DLC, supply the brand in `compliance.brand` and optionally a campaign in `compliance.campaign`.
     *
     * Use `PATCH /v3/channels/sms/{country}/{type}` for brand corrections, answers and documents. To change a campaign you own, use its `id` from `compliance.campaigns` and send the changed fields at the top level of `PATCH /v3/channels/sms/US/TEN_DLC/campaigns/{campaignId}`.
     *
     * Each step's `body` starts with blank values. `attachments[]` lists files to send as multipart, each under the field name given — a file cannot be a JSON value, so documents are never listed in the `compliance` object.
     *
     * Every step is a call for whoever holds the key. To set a **sender profile** up instead, send the same requests with the `x-profile-id` header naming it; there is no separate path.
     *
     * ## `requirements[]` — what each value means
     *
     * Each entry names a key for the `compliance` object, its value type, and whether it is required. `required_when` marks values needed only in certain cases — evaluate it against your own payload, e.g. `brand.entity_type == PUBLIC_PROFIT`. `options` lists accepted values where the market constrains them, and `label` is suitable for rendering a form field.
     *
     * Values Sent supplies on your behalf are never listed: correlation ids, environment flags, carrier elections, and booleans derivable from what you already send.
     *
     * ## When nothing is required
     *
     * `required` is `false` and `requirements` is empty, and the single `setup` step carries no `compliance` array at all. A `sender_id_pattern` may still be present — many markets constrain the sender string without registering anything.
     *
     * @param array{
     *   channel?: string|null,
     *   country?: string|null,
     *   type?: string|null,
     *   xProfileID?: string,
     * }|ComplianceRetrieveRequirementsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfComplianceRequirements>
     *
     * @throws APIException
     */
    public function retrieveRequirements(
        array|ComplianceRetrieveRequirementsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ComplianceRetrieveRequirementsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['channel', 'country', 'type']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/compliance/requirements',
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfComplianceRequirements::class,
        );
    }
}
