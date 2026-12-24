<?php

declare(strict_types=1);

namespace SentDm\Templates\Template;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition;
use SentDm\Templates\Template\Pending\Definition\StlMessage;
use SentDm\Templates\TemplateDefinition;

/**
 * An edit of a template that is not what the template sends yet.
 *
 * @phpstan-import-type ChannelDefinitionVariants from \SentDm\Templates\Template\Pending\ChannelDefinition
 * @phpstan-import-type DefinitionVariants from \SentDm\Templates\Template\Pending\Definition
 * @phpstan-import-type ChannelDefinitionShape from \SentDm\Templates\Template\Pending\ChannelDefinition
 * @phpstan-import-type DefinitionShape from \SentDm\Templates\Template\Pending\Definition
 *
 * @phpstan-type PendingShape = array{
 *   channelDefinitions?: array<string,ChannelDefinitionShape>|null,
 *   definition?: DefinitionShape|null,
 *   reason?: string|null,
 *   status?: string|null,
 *   version?: int|null,
 * }
 */
final class Pending implements BaseModel
{
    /** @use SdkModel<PendingShape> */
    use SdkModel;

    /**
     * For a template written as content (STL): the draft's content for the channels that have content of their own.
     *
     * @var array<string,ChannelDefinitionVariants>|null $channelDefinitions
     */
    #[Optional(
        'channel_definitions',
        map: ChannelDefinition::class,
        nullable: true,
    )]
    public ?array $channelDefinitions;

    /**
     * For a template written as content (STL): the draft's content, when it differs from what the template sends.
     *
     * @var DefinitionVariants|null $definition
     */
    #[Optional(nullable: true)]
    public TemplateDefinition|StlMessage|null $definition;

    /**
     * Why it was rejected.
     */
    #[Optional(nullable: true)]
    public ?string $reason;

    /**
     * PENDING while it is in review, REJECTED once it was rejected, DRAFT for an edit not submitted yet.
     */
    #[Optional]
    public ?string $status;

    /**
     * The edit's version number.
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
     * @param DefinitionShape|null $definition
     */
    public static function with(
        ?array $channelDefinitions = null,
        TemplateDefinition|array|StlMessage|null $definition = null,
        ?string $reason = null,
        ?string $status = null,
        ?int $version = null,
    ): self {
        $self = new self;

        null !== $channelDefinitions && $self['channelDefinitions'] = $channelDefinitions;
        null !== $definition && $self['definition'] = $definition;
        null !== $reason && $self['reason'] = $reason;
        null !== $status && $self['status'] = $status;
        null !== $version && $self['version'] = $version;

        return $self;
    }

    /**
     * For a template written as content (STL): the draft's content for the channels that have content of their own.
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
     * For a template written as content (STL): the draft's content, when it differs from what the template sends.
     *
     * @param DefinitionShape|null $definition
     */
    public function withDefinition(
        TemplateDefinition|array|StlMessage|null $definition
    ): self {
        $self = clone $this;
        $self['definition'] = $definition;

        return $self;
    }

    /**
     * Why it was rejected.
     */
    public function withReason(?string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * PENDING while it is in review, REJECTED once it was rejected, DRAFT for an edit not submitted yet.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The edit's version number.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
