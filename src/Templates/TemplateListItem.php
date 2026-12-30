<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * A template as GET /v3/templates lists it: where it stands on each channel, without its versions.
 *
 * @phpstan-import-type AnyTemplateDefinitionVariants from \SentDm\Templates\AnyTemplateDefinition
 * @phpstan-import-type TemplateChannelStatusShape from \SentDm\Templates\TemplateChannelStatus
 * @phpstan-import-type AnyTemplateDefinitionShape from \SentDm\Templates\AnyTemplateDefinition
 *
 * @phpstan-type TemplateListItemShape = array{
 *   customerID: string,
 *   id?: string|null,
 *   autoReplyAction?: string|null,
 *   autoReplyChannel?: string|null,
 *   autoReplyKeywords?: list<string>|null,
 *   autoReplyNumberType?: string|null,
 *   autoReplySender?: string|null,
 *   category?: string|null,
 *   channelStatuses?: list<TemplateChannelStatus|TemplateChannelStatusShape>|null,
 *   channels?: list<string>|null,
 *   contentFormat?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   createdByAgentID?: string|null,
 *   definition?: AnyTemplateDefinitionShape|null,
 *   isPublished?: bool|null,
 *   language?: string|null,
 *   name?: string|null,
 *   slug?: string|null,
 *   status?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 *   variables?: list<string>|null,
 * }
 */
final class TemplateListItem implements BaseModel
{
    /** @use SdkModel<TemplateListItemShape> */
    use SdkModel;

    /**
     * Which customer owns this — the key's own, or the profile named in x-profile-id. Says whose
     * resource this is, which the resource's own id does not.
     */
    #[Required('customer_id')]
    public string $customerID;

    /**
     * Unique template identifier.
     */
    #[Optional]
    public ?string $id;

    /**
     * Which consent keyword this template answers, when it is one of Sent's auto-replies:
     * OPT_IN, OPT_OUT, HELP, or OTHER for a customer-defined keyword.
     * Null for an ordinary template, and omitted from the response, so its presence is the answer to
     * "is this an auto-reply".
     *
     * Deliberately not required, unlike CustomerId, even though the
     * same "no single mapper" argument applies: NJsonSchema publishes a C# required member in the
     * schema's required array, so the contract would have advertised a field this response omits
     * for every ordinary template, and a generated client could refuse the common case. A compile-time
     * guard is not worth a wrong published contract. Every mapping site sets it explicitly, and
     * TemplateResponseSchemaTests pins the field as optional so it cannot be reintroduced.
     */
    #[Optional('auto_reply_action', nullable: true)]
    public ?string $autoReplyAction;

    /**
     * Where the auto-reply applies, with auto_reply_number_type and auto_reply_sender: the
     * channel (sms, whatsapp, rcs), on sms narrowed to one number type or one
     * of the account's own numbers. All absent: the whole account. Set when the auto-reply is created, and fixed after.
     */
    #[Optional('auto_reply_channel', nullable: true)]
    public ?string $autoReplyChannel;

    /**
     * The words that trigger the auto-reply, in upper case. Omitted for an ordinary template, like
     * auto_reply_action.
     *
     * @var list<string>|null $autoReplyKeywords
     */
    #[Optional('auto_reply_keywords', list: 'string', nullable: true)]
    public ?array $autoReplyKeywords;

    #[Optional('auto_reply_number_type', nullable: true)]
    public ?string $autoReplyNumberType;

    #[Optional('auto_reply_sender', nullable: true)]
    public ?string $autoReplySender;

    /**
     * Template category: MARKETING, UTILITY, AUTHENTICATION.
     */
    #[Optional]
    public ?string $category;

    /**
     * Where the template stands on each channel it was submitted for, in canonical order (sms, whatsapp,
     * rcs, mms). A channel sends the template only while its entry is APPROVED, whatever status says of
     * the template as a whole. Empty for a template that was never submitted. GET /v3/templates/{id} has it per
     * version, in versions.
     *
     * @var list<TemplateChannelStatus>|null $channelStatuses
     */
    #[Optional('channel_statuses', list: TemplateChannelStatus::class)]
    public ?array $channelStatuses;

    /**
     * The channels this template's definition can render on, in canonical order: sms,
     * whatsapp, rcs, mms.
     *
     * Derived from the definition's body, mirroring each channel's send-time fallback chain, so a
     * channel is listed only when a real body would be produced for it: SMS reads
     * sms ?? multiChannel, WhatsApp reads whatsapp ?? multiChannel, and RCS and MMS read
     * rcs ?? multiChannel ?? sms and mms ?? multiChannel ?? sms. A multiChannel
     * body therefore reports all four, and the extra SMS fallback is why an sms/whatsapp
     * pair reports RCS and MMS too.
     *
     * This says what the content can render on, not what may be sent: sending also needs the
     * template approved for that channel, and MMS needs an attachment, from media_urls or the
     * template's mms body.
     *
     * @var list<string>|null $channels
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $channels;

    /**
     * legacy for a template with a definition, or content for one written as content (STL).
     */
    #[Optional('content_format')]
    public ?string $contentFormat;

    /**
     * When the template was created.
     */
    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * The agent that created this template, or null when every agent of the account can use it. Read-only: set by
     * Sent when a deployed agent, or the Composer for the agent it builds, creates the template, and never changed
     * afterwards.
     */
    #[Optional('created_by_agent_id', nullable: true)]
    public ?string $createdByAgentID;

    /**
     * What a template sends: a legacy definition, or an STL document (an object with `stlVersion`).
     *
     * @var AnyTemplateDefinitionVariants|null $definition
     */
    #[Optional(nullable: true)]
    public TemplateDefinition|StlDocument|null $definition;

    /**
     * Whether the template is published and active.
     */
    #[Optional('is_published')]
    public ?bool $isPublished;

    /**
     * Template language code (e.g., en_US).
     */
    #[Optional]
    public ?string $language;

    /**
     * Template display name.
     */
    #[Optional]
    public ?string $name;

    /**
     * The template's slug: a stable, URL-safe name a send can use in place of the id (template.slug on
     * POST /v3/messages). Given at creation from the name and never changed.
     */
    #[Optional(nullable: true)]
    public ?string $slug;

    /**
     * Template status: DRAFT, PENDING, APPROVED, REJECTED, PAUSED, DISABLED or REVOKED. A template created with
     * submit_for_review: false starts as DRAFT and stays there until it is submitted.
     *
     * Describes what the template sends, as do channels and variables: while an edit of an approved
     * template is in review, or after it was rejected, the template stays APPROVED and keeps sending its approved
     * content, and GET /v3/templates/{id} lists the edit in versions.
     */
    #[Optional]
    public ?string $status;

    /**
     * When the template was last updated.
     */
    #[Optional('updated_at', nullable: true)]
    public ?\DateTimeInterface $updatedAt;

    /**
     * Template variables for personalization.
     *
     * @var list<string>|null $variables
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $variables;

    /**
     * `new TemplateListItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TemplateListItem::with(customerID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TemplateListItem)->withCustomerID(...)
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
     * @param list<string>|null $autoReplyKeywords
     * @param list<TemplateChannelStatus|TemplateChannelStatusShape>|null $channelStatuses
     * @param list<string>|null $channels
     * @param AnyTemplateDefinitionShape|null $definition
     * @param list<string>|null $variables
     */
    public static function with(
        string $customerID,
        ?string $id = null,
        ?string $autoReplyAction = null,
        ?string $autoReplyChannel = null,
        ?array $autoReplyKeywords = null,
        ?string $autoReplyNumberType = null,
        ?string $autoReplySender = null,
        ?string $category = null,
        ?array $channelStatuses = null,
        ?array $channels = null,
        ?string $contentFormat = null,
        ?\DateTimeInterface $createdAt = null,
        ?string $createdByAgentID = null,
        TemplateDefinition|array|StlDocument|null $definition = null,
        ?bool $isPublished = null,
        ?string $language = null,
        ?string $name = null,
        ?string $slug = null,
        ?string $status = null,
        ?\DateTimeInterface $updatedAt = null,
        ?array $variables = null,
    ): self {
        $self = new self;

        $self['customerID'] = $customerID;

        null !== $id && $self['id'] = $id;
        null !== $autoReplyAction && $self['autoReplyAction'] = $autoReplyAction;
        null !== $autoReplyChannel && $self['autoReplyChannel'] = $autoReplyChannel;
        null !== $autoReplyKeywords && $self['autoReplyKeywords'] = $autoReplyKeywords;
        null !== $autoReplyNumberType && $self['autoReplyNumberType'] = $autoReplyNumberType;
        null !== $autoReplySender && $self['autoReplySender'] = $autoReplySender;
        null !== $category && $self['category'] = $category;
        null !== $channelStatuses && $self['channelStatuses'] = $channelStatuses;
        null !== $channels && $self['channels'] = $channels;
        null !== $contentFormat && $self['contentFormat'] = $contentFormat;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $createdByAgentID && $self['createdByAgentID'] = $createdByAgentID;
        null !== $definition && $self['definition'] = $definition;
        null !== $isPublished && $self['isPublished'] = $isPublished;
        null !== $language && $self['language'] = $language;
        null !== $name && $self['name'] = $name;
        null !== $slug && $self['slug'] = $slug;
        null !== $status && $self['status'] = $status;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        null !== $variables && $self['variables'] = $variables;

        return $self;
    }

    /**
     * Which customer owns this — the key's own, or the profile named in x-profile-id. Says whose
     * resource this is, which the resource's own id does not.
     */
    public function withCustomerID(string $customerID): self
    {
        $self = clone $this;
        $self['customerID'] = $customerID;

        return $self;
    }

    /**
     * Unique template identifier.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Which consent keyword this template answers, when it is one of Sent's auto-replies:
     * OPT_IN, OPT_OUT, HELP, or OTHER for a customer-defined keyword.
     * Null for an ordinary template, and omitted from the response, so its presence is the answer to
     * "is this an auto-reply".
     *
     * Deliberately not required, unlike CustomerId, even though the
     * same "no single mapper" argument applies: NJsonSchema publishes a C# required member in the
     * schema's required array, so the contract would have advertised a field this response omits
     * for every ordinary template, and a generated client could refuse the common case. A compile-time
     * guard is not worth a wrong published contract. Every mapping site sets it explicitly, and
     * TemplateResponseSchemaTests pins the field as optional so it cannot be reintroduced.
     */
    public function withAutoReplyAction(?string $autoReplyAction): self
    {
        $self = clone $this;
        $self['autoReplyAction'] = $autoReplyAction;

        return $self;
    }

    /**
     * Where the auto-reply applies, with auto_reply_number_type and auto_reply_sender: the
     * channel (sms, whatsapp, rcs), on sms narrowed to one number type or one
     * of the account's own numbers. All absent: the whole account. Set when the auto-reply is created, and fixed after.
     */
    public function withAutoReplyChannel(?string $autoReplyChannel): self
    {
        $self = clone $this;
        $self['autoReplyChannel'] = $autoReplyChannel;

        return $self;
    }

    /**
     * The words that trigger the auto-reply, in upper case. Omitted for an ordinary template, like
     * auto_reply_action.
     *
     * @param list<string>|null $autoReplyKeywords
     */
    public function withAutoReplyKeywords(?array $autoReplyKeywords): self
    {
        $self = clone $this;
        $self['autoReplyKeywords'] = $autoReplyKeywords;

        return $self;
    }

    public function withAutoReplyNumberType(?string $autoReplyNumberType): self
    {
        $self = clone $this;
        $self['autoReplyNumberType'] = $autoReplyNumberType;

        return $self;
    }

    public function withAutoReplySender(?string $autoReplySender): self
    {
        $self = clone $this;
        $self['autoReplySender'] = $autoReplySender;

        return $self;
    }

    /**
     * Template category: MARKETING, UTILITY, AUTHENTICATION.
     */
    public function withCategory(string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * Where the template stands on each channel it was submitted for, in canonical order (sms, whatsapp,
     * rcs, mms). A channel sends the template only while its entry is APPROVED, whatever status says of
     * the template as a whole. Empty for a template that was never submitted. GET /v3/templates/{id} has it per
     * version, in versions.
     *
     * @param list<TemplateChannelStatus|TemplateChannelStatusShape> $channelStatuses
     */
    public function withChannelStatuses(array $channelStatuses): self
    {
        $self = clone $this;
        $self['channelStatuses'] = $channelStatuses;

        return $self;
    }

    /**
     * The channels this template's definition can render on, in canonical order: sms,
     * whatsapp, rcs, mms.
     *
     * Derived from the definition's body, mirroring each channel's send-time fallback chain, so a
     * channel is listed only when a real body would be produced for it: SMS reads
     * sms ?? multiChannel, WhatsApp reads whatsapp ?? multiChannel, and RCS and MMS read
     * rcs ?? multiChannel ?? sms and mms ?? multiChannel ?? sms. A multiChannel
     * body therefore reports all four, and the extra SMS fallback is why an sms/whatsapp
     * pair reports RCS and MMS too.
     *
     * This says what the content can render on, not what may be sent: sending also needs the
     * template approved for that channel, and MMS needs an attachment, from media_urls or the
     * template's mms body.
     *
     * @param list<string>|null $channels
     */
    public function withChannels(?array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * legacy for a template with a definition, or content for one written as content (STL).
     */
    public function withContentFormat(string $contentFormat): self
    {
        $self = clone $this;
        $self['contentFormat'] = $contentFormat;

        return $self;
    }

    /**
     * When the template was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The agent that created this template, or null when every agent of the account can use it. Read-only: set by
     * Sent when a deployed agent, or the Composer for the agent it builds, creates the template, and never changed
     * afterwards.
     */
    public function withCreatedByAgentID(?string $createdByAgentID): self
    {
        $self = clone $this;
        $self['createdByAgentID'] = $createdByAgentID;

        return $self;
    }

    /**
     * What a template sends: a legacy definition, or an STL document (an object with `stlVersion`).
     *
     * @param AnyTemplateDefinitionShape|null $definition
     */
    public function withDefinition(
        TemplateDefinition|array|StlDocument|null $definition
    ): self {
        $self = clone $this;
        $self['definition'] = $definition;

        return $self;
    }

    /**
     * Whether the template is published and active.
     */
    public function withIsPublished(bool $isPublished): self
    {
        $self = clone $this;
        $self['isPublished'] = $isPublished;

        return $self;
    }

    /**
     * Template language code (e.g., en_US).
     */
    public function withLanguage(string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Template display name.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The template's slug: a stable, URL-safe name a send can use in place of the id (template.slug on
     * POST /v3/messages). Given at creation from the name and never changed.
     */
    public function withSlug(?string $slug): self
    {
        $self = clone $this;
        $self['slug'] = $slug;

        return $self;
    }

    /**
     * Template status: DRAFT, PENDING, APPROVED, REJECTED, PAUSED, DISABLED or REVOKED. A template created with
     * submit_for_review: false starts as DRAFT and stays there until it is submitted.
     *
     * Describes what the template sends, as do channels and variables: while an edit of an approved
     * template is in review, or after it was rejected, the template stays APPROVED and keeps sending its approved
     * content, and GET /v3/templates/{id} lists the edit in versions.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * When the template was last updated.
     */
    public function withUpdatedAt(?\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Template variables for personalization.
     *
     * @param list<string>|null $variables
     */
    public function withVariables(?array $variables): self
    {
        $self = clone $this;
        $self['variables'] = $variables;

        return $self;
    }
}
