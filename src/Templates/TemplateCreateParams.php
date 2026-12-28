<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\MapOf;
use SentDm\Templates\TemplateCreateParams\Definition\StlMessage;

/**
 * Creates a new message template with header, body, footer, and buttons. The template can be submitted for review immediately or saved as draft for later submission. `name` is optional: when omitted or blank, a name is generated from the template's content. It can be changed afterwards with `PUT /v3/templates/{id}`. `definition` is either a legacy definition or an STL document (an object with `stlVersion`, see stl.schema.json). An STL template left without `name` or `language` (or with `language` set to `AUTO`) gets them from its text, and one left without `category` gets one too; its optional `channel_definitions` gives channels STL documents of their own (for example `sms`), and `submit_for_review` submits it. It answers `content_format: content` with the STL under `pending` until a version is approved. An STL template's `language` can be changed with `PUT /v3/templates/{id}`; WhatsApp takes it with the next version submitted. An STL document that is not valid answers 400 VALIDATION_001 with `details` keyed by the path inside it (for example `definition.buttons.0.url`, or `channel_definitions.sms.body` for a channel's own).
 *
 * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`). A request whose `definition` is a legacy one is answered with the headers `Deprecation: true` and `Link: <https://sent.dm/stl/1.0/stl.schema.json>; rel="successor-version"`.
 *
 * @see SentDm\Services\TemplatesService::create()
 *
 * @phpstan-import-type DefinitionVariants from \SentDm\Templates\TemplateCreateParams\Definition
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\TemplateCreateParams\Definition
 *
 * @phpstan-type TemplateCreateParamsShape = array{
 *   autoCreateForSp?: bool|null,
 *   category?: string|null,
 *   channelDefinitions?: array<string,mixed>|null,
 *   creationSource?: string|null,
 *   definition?: DefinitionShape|null,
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
     * Template category: MARKETING, UTILITY, AUTHENTICATION (optional, auto-detected if not provided) When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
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
     * A legacy definition, or an STL document (an object with `stlVersion`, see stl.schema.json).
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
     *
     * @var DefinitionVariants|null $definition
     */
    #[Optional]
    public TemplateDefinition|StlMessage|null $definition;

    /**
     * Template language code (e.g., en_US) (optional, auto-detected if not provided).
     */
    #[Optional(nullable: true)]
    public ?string $language;

    /**
     * Template display name (optional). When omitted or blank, a name is generated from the template's
     * content. It can be changed afterwards with PUT /v3/templates/{id}. Up to 255 characters after trimming.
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
     * @param array<string,mixed>|null $channelDefinitions
     * @param DefinitionShape|null $definition
     */
    public static function with(
        ?bool $autoCreateForSp = null,
        ?string $category = null,
        ?array $channelDefinitions = null,
        ?string $creationSource = null,
        TemplateDefinition|array|StlMessage|null $definition = null,
        ?string $language = null,
        ?string $name = null,
        ?bool $sandbox = null,
        ?bool $submitForReview = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $autoCreateForSp && $self['autoCreateForSp'] = $autoCreateForSp;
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
     * Template category: MARKETING, UTILITY, AUTHENTICATION (optional, auto-detected if not provided) When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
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
     * A legacy definition, or an STL document (an object with `stlVersion`, see stl.schema.json).
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
     *
     * @param DefinitionShape $definition
     */
    public function withDefinition(
        TemplateDefinition|array|StlMessage $definition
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
     * content. It can be changed afterwards with PUT /v3/templates/{id}. Up to 255 characters after trimming.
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
