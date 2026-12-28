<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\MapOf;

/**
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
 * @see SentDm\Services\TemplatesService::update()
 *
 * @phpstan-import-type DefinitionVariants from \SentDm\Templates\TemplateUpdateParams\Definition
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\TemplateUpdateParams\Definition
 *
 * @phpstan-type TemplateUpdateParamsShape = array{
 *   category?: string|null,
 *   channelDefinitions?: array<string,mixed>|null,
 *   definition?: DefinitionShape|null,
 *   language?: string|null,
 *   name?: string|null,
 *   sandbox?: bool|null,
 *   submitForReview?: bool|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class TemplateUpdateParams implements BaseModel
{
    /** @use SdkModel<TemplateUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Template category: MARKETING, UTILITY, AUTHENTICATION When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
     */
    #[Optional(nullable: true)]
    public ?string $category;

    /**
     * STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). STL templates only; a null value takes that channel's own document away.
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
     * A legacy definition (header, body, footer, buttons), or an STL document (an object with `stlVersion`, see stl.schema.json).
     * An STL document is accepted on an STL template only.
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
     *
     * @var DefinitionVariants|null $definition
     */
    #[Optional(nullable: true)]
    public TemplateDefinition|StlDocument|null $definition;

    /**
     * Template language code (e.g., en_US).
     */
    #[Optional(nullable: true)]
    public ?string $language;

    /**
     * Display name. Legacy templates reserve the sent_ prefix, ignoring leading whitespace and case.
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * Whether to submit the template for review after updating (default: false).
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
        ?string $category = null,
        ?array $channelDefinitions = null,
        TemplateDefinition|array|StlDocument|null $definition = null,
        ?string $language = null,
        ?string $name = null,
        ?bool $sandbox = null,
        ?bool $submitForReview = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $category && $self['category'] = $category;
        null !== $channelDefinitions && $self['channelDefinitions'] = $channelDefinitions;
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
     * Template category: MARKETING, UTILITY, AUTHENTICATION When nonblank, use MARKETING, UTILITY or AUTHENTICATION.
     */
    public function withCategory(?string $category): self
    {
        $self = clone $this;
        $self['category'] = $category;

        return $self;
    }

    /**
     * STL documents of channels that send content of their own instead of definition, by channel name
     * (for example sms). STL templates only; a null value takes that channel's own document away.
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
     * A legacy definition (header, body, footer, buttons), or an STL document (an object with `stlVersion`, see stl.schema.json).
     * An STL document is accepted on an STL template only.
     * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
     *
     * @param DefinitionShape|null $definition
     */
    public function withDefinition(
        TemplateDefinition|array|StlDocument|null $definition
    ): self {
        $self = clone $this;
        $self['definition'] = $definition;

        return $self;
    }

    /**
     * Template language code (e.g., en_US).
     */
    public function withLanguage(?string $language): self
    {
        $self = clone $this;
        $self['language'] = $language;

        return $self;
    }

    /**
     * Display name. Legacy templates reserve the sent_ prefix, ignoring leading whitespace and case.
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
     * Whether to submit the template for review after updating (default: false).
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
