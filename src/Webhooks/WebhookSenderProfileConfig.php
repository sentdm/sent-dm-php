<?php

declare(strict_types=1);

namespace SentDm\Webhooks;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\ListOf;

/**
 * Request-only, accepted and ignored: the selection sender profile copies of a webhook once received.
 *
 * @phpstan-type WebhookSenderProfileConfigShape = array{
 *   eventFilters?: array<string,list<string>>|null, eventTypes?: list<string>|null
 * }
 */
final class WebhookSenderProfileConfig implements BaseModel
{
    /** @use SdkModel<WebhookSenderProfileConfigShape> */
    use SdkModel;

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
     */
    public static function with(
        ?array $eventFilters = null,
        ?array $eventTypes = null
    ): self {
        $self = new self;

        null !== $eventFilters && $self['eventFilters'] = $eventFilters;
        null !== $eventTypes && $self['eventTypes'] = $eventTypes;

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
}
