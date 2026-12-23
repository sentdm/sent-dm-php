<?php

declare(strict_types=1);

namespace SentDm\Webhooks;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\ListOf;

/**
 * Creates a new webhook endpoint for the authenticated customer. Deliveries are signed with the webhook-id, webhook-timestamp and webhook-signature headers and retried on a fixed schedule. sender_profile, retry_count and timeout_seconds are accepted and ignored; an organization's webhook reaches its sender profiles through is_inheritable.
 *
 * @see SentDm\Services\WebhooksService::create()
 *
 * @phpstan-import-type WebhookSenderProfileConfigShape from \SentDm\Webhooks\WebhookSenderProfileConfig
 *
 * @phpstan-type WebhookCreateParamsShape = array{
 *   agentID?: string|null,
 *   displayName?: string|null,
 *   endpointURL?: string|null,
 *   eventFilters?: array<string,list<string>>|null,
 *   eventTypes?: list<string>|null,
 *   isInheritable?: bool|null,
 *   retryCount?: int|null,
 *   sandbox?: bool|null,
 *   senderProfile?: null|WebhookSenderProfileConfig|WebhookSenderProfileConfigShape,
 *   timeoutSeconds?: int|null,
 *   webhookVersion?: int|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class WebhookCreateParams implements BaseModel
{
    /** @use SdkModel<WebhookCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * One of your Sent agents: the webhook then receives only that agent's events, its agent events and the
     * messages it sent or received, and is never inheritable: is_inheritable set with it is refused. Only the account
     * the agent runs on can set it, and only on a version 2 webhook.
     */
    #[Optional('agent_id', nullable: true)]
    public ?string $agentID;

    #[Optional('display_name')]
    public ?string $displayName;

    /**
     *  Supply an absolute HTTP or HTTPS URL.
     */
    #[Optional('endpoint_url')]
    public ?string $endpointURL;

    /**
     * Keys must be recognized customer event parents. Values are subtype lists.
     *
     * @var array<string,list<string>>|null $eventFilters
     */
    #[Optional('event_filters', map: new ListOf('string'), nullable: true)]
    public ?array $eventFilters;

    /** @var list<string>|null $eventTypes */
    #[Optional('event_types', list: 'string')]
    public ?array $eventTypes;

    /**
     * Also delivers every sender profile's events to this webhook, at the same URL and with the same signing
     * secret, and lets each profile see the webhook and read the events about itself. Off by default: the
     * organization's own events only. Only an organization's version 2 webhook can set it.
     */
    #[Optional('is_inheritable')]
    public ?bool $isInheritable;

    /**
     * Accepted and ignored: a webhook is retried on a fixed schedule.
     */
    #[Optional('retry_count')]
    public ?int $retryCount;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * Request-only, accepted and ignored: the selection sender profile copies of a webhook once received.
     */
    #[Optional('sender_profile', nullable: true)]
    public ?WebhookSenderProfileConfig $senderProfile;

    /**
     * Accepted and ignored: the delivery timeout is fixed.
     */
    #[Optional('timeout_seconds')]
    public ?int $timeoutSeconds;

    /**
     * @deprecated
     *
     * Deprecated and ignored: every webhook is version 2
     */
    #[Optional('webhook_version', nullable: true)]
    public ?int $webhookVersion;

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
     * @param array<string,list<string>>|null $eventFilters
     * @param list<string>|null $eventTypes
     * @param WebhookSenderProfileConfig|WebhookSenderProfileConfigShape|null $senderProfile
     */
    public static function with(
        ?string $agentID = null,
        ?string $displayName = null,
        ?string $endpointURL = null,
        ?array $eventFilters = null,
        ?array $eventTypes = null,
        ?bool $isInheritable = null,
        ?int $retryCount = null,
        ?bool $sandbox = null,
        WebhookSenderProfileConfig|array|null $senderProfile = null,
        ?int $timeoutSeconds = null,
        ?int $webhookVersion = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $agentID && $self['agentID'] = $agentID;
        null !== $displayName && $self['displayName'] = $displayName;
        null !== $endpointURL && $self['endpointURL'] = $endpointURL;
        null !== $eventFilters && $self['eventFilters'] = $eventFilters;
        null !== $eventTypes && $self['eventTypes'] = $eventTypes;
        null !== $isInheritable && $self['isInheritable'] = $isInheritable;
        null !== $retryCount && $self['retryCount'] = $retryCount;
        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $senderProfile && $self['senderProfile'] = $senderProfile;
        null !== $timeoutSeconds && $self['timeoutSeconds'] = $timeoutSeconds;
        null !== $webhookVersion && $self['webhookVersion'] = $webhookVersion;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * One of your Sent agents: the webhook then receives only that agent's events, its agent events and the
     * messages it sent or received, and is never inheritable: is_inheritable set with it is refused. Only the account
     * the agent runs on can set it, and only on a version 2 webhook.
     */
    public function withAgentID(?string $agentID): self
    {
        $self = clone $this;
        $self['agentID'] = $agentID;

        return $self;
    }

    public function withDisplayName(string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

        return $self;
    }

    /**
     *  Supply an absolute HTTP or HTTPS URL.
     */
    public function withEndpointURL(string $endpointURL): self
    {
        $self = clone $this;
        $self['endpointURL'] = $endpointURL;

        return $self;
    }

    /**
     * Keys must be recognized customer event parents. Values are subtype lists.
     *
     * @param array<string,list<string>>|null $eventFilters
     */
    public function withEventFilters(?array $eventFilters): self
    {
        $self = clone $this;
        $self['eventFilters'] = $eventFilters;

        return $self;
    }

    /**
     * @param list<string> $eventTypes
     */
    public function withEventTypes(array $eventTypes): self
    {
        $self = clone $this;
        $self['eventTypes'] = $eventTypes;

        return $self;
    }

    /**
     * Also delivers every sender profile's events to this webhook, at the same URL and with the same signing
     * secret, and lets each profile see the webhook and read the events about itself. Off by default: the
     * organization's own events only. Only an organization's version 2 webhook can set it.
     */
    public function withIsInheritable(bool $isInheritable): self
    {
        $self = clone $this;
        $self['isInheritable'] = $isInheritable;

        return $self;
    }

    /**
     * Accepted and ignored: a webhook is retried on a fixed schedule.
     */
    public function withRetryCount(int $retryCount): self
    {
        $self = clone $this;
        $self['retryCount'] = $retryCount;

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
     * Request-only, accepted and ignored: the selection sender profile copies of a webhook once received.
     *
     * @param WebhookSenderProfileConfig|WebhookSenderProfileConfigShape|null $senderProfile
     */
    public function withSenderProfile(
        WebhookSenderProfileConfig|array|null $senderProfile
    ): self {
        $self = clone $this;
        $self['senderProfile'] = $senderProfile;

        return $self;
    }

    /**
     * Accepted and ignored: the delivery timeout is fixed.
     */
    public function withTimeoutSeconds(int $timeoutSeconds): self
    {
        $self = clone $this;
        $self['timeoutSeconds'] = $timeoutSeconds;

        return $self;
    }

    /**
     * Deprecated and ignored: every webhook is version 2.
     */
    public function withWebhookVersion(?int $webhookVersion): self
    {
        $self = clone $this;
        $self['webhookVersion'] = $webhookVersion;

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
