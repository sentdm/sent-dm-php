<?php

declare(strict_types=1);

namespace SentDm\Templates\Template;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Version\Channel;
use SentDm\Templates\Template\Version\ChannelDefinition;
use SentDm\Templates\Template\Version\Definition;

/**
 * One version of a template.
 *
 * @phpstan-import-type ChannelDefinitionVariants from \SentDm\Templates\Template\Version\ChannelDefinition
 * @phpstan-import-type DefinitionVariants from \SentDm\Templates\Template\Version\Definition
 * @phpstan-import-type ChannelDefinitionShape from \SentDm\Templates\Template\Version\ChannelDefinition
 * @phpstan-import-type ChannelShape from \SentDm\Templates\Template\Version\Channel
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\Template\Version\Definition
 *
 * @phpstan-type VersionShape = array{
 *   channelDefinitions?: array<string,ChannelDefinitionShape>|null,
 *   channels?: list<Channel|ChannelShape>|null,
 *   definition?: DefinitionShape|null,
 *   status?: string|null,
 *   submittedAt?: \DateTimeInterface|null,
 *   version?: int|null,
 * }
 */
final class Version implements BaseModel
{
    /** @use SdkModel<VersionShape> */
    use SdkModel;

    /**
     * For a template written as content (STL): the content of the channels that have their own, by channel. A channel not
     * listed uses definition. Omitted when there is none.
     *
     * @var array<string,ChannelDefinitionVariants>|null $channelDefinitions
     */
    #[Optional(
        'channel_definitions',
        map: ChannelDefinition::class,
        nullable: true
    )]
    public ?array $channelDefinitions;

    /**
     * The review on each channel, in canonical order: sms, whatsapp, rcs, mms. A channel whose
     * content did not change is not reviewed again and stays on its older version, which is listed too.
     *
     * @var list<Channel>|null $channels
     */
    #[Optional(list: Channel::class)]
    public ?array $channels;

    /**
     * The version's content.
     *
     * @var DefinitionVariants|null $definition
     */
    #[Optional(
        union: Definition::class,
        nullable: true
    )]
    public mixed $definition;

    /**
     * DRAFT for an edit not submitted yet, PENDING while it is in review, APPROVED once at least one channel approved it,
     * REJECTED when no channel approved it or is reviewing it, or SUPERSEDED when a newer version replaced it before it was
     * decided. A legacy template's is the template's own status.
     */
    #[Optional]
    public ?string $status;

    /**
     * When it was submitted for review. Null for a draft, and for a legacy template, which does not record it.
     */
    #[Optional('submitted_at', nullable: true)]
    public ?\DateTimeInterface $submittedAt;

    /**
     * 1 for the first version, counting up.
     */
    #[Optional]
    public ?int $version;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param array<string,ChannelDefinitionShape>|null $channelDefinitions
     * @param list<Channel|ChannelShape>|null $channels
     * @param DefinitionShape|null $definition
     */
    public static function with(
        ?array $channelDefinitions = null,
        ?array $channels = null,
        mixed $definition = null,
        ?string $status = null,
        ?\DateTimeInterface $submittedAt = null,
        ?int $version = null,
    ): self {
        $self = new self;

        null !== $channelDefinitions && $self['channelDefinitions'] = $channelDefinitions;
        null !== $channels && $self['channels'] = $channels;
        null !== $definition && $self['definition'] = $definition;
        null !== $status && $self['status'] = $status;
        null !== $submittedAt && $self['submittedAt'] = $submittedAt;
        null !== $version && $self['version'] = $version;

        return $self;
    }

    /**
     * For a template written as content (STL): the content of the channels that have their own, by channel. A channel not
     * listed uses definition. Omitted when there is none.
     *
     * @param array<string,ChannelDefinitionShape>|null $channelDefinitions
     */
    public function withChannelDefinitions(?array $channelDefinitions): self
    {
        $self = clone $this;
        $self['channelDefinitions'] = $channelDefinitions;

        return $self;
    }

    /**
     * The review on each channel, in canonical order: sms, whatsapp, rcs, mms. A channel whose
     * content did not change is not reviewed again and stays on its older version, which is listed too.
     *
     * @param list<Channel|ChannelShape> $channels
     */
    public function withChannels(array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * The version's content.
     *
     * @param DefinitionShape|null $definition
     */
    public function withDefinition(mixed $definition): self
    {
        $self = clone $this;
        $self['definition'] = $definition;

        return $self;
    }

    /**
     * DRAFT for an edit not submitted yet, PENDING while it is in review, APPROVED once at least one channel approved it,
     * REJECTED when no channel approved it or is reviewing it, or SUPERSEDED when a newer version replaced it before it was
     * decided. A legacy template's is the template's own status.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * When it was submitted for review. Null for a draft, and for a legacy template, which does not record it.
     */
    public function withSubmittedAt(?\DateTimeInterface $submittedAt): self
    {
        $self = clone $this;
        $self['submittedAt'] = $submittedAt;

        return $self;
    }

    /**
     * 1 for the first version, counting up.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
