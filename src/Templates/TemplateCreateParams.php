<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\MapOf;

/**
 * Creates a new message template with header, body, footer, and buttons. The template can be submitted for review immediately or saved as draft for later submission. `name` is optional: when omitted or blank, a name is generated from the template's content. It can be changed afterwards with `PUT /v3/templates/{id}`. `definition` is either a legacy definition or an STL document (an object with `stlVersion`, see stl.schema.json). An STL template left without `name` or `language` (or with `language` set to `AUTO`) gets them from its text, and one left without `category` gets one too; its optional `channel_definitions` gives channels STL documents of their own (for example `sms`), and `submit_for_review` submits it. It answers `content_format: content` with the STL under `pending` until a version is approved. An STL template's `language` can be changed with `PUT /v3/templates/{id}`; WhatsApp takes it with the next version submitted. An STL document that is not valid answers 400 VALIDATION_001 with `details` keyed by the path inside it (for example `definition.buttons.0.url`, or `channel_definitions.sms.body` for a channel's own). `created_by_agent_id` in the answer is read-only and not a request field: Sent sets it to the deployed agent whose conversation creates the template (or to the agent the Composer is building), and to null for anyone else. It is a label, not a limit: every agent of the account can see and use every template.
 *
 * To create an auto-reply, the fixed answer to a keyword a contact sends, set `auto_reply_action` and give `auto_reply_keywords`. A template created without `auto_reply_action` is an ordinary one: it never answers a keyword, whatever its name or text says, and cannot be turned into an auto-reply afterwards. An auto-reply takes a legacy `definition` only (for example `{"body": {"multiChannel": {"type": "text", "template": "We are open 9 to 5."}}}`), its text cannot use variables, and it is reviewed by Sent on every channel once submitted and answers only when approved. Left without `name` it is called `Auto-Reply (ACTION)`, for example `Auto-Reply (HELP)`, and left without `category` it is `UTILITY`. The advice below to write templates as STL is not for auto-replies yet.
 *
 * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`). A request whose `definition` is a legacy one is answered with the headers `Deprecation: true` and `Link: <https://sent.dm/stl/1.0/stl.schema.json>; rel="successor-version"`.
 *
 * @see SentDm\Services\TemplatesService::create()
 *
 * @phpstan-import-type AnyTemplateDefinitionVariants from \SentDm\Templates\AnyTemplateDefinition
 * @phpstan-import-type AnyTemplateDefinitionShape from \SentDm\Templates\AnyTemplateDefinition
 *
 * @phpstan-type TemplateCreateParamsShape = array{
 *   autoCreateForSp?: bool|null,
 *   autoReplyAction?: string|null,
 *   autoReplyChannel?: string|null,
 *   autoReplyKeywords?: list<string>|null,
 *   autoReplyNumberType?: string|null,
 *   autoReplySender?: string|null,
 *   category?: string|null,
 *   channelDefinitions?: array<string,mixed>|null,
 *   creationSource?: string|null,
 *   definition?: AnyTemplateDefinitionShape|null,
 *   language?: string|null,
 *   name?: string|null,
 *   sandbox?: bool|null,
 *   submitForReview?: bool|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class TemplateCreateParams implements BaseModel
{
    /** @use SdkModel<TemplateCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Create this template automatically on every sender profile of the organization, now and in future
     * (default: false). Accepted only from an organization that has been enabled for it, and only at
     * creation — it cannot be changed afterwards.
     */
    #[Optional('auto_create_for_sp')]
    public ?bool $autoCreateForSp;

    /**
     * Makes this template an auto-reply: the category of keyword it answers. `OPT_OUT` (STOP), `OPT_IN` (START), `HELP`,
     * or `OTHER` for keywords of your own. Leave it out for an ordinary template, which never answers a keyword.
     * Set at creation only. An auto-reply is written as a legacy `definition`, not an STL document,
     * and its text cannot use variables: a keyword supplies no values.
     */
    #[Optional('auto_reply_action', nullable: true)]
    public ?string $autoReplyAction;

    /**
     * Where the auto-reply applies: `sms`, `whatsapp` or `rcs`. Left out, it answers on the whole account.
     * Set at creation only. Only with `auto_reply_action`.
     */
    #[Optional('auto_reply_channel', nullable: true)]
    public ?string $autoReplyChannel;

    /**
     * The words that trigger the auto-reply (for example `["HOURS", "OPEN"]`), matched on the whole message in any case.
     * Required unless `auto_reply_channel` is given with `OPT_OUT`, `OPT_IN` or `HELP`, which then default to their standard
     * words. On the whole account those standard words belong to Sent's default replies, which are added first when the
     * account has none yet: edit the default with `PUT /v3/templates/{id}` to change what it says, or give words of your own here. Letters, digits,
     * spaces, hyphens and underscores, up to 50 characters each and 500 together. Only with `auto_reply_action`.
     *
     * @var list<string>|null $autoReplyKeywords
     */
    #[Optional('auto_reply_keywords', list: 'string', nullable: true)]
    public ?array $autoReplyKeywords;

    /**
     * Narrows an `sms` auto-reply to one type of number: `SHORT_CODE`, `SHORT_CODE_SHARED`,
     * `TOLL_FREE`, `TEN_DLC`, `LOCAL`, `NATIONAL` or `MOBILE`.
     * Only with `auto_reply_channel` `sms`.
     */
    #[Optional('auto_reply_number_type', nullable: true)]
    public ?string $autoReplyNumberType;

    /**
     * Narrows an `sms` auto-reply to one number or short code the account holds (for example `+15550100200`).
     * Only with `auto_reply_channel` `sms`.
     */
    #[Optional('auto_reply_sender', nullable: true)]
    public ?string $autoReplySender;

    /**
     * Template category: MARKETING, UTILITY, AUTHENTICATION (optional, auto-detected if not provided; an auto-reply is UTILITY) When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
     */
    #[Optional(nullable: true)]
    public ?string $category;

    /**
     * STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). Only with an STL definition; a null value gives that channel nothing of its own.
     *
     * @var array<string,mixed>|null $channelDefinitions
     */
    #[Optional(
        'channel_definitions',
        type: new MapOf('mixed', nullable: true),
        nullable: true,
    )]
    public ?array $channelDefinitions;

    /**
     * Reserved after trimming, ignoring case: from-org-template, from-inherited-template, from-agent and from-mcp.
     */
    #[Optional('creation_source', nullable: true)]
    public ?string $creationSource;

    /**
     * What a template sends: a legacy definition, or an STL document (an object with `stlVersion`).
     *
     * @var AnyTemplateDefinitionVariants|null $definition
     */
    #[Optional]
    public TemplateDefinition|StlDocument|null $definition;

    /**
     * Template language code (e.g., en_US) (optional, auto-detected if not provided).
     */
    #[Optional(nullable: true)]
    public ?string $language;

    /**
     * Template display name (optional). When omitted or blank, a name is generated from the template's
     * content, and an auto-reply is called `Auto-Reply (ACTION)`, for example `Auto-Reply (HELP)`. It can be changed afterwards with PUT /v3/templates/{id}. Up to 255 characters after trimming.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * Whether to submit the template for review after creation (default: false).
     */
    #[Optional('submit_for_review')]
    public ?bool $submitForReview;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $autoReplyKeywords
     * @param array<string,mixed>|null $channelDefinitions
     * @param AnyTemplateDefinitionShape|null $definition
     */
    public static function with(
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
    ): self {
        $self = new self;

        null !== $autoCreateForSp && $self['autoCreateForSp'] = $autoCreateForSp;
        null !== $autoReplyAction && $self['autoReplyAction'] = $autoReplyAction;
        null !== $autoReplyChannel && $self['autoReplyChannel'] = $autoReplyChannel;
        null !== $autoReplyKeywords && $self['autoReplyKeywords'] = $autoReplyKeywords;
        null !== $autoReplyNumberType && $self['autoReplyNumberType'] = $autoReplyNumberType;
        null !== $autoReplySender && $self['autoReplySender'] = $autoReplySender;
        null !== $category && $self['category'] = $category;
        null !== $channelDefinitions && $self['channelDefinitions'] = $channelDefinitions;
        null !== $creationSource && $self['creationSource'] = $creationSource;
        null !== $definition && $self['definition'] = $definition;
        null !== $language && $self['language'] = $language;
        null !== $name && $self['name'] = $name;
        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $submitForReview && $self['submitForReview'] = $submitForReview;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * Create this template automatically on every sender profile of the organization, now and in future
     * (default: false). Accepted only from an organization that has been enabled for it, and only at
     * creation — it cannot be changed afterwards.
     */
    public function withAutoCreateForSp(bool $autoCreateForSp): self
    {
        $self = clone $this;
        $self['autoCreateForSp'] = $autoCreateForSp;

        return $self;
    }

    /**
     * Makes this template an auto-reply: the category of keyword it answers. `OPT_OUT` (STOP), `OPT_IN` (START), `HELP`,
     * or `OTHER` for keywords of your own. Leave it out for an ordinary template, which never answers a keyword.
     * Set at creation only. An auto-reply is written as a legacy `definition`, not an STL document,
     * and its text cannot use variables: a keyword supplies no values.
     */
    public function withAutoReplyAction(?string $autoReplyAction): self
    {
        $self = clone $this;
        $self['autoReplyAction'] = $autoReplyAction;

        return $self;
    }

    /**
     * Where the auto-reply applies: `sms`, `whatsapp` or `rcs`. Left out, it answers on the whole account.
     * Set at creation only. Only with `auto_reply_action`.
     */
    public function withAutoReplyChannel(?string $autoReplyChannel): self
    {
        $self = clone $this;
        $self['autoReplyChannel'] = $autoReplyChannel;

        return $self;
    }

    /**
     * The words that trigger the auto-reply (for example `["HOURS", "OPEN"]`), matched on the whole message in any case.
     * Required unless `auto_reply_channel` is given with `OPT_OUT`, `OPT_IN` or `HELP`, which then default to their standard
     * words. On the whole account those standard words belong to Sent's default replies, which are added first when the
     * account has none yet: edit the default with `PUT /v3/templates/{id}` to change what it says, or give words of your own here. Letters, digits,
     * spaces, hyphens and underscores, up to 50 characters each and 500 together. Only with `auto_reply_action`.
     *
     * @param list<string>|null $autoReplyKeywords
     */
    public function withAutoReplyKeywords(?array $autoReplyKeywords): self
    {
        $self = clone $this;
        $self['autoReplyKeywords'] = $autoReplyKeywords;

        return $self;
    }

    /**
     * Narrows an `sms` auto-reply to one type of number: `SHORT_CODE`, `SHORT_CODE_SHARED`,
     * `TOLL_FREE`, `TEN_DLC`, `LOCAL`, `NATIONAL` or `MOBILE`.
     * Only with `auto_reply_channel` `sms`.
     */
    public function withAutoReplyNumberType(?string $autoReplyNumberType): self
    {
        $self = clone $this;
        $self['autoReplyNumberType'] = $autoReplyNumberType;

        return $self;
    }

    /**
     * Narrows an `sms` auto-reply to one number or short code the account holds (for example `+15550100200`).
     * Only with `auto_reply_channel` `sms`.
     */
    public function withAutoReplySender(?string $autoReplySender): self
    {
        $self = clone $this;
        $self['autoReplySender'] = $autoReplySender;

        return $self;
    }

    /**
     * Template category: MARKETING, UTILITY, AUTHENTICATION (optional, auto-detected if not provided; an auto-reply is UTILITY) When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
     */
    public function withCategory(?string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). Only with an STL definition; a null value gives that channel nothing of its own.
     *
     * @param array<string,mixed>|null $channelDefinitions
     */
    public function withChannelDefinitions(?array $channelDefinitions): self
    {
        $self = clone $this;
        $self['channelDefinitions'] = $channelDefinitions;

        return $self;
    }

    /**
     * Reserved after trimming, ignoring case: from-org-template, from-inherited-template, from-agent and from-mcp.
     */
    public function withCreationSource(?string $creationSource): self
    {
        $self = clone $this;
        $self['creationSource'] = $creationSource;

        return $self;
    }

    /**
     * What a template sends: a legacy definition, or an STL document (an object with `stlVersion`).
     *
     * @param AnyTemplateDefinitionShape $definition
     */
    public function withDefinition(
        TemplateDefinition|array|StlDocument $definition
    ): self {
        $self = clone $this;
        $self['definition'] = $definition;

        return $self;
    }

    /**
     * Template language code (e.g., en_US) (optional, auto-detected if not provided).
     */
    public function withLanguage(?string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Template display name (optional). When omitted or blank, a name is generated from the template's
     * content, and an auto-reply is called `Auto-Reply (ACTION)`, for example `Auto-Reply (HELP)`. It can be changed afterwards with PUT /v3/templates/{id}. Up to 255 characters after trimming.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * Whether to submit the template for review after creation (default: false).
     */
    public function withSubmitForReview(bool $submitForReview): self
    {
        $self = clone $this;
        $self['submitForReview'] = $submitForReview;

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
