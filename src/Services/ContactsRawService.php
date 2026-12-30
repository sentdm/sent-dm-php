<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Contacts\APIResponseOfContact;
use SentDm\Contacts\APIResponseOfContactMessageSummary;
use SentDm\Contacts\ContactCreateParams;
use SentDm\Contacts\ContactDeleteParams;
use SentDm\Contacts\ContactListParams;
use SentDm\Contacts\ContactResponse;
use SentDm\Contacts\ContactRetrieveMessageSummaryParams;
use SentDm\Contacts\ContactRetrieveParams;
use SentDm\Contacts\ContactUpdateParams;
use SentDm\ContactsPage;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\ContactsRawContract;

/**
 * The people you message, and their channel identities.
 *
 * A contact holds one identity per channel — a phone number, a WhatsApp number — so routing can choose between them for the same person. Opt-out is recorded against the contact and honoured on every send, whichever channel it came through.
 *
 * `GET /v3/contacts/{id}/message-summary` is the per-contact view of what you have sent and what happened to it.
 *
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class ContactsRawService implements ContactsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new contact by phone number and associates it with the authenticated customer.
     *
     * @param array{
     *   phoneNumber: string,
     *   sandbox?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|ContactCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfContact>
     *
     * @throws APIException
     */
    public function create(
        array|ContactCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v3/contacts',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfContact::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a specific contact by their unique identifier. Returns detailed contact information including phone formats, available channels, and opt-out status.
     *
     * @param string $id Contact ID from route parameter
     * @param array{xProfileID?: string}|ContactRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfContact>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        array|ContactRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/contacts/%1$s', $id],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfContact::class,
        );
    }

    /**
     * @api
     *
     * Updates a contact's default channel and/or opt-out status.
     *
     * @param string $id Path param: Contact ID from route parameter
     * @param array{
     *   defaultChannel?: string|null,
     *   optOut?: bool|null,
     *   sandbox?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|ContactUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfContact>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|ContactUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v3/contacts/%1$s', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfContact::class,
        );
    }

    /**
     * @api
     *
     * Lists contacts by search term, channel and the agent that created them. A nonblank `phone` selects a single contact instead, bypassing those filters and paging. An unmatched phone returns 404.
     *
     * @param array{
     *   channel?: string|null,
     *   createdByAgentID?: string|null,
     *   page?: int,
     *   pageSize?: int,
     *   phone?: string|null,
     *   search?: string|null,
     *   xProfileID?: string,
     * }|ContactListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ContactsPage<ContactResponse>>
     *
     * @throws APIException
     */
    public function list(
        array|ContactListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            ['channel', 'createdByAgentID', 'page', 'pageSize', 'phone', 'search']
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/contacts',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdByAgentID' => 'created_by_agent_id', 'pageSize' => 'page_size',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: ContactResponse::class,
            page: ContactsPage::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** Use `PATCH /v3/contacts/{id}` with `{"opt_out": true}` instead, and expect this to be removed in a future release. It still behaves exactly as before, so nothing needs to change today.
     *
     * Opting out stops sends while keeping the contact visible. Deletion removes the association. Sent retains opt-out history and restores the opt-out when the contact is added again.
     *
     * Dissociates a contact from the authenticated customer.
     *
     * @param string $id Path param: Contact ID from route parameter
     * @param array{sandbox?: bool, xProfileID?: string}|ContactDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        array|ContactDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['xProfileID' => 'x-profile-id'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v3/contacts/%1$s', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: null,
        );
    }

    /**
     * @api
     *
     * Returns counts, time bounds and channels. Per-channel percentages exclude FILTERED, BLOCKED, SCHEDULED and CANCELLED from the denominator; counts and channels include them. Success: SENT, DELIVERED or READ outbound, RECEIVED inbound. Failure: FAILED.
     *
     * @param array{xProfileID?: string}|ContactRetrieveMessageSummaryParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfContactMessageSummary>
     *
     * @throws APIException
     */
    public function retrieveMessageSummary(
        string $contactID,
        array|ContactRetrieveMessageSummaryParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ContactRetrieveMessageSummaryParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/contacts/%1$s/message-summary', $contactID],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfContactMessageSummary::class,
        );
    }
}
