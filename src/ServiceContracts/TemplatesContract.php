<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts;

use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;
use SentDm\Templates\APIResponseTemplate;
use SentDm\Templates\StlDocument;
use SentDm\Templates\TemplateDefinition;
use SentDm\Templates\TemplateListItem;
use SentDm\TemplatesPage;

/**
 * @phpstan-import-type AnyTemplateDefinitionShape from \SentDm\Templates\AnyTemplateDefinition
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface TemplatesContract
{
    /**
     * @api
     *
     * @param bool $autoCreateForSp Body param: Create this template automatically on every sender profile of the organization, now and in future
     * (default: false). Accepted only from an organization that has been enabled for it, and only at
     * creation — it cannot be changed afterwards.
     * @param string|null $autoReplyAction Body param: Makes this template an auto-reply: the category of keyword it answers. `OPT_OUT` (STOP), `OPT_IN` (START), `HELP`,
     * or `OTHER` for keywords of your own. Leave it out for an ordinary template, which never answers a keyword.
     * Set at creation only. An auto-reply is written as a legacy `definition`, not an STL document,
     * and its text cannot use variables: a keyword supplies no values.
     * @param string|null $autoReplyChannel Body param: Where the auto-reply applies: `sms`, `whatsapp` or `rcs`. Left out, it answers on the whole account.
     * Set at creation only. Only with `auto_reply_action`.
     * @param list<string>|null $autoReplyKeywords Body param: The words that trigger the auto-reply (for example `["HOURS", "OPEN"]`), matched on the whole message in any case.
     * Required unless `auto_reply_channel` is given with `OPT_OUT`, `OPT_IN` or `HELP`, which then default to their standard
     * words. On the whole account those standard words belong to Sent's default replies, which are added first when the
     * account has none yet: edit the default with `PUT /v3/templates/{id}` to change what it says, or give words of your own here. Letters, digits,
     * spaces, hyphens and underscores, up to 50 characters each and 500 together. Only with `auto_reply_action`.
     * @param string|null $autoReplyNumberType Body param: Narrows an `sms` auto-reply to one type of number: `SHORT_CODE`, `SHORT_CODE_SHARED`,
     * `TOLL_FREE`, `TEN_DLC`, `LOCAL`, `NATIONAL` or `MOBILE`.
     * Only with `auto_reply_channel` `sms`.
     * @param string|null $autoReplySender Body param: Narrows an `sms` auto-reply to one number or short code the account holds (for example `+15550100200`).
     * Only with `auto_reply_channel` `sms`.
     * @param string|null $category body param: Template category: MARKETING, UTILITY, AUTHENTICATION (optional, auto-detected if not provided; an auto-reply is UTILITY) When nonblank, use MARKETING, UTILITY or AUTHENTICATION
     * @param array<string,mixed>|null $channelDefinitions Body param: STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). Only with an STL definition; a null value gives that channel nothing of its own.
     * @param string|null $creationSource body param: Reserved after trimming, ignoring case: from-org-template, from-inherited-template, from-agent and from-mcp
     * @param AnyTemplateDefinitionShape $definition body param: What a template sends: a legacy definition, or an STL document (an object with `stlVersion`)
     * @param string|null $language Body param: Template language code (e.g., en_US) (optional, auto-detected if not provided)
     * @param string|null $name Body param: Template display name (optional). When omitted or blank, a name is generated from the template's
     * content, and an auto-reply is called `Auto-Reply (ACTION)`, for example `Auto-Reply (HELP)`. It can be changed afterwards with PUT /v3/templates/{id}. Up to 255 characters after trimming.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param bool $submitForReview Body param: Whether to submit the template for review after creation (default: false)
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        ?bool $autoCreateForSp = null,
        ?string $autoReplyAction = null,
        ?string $autoReplyChannel = null,
        ?array $autoReplyKeywords = null,
        ?string $autoReplyNumberType = null,
        ?string $autoReplySender = null,
        ?string $category = null,
        ?array $channelDefinitions = null,
        ?string $creationSource = null,
        TemplateDefinition|array|StlDocument|null $definition = null,
        ?string $language = null,
        ?string $name = null,
        ?bool $sandbox = null,
        ?bool $submitForReview = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseTemplate;

    /**
     * @api
     *
     * @param string $id Path param: Template ID from route parameter
     * @param int|null $version Query param: The one version to return in versions, a number from 1. Without it, the latest version and each older one a
     * channel still needs. A legacy template has version 1 only.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        ?int $version = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseTemplate;

    /**
     * @api
     *
     * @param string $id Path param: Template ID from route parameter
     * @param string|null $category body param: Template category: MARKETING, UTILITY, AUTHENTICATION When nonblank, use MARKETING, UTILITY or AUTHENTICATION
     * @param array<string,mixed>|null $channelDefinitions Body param: STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). STL templates only; a null value takes that channel's own document away.
     * @param AnyTemplateDefinitionShape|null $definition body param: What a template sends: a legacy definition, or an STL document (an object with `stlVersion`)
     * @param string|null $language Body param: Template language code (e.g., en_US)
     * @param string|null $name Body param: Display name. Legacy templates reserve the sent_ prefix, ignoring leading whitespace and case.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param bool $submitForReview Body param: Whether to submit the template for review after updating (default: false)
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $id,
        ?string $category = null,
        ?array $channelDefinitions = null,
        TemplateDefinition|array|StlDocument|null $definition = null,
        ?string $language = null,
        ?string $name = null,
        ?bool $sandbox = null,
        ?bool $submitForReview = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseTemplate;

    /**
     * @api
     *
     * @param string|null $category Query param: Optional category filter: MARKETING, UTILITY, AUTHENTICATION
     * @param string|null $createdByAgentID query param: Optional creator filter: an agent id lists the templates that agent created; `none` lists the templates no agent
     * created, which every agent of the account can use
     * @param bool|null $isWelcomePlayground Query param: Accepted and ignored. It used to filter on the welcome-playground marker inside a template's LOB
     * details; that filter is gone and nothing reads this value, so sending it neither narrows nor
     * widens the result. Retained only so a client still passing is_welcome_playground keeps
     * binding instead of the request shape changing under it.
     * @param int $page Query param: Page number (1-indexed)
     * @param int $pageSize Query param: Number of items per page
     * @param string|null $search Query param: Optional search term for filtering templates
     * @param string|null $status Query param: Optional status filter: APPROVED, PENDING, REJECTED
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @return TemplatesPage<TemplateListItem>
     *
     * @throws APIException
     */
    public function list(
        ?string $category = null,
        ?string $createdByAgentID = null,
        ?bool $isWelcomePlayground = null,
        ?int $page = null,
        ?int $pageSize = null,
        ?string $search = null,
        ?string $status = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): TemplatesPage;

    /**
     * @api
     *
     * @param string $id Path param: Template ID from route parameter
     * @param bool|null $deleteFromMeta Body param: Whether to also delete the template from WhatsApp/Meta (optional, defaults to false)
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $id,
        ?bool $deleteFromMeta = null,
        ?bool $sandbox = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
