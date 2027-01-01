<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\WebhooksRawContract;
use SentDm\WebhookEventsPage;
use SentDm\Webhooks\APIResponseOfWebhookEventTypesList;
use SentDm\Webhooks\APIResponseOfWebhookSecret;
use SentDm\Webhooks\APIResponseOfWebhookTest;
use SentDm\Webhooks\APIResponseWebhook;
use SentDm\Webhooks\WebhookCreateParams;
use SentDm\Webhooks\WebhookDeleteParams;
use SentDm\Webhooks\WebhookDelivery;
use SentDm\Webhooks\WebhookListEventsParams;
use SentDm\Webhooks\WebhookListEventTypesParams;
use SentDm\Webhooks\WebhookListParams;
use SentDm\Webhooks\WebhookResponse;
use SentDm\Webhooks\WebhookRetrieveParams;
use SentDm\Webhooks\WebhookRotateSecretParams;
use SentDm\Webhooks\WebhookSenderProfileConfig;
use SentDm\Webhooks\WebhookTestParams;
use SentDm\Webhooks\WebhookToggleStatusParams;
use SentDm\Webhooks\WebhookUpdateParams;
use SentDm\WebhooksPage;

/**
 * Delivery reports and inbound messages, pushed to you.
 *
 * Subscribe an endpoint to the event types you care about — `GET /v3/webhooks/event-types` lists them — and we POST each one as it happens, retrying on failure. Polling `GET /v3/messages/{id}` works and does not scale.
 *
 * **Verify the signature.** Every delivery is signed with your endpoint's secret; an unverified endpoint is one anybody can post to. `rotate-secret` replaces it, `test` sends a specimen event, and `GET /v3/webhooks/{id}/events` shows what we tried to deliver and what your endpoint answered — which is the first place to look when something appears to be missing.
 *
 * @phpstan-import-type WebhookSenderProfileConfigShape from \SentDm\Webhooks\WebhookSenderProfileConfig
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class WebhooksRawService implements WebhooksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new webhook endpoint for the authenticated customer. Deliveries are signed with the webhook-id, webhook-timestamp and webhook-signature headers and retried on a fixed schedule. sender_profile, retry_count and timeout_seconds are accepted and ignored; an organization's webhook reaches its sender profiles through is_inheritable.
     *
     * @param array{
     *   agentID?: string|null,
     *   displayName?: string,
     *   endpointURL?: string,
     *   eventFilters?: array<string,list<string>>|null,
     *   eventTypes?: list<string>,
     *   isInheritable?: bool,
     *   retryCount?: int,
     *   sandbox?: bool,
     *   senderProfile?: WebhookSenderProfileConfig|WebhookSenderProfileConfigShape|null,
     *   timeoutSeconds?: int,
     *   webhookVersion?: int|null,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|WebhookCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseWebhook>
     *
     * @throws APIException
     */
    public function create(
        array|WebhookCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v3/webhooks',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseWebhook::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a single webhook by ID for the authenticated customer.
     *
     * @param array{xProfileID?: string}|WebhookRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseWebhook>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        array|WebhookRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/webhooks/%1$s', $id],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseWebhook::class,
        );
    }

    /**
     * @api
     *
     * Updates an existing webhook for the authenticated customer. sender_profile, retry_count and timeout_seconds are accepted and ignored: a webhook reaches sender profiles through is_inheritable, and deliveries are retried on a fixed schedule.
     *
     * @param string $id Path param
     * @param array{
     *   displayName?: string,
     *   endpointURL?: string,
     *   eventFilters?: array<string,list<string>>|null,
     *   eventTypes?: list<string>,
     *   isInheritable?: bool|null,
     *   retryCount?: int,
     *   sandbox?: bool,
     *   senderProfile?: WebhookSenderProfileConfig|WebhookSenderProfileConfigShape|null,
     *   timeoutSeconds?: int,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|WebhookUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseWebhook>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|WebhookUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['v3/webhooks/%1$s', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseWebhook::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a paginated list of webhooks for the authenticated customer.
     *
     * @param array{
     *   agentID?: string|null,
     *   createdByAgentID?: string|null,
     *   isActive?: bool|null,
     *   page?: int,
     *   pageSize?: int,
     *   search?: string|null,
     *   xProfileID?: string,
     * }|WebhookListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhooksPage<WebhookResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|WebhookListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            ['agentID', 'createdByAgentID', 'isActive', 'page', 'pageSize', 'search']
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/webhooks',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'agentID' => 'agent_id',
                    'createdByAgentID' => 'created_by_agent_id',
                    'isActive' => 'is_active',
                    'pageSize' => 'page_size',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: WebhookResponse::class,
            page: WebhooksPage::class,
        );
    }

    /**
     * @api
     *
     * Deletes a webhook you own. Omit the body for a live deletion. Set `sandbox: true` in an application/json body or use `?sandbox=true` to simulate. True in either place prevents deletion and returns 204 with `X-Sandbox: true`. Malformed JSON, unsupported body types and invalid or repeated sandbox query values are refused. Inherited webhooks return 409 CONFLICT_016. Use the owning organization's credentials.
     *
     * @param array{xProfileID?: string}|WebhookDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        array|WebhookDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v3/webhooks/%1$s', $id],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Retrieves all available webhook event types that can be subscribed to.
     *
     * @param array{xProfileID?: string}|WebhookListEventTypesParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfWebhookEventTypesList>
     *
     * @throws APIException
     */
    public function listEventTypes(
        array|WebhookListEventTypesParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookListEventTypesParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/webhooks/event-types',
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfWebhookEventTypesList::class,
        );
    }

    /**
     * @api
     *
     * Pages through a window of up to 1,000 delivery events. Totals and `has_more` refer to that window. `event_data` can be null if the payload is no longer available. For an inheritable webhook, the organization can distinguish profiles by `payload.account_id`. Each profile sees only its own events.
     *
     * @param string $id Path param
     * @param array{
     *   page?: int, pageSize?: int, search?: string|null, xProfileID?: string
     * }|WebhookListEventsParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<WebhookEventsPage<WebhookDelivery>>
     *
     * @throws APIException
     */
    public function listEvents(
        string $id,
        array|WebhookListEventsParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookListEventsParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['page', 'pageSize', 'search']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/webhooks/%1$s/events', $id],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['pageSize' => 'page_size']
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: WebhookDelivery::class,
            page: WebhookEventsPage::class,
        );
    }

    /**
     * @api
     *
     * Generates a new signing secret for a webhook you own. Update your receiver promptly and allow both secrets during the transition. Inherited webhooks return 409 CONFLICT_016. Use the owning organization's credentials.
     *
     * @param string $id Path param
     * @param array{
     *   sandbox?: bool, idempotencyKey?: string, xProfileID?: string
     * }|WebhookRotateSecretParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfWebhookSecret>
     *
     * @throws APIException
     */
    public function rotateSecret(
        string $id,
        array|WebhookRotateSecretParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookRotateSecretParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v3/webhooks/%1$s/rotate-secret', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfWebhookSecret::class,
        );
    }

    /**
     * @api
     *
     * Sends a test event to the specified webhook endpoint to verify connectivity. A version 1 webhook is tested at once and the answer says whether it was delivered; a version 2 webhook's test is queued and delivered right after, and the answer says it was queued.
     *
     * @param string $id Path param
     * @param array{
     *   eventType?: string,
     *   sandbox?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|WebhookTestParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfWebhookTest>
     *
     * @throws APIException
     */
    public function test(
        string $id,
        array|WebhookTestParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookTestParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v3/webhooks/%1$s/test', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfWebhookTest::class,
        );
    }

    /**
     * @api
     *
     * Activates or deactivates a webhook you own. Inherited webhooks return 409 CONFLICT_016. Use the owning organization's credentials.
     *
     * @param string $id Path param
     * @param array{
     *   isActive?: bool, sandbox?: bool, idempotencyKey?: string, xProfileID?: string
     * }|WebhookToggleStatusParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseWebhook>
     *
     * @throws APIException
     */
    public function toggleStatus(
        string $id,
        array|WebhookToggleStatusParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WebhookToggleStatusParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v3/webhooks/%1$s/toggle-status', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseWebhook::class,
        );
    }
}
