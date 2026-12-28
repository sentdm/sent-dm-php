<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\TemplatesRawContract;
use SentDm\Templates\APIResponseTemplate;
use SentDm\Templates\TemplateCreateParams;
use SentDm\Templates\TemplateDeleteParams;
use SentDm\Templates\TemplateListItem;
use SentDm\Templates\TemplateListParams;
use SentDm\Templates\TemplateRetrieveParams;
use SentDm\Templates\TemplateUpdateParams;
use SentDm\TemplatesPage;

/**
 * Reusable message bodies with named variables.
 *
 * A template is substituted at send time from the values you pass, so the copy lives here rather than in your application. WhatsApp templates additionally need Meta's approval before they can be sent, and a template's channel status reports where that stands — an approved SMS template and an unapproved WhatsApp one are the same template in two states.
 *
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\TemplateCreateParams\Definition
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\TemplateUpdateParams\Definition as DefinitionShape1
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class TemplatesRawService implements TemplatesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a new message template with header, body, footer, and buttons. The template can be submitted for review immediately or saved as draft for later submission. `name` is optional: when omitted or blank, a name is generated from the template's content. It can be changed afterwards with `PUT /v3/templates/{id}`. `definition` is either a legacy definition or an STL document (an object with `stlVersion`, see stl.schema.json). An STL template left without `name` or `language` (or with `language` set to `AUTO`) gets them from its text, and one left without `category` gets one too; its optional `channel_definitions` gives channels STL documents of their own (for example `sms`), and `submit_for_review` submits it. It answers `content_format: content` with the STL under `pending` until a version is approved. An STL template's `language` can be changed with `PUT /v3/templates/{id}`; WhatsApp takes it with the next version submitted. An STL document that is not valid answers 400 VALIDATION_001 with `details` keyed by the path inside it (for example `definition.buttons.0.url`, or `channel_definitions.sms.body` for a channel's own).
     *
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`). A request whose `definition` is a legacy one is answered with the headers `Deprecation: true` and `Link: <https://sent.dm/stl/1.0/stl.schema.json>; rel="successor-version"`.
     *
     * @param array{
     *   autoCreateForSp?: bool,
     *   category?: string|null,
     *   channelDefinitions?: array<string,mixed>|null,
     *   creationSource?: string|null,
     *   definition?: DefinitionShape,
     *   language?: string|null,
     *   name?: string|null,
     *   sandbox?: bool,
     *   submitForReview?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|TemplateCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseTemplate>
     *
     * @throws APIException
     */
    public function create(
        array|TemplateCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v3/templates',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseTemplate::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a specific template by its ID. `status` and `definition` describe what the template sends now; for a template written as content (STL, `content_format: content`), `definition` is the STL document, null until a version is approved. `versions` lists the latest version and each older one a channel still needs, newest first, with its content and its review on each channel: `live` says which version a channel sends. An edit not submitted yet is listed as `DRAFT`. The `version` query parameter returns that version alone in `versions` (404 when the template has no such version, 400 for a number below 1). A legacy template keeps no earlier versions and lists the current one as version 1. Example: `"definition": { "stlVersion": "1.0", "body": "Your order shipped" }`.
     *
     * @param string $id Path param: Template ID from route parameter
     * @param array{
     *   version?: int|null, xProfileID?: string
     * }|TemplateRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseTemplate>
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        array|TemplateRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['version']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/templates/%1$s', $id],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseTemplate::class,
        );
    }

    /**
     * @api
     *
     * Updates an existing template's name, category, language, definition, or submits it for review. While a legacy template is in review (status PENDING, or any channel awaiting a verdict) its definition, category and language are frozen and a resubmission is refused — those requests answer 409 CONFLICT_006. The display name stays editable throughout.
     *
     * A legacy template's `definition`, `category` and `language` are editable only from status DRAFT, REJECTED or APPROVED. An edit to any of them on a legacy template in another state (PAUSED, DISABLED or REVOKED) is refused with 400 VALIDATION_001 and the detail "Template (except display name) cannot be updated unless it is in draft or rejected status"; `name` stays editable in every state. `submit_for_review` on a PAUSED, DISABLED or REVOKED template is accepted and answers 200, but opens no review and does not move the status — only the reviewer can reinstate it.
     *
     * For legacy templates, save edits first and request review separately. `submit_for_review: true` submits the stored version and can return 200 without applying other edits. Changes to approved content take effect immediately. Channels in re-review stop sending until approved again. A requested AUTHENTICATION category becomes UTILITY when the new or retained definition has a header.
     *
     * Protected onboarding templates can return 400 BUSINESS_030. Legacy display names reserve the `sent_` prefix.
     *
     * None of those status rules applies to an STL template: its draft is editable in any state, also while a version is in review, and what it sends changes only once a submitted version is approved.
     *
     * An STL template (`content_format: content`) takes `definition` as an STL document (an object with `stlVersion`, see stl.schema.json), and `channel_definitions` for channels with a document of their own (for example `rcs`; a null value takes it away). Either replaces the draft; `submit_for_review` then submits it as the next version, or answers the version already submitted when nothing changed. An STL document that is not valid answers 400 VALIDATION_001 with `details` keyed by the path inside it (for example `definition.buttons.0.url`, or `channel_definitions.rcs.body`). A document that fails that schema check writes nothing; a submit refused for readiness keeps the draft just saved (and `name`, `category` and `language`). An STL template's `language` can change at any time. WhatsApp takes it with the next submit, also when the content is unchanged, and keeps sending the approved version in its own language until WhatsApp approves the new one. An STL `definition` or `channel_definitions` on a legacy template answers 400 VALIDATION_001, and a legacy `definition` on an STL template answers 409 CONFLICT_026.
     *
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`). A request whose `definition` is a legacy one is answered with the headers `Deprecation: true` and `Link: <https://sent.dm/stl/1.0/stl.schema.json>; rel="successor-version"`.
     *
     * @param string $id Path param: Template ID from route parameter
     * @param array{
     *   category?: string|null,
     *   channelDefinitions?: array<string,mixed>|null,
     *   definition?: DefinitionShape1|null,
     *   language?: string|null,
     *   name?: string|null,
     *   sandbox?: bool,
     *   submitForReview?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|TemplateUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseTemplate>
     *
     * @throws APIException
     */
    public function update(
        string $id,
        array|TemplateUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'put',
            path: ['v3/templates/%1$s', $id],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseTemplate::class,
        );
    }

    /**
     * @api
     *
     * Retrieves a paginated list of message templates for the authenticated customer. Supports filtering by status, category, and search term. Each template's `channel_statuses` says where it stands on each channel it was submitted for; `definition` is what the template sends now, null for a template written as content (STL) until a version is approved. `GET /v3/templates/{id}` has its versions and their content.
     *
     * @param array{
     *   category?: string|null,
     *   isWelcomePlayground?: bool|null,
     *   page?: int,
     *   pageSize?: int,
     *   search?: string|null,
     *   status?: string|null,
     *   xProfileID?: string,
     * }|TemplateListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TemplatesPage<TemplateListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|TemplateListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'category',
                'isWelcomePlayground',
                'page',
                'pageSize',
                'search',
                'status',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/templates',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'isWelcomePlayground' => 'is_welcome_playground',
                    'pageSize' => 'page_size',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: TemplateListItem::class,
            page: TemplatesPage::class,
        );
    }

    /**
     * @api
     *
     * Soft-deletes a template and can remove its automatic profile copies. Protected onboarding and required auto-reply templates return 400 BUSINESS_030. `delete_from_meta: true` requests best-effort Meta cleanup, skipped for non-imported drafts and previously deleted templates. An STL template's Meta templates (one for each version registered with Meta) are deleted only with `delete_from_meta: true`; one another template still sends with (an account sharing the WhatsApp Business Account), or one Meta fails to delete, is left at Meta. A 204 confirms local deletion only.
     *
     * @param string $id Path param: Template ID from route parameter
     * @param array{
     *   deleteFromMeta?: bool|null, sandbox?: bool, xProfileID?: string
     * }|TemplateDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        array|TemplateDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TemplateDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['xProfileID' => 'x-profile-id'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v3/templates/%1$s', $id],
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
}
