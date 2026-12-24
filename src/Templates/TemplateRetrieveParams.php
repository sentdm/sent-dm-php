<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Retrieves a specific template by its ID. Returns template details including name, category, language, status, and definition. For a template written as content (STL, `content_format: content`), `definition` is the STL document the template sends (null until a version is approved), `channel_definitions` holds the documents of channels with content of their own, and an edit not sent yet is under `pending`, with its own `definition` and `channel_definitions`. The `version` query parameter returns that version's `definition` and `channel_definitions` (404 when the template has no such version, 400 for a legacy template or a number below 1); `status`, `channels` and `pending` still describe what the template sends, and `version` in the response is the number `definition` shows. Example: `"definition": { "stlVersion": "1.0", "body": "Your order shipped" }`.
 *
 * @see SentDm\Services\TemplatesService::retrieve()
 *
 * @phpstan-type TemplateRetrieveParamsShape = array{
 *   version?: int|null, xProfileID?: string|null
 * }
 */
final class TemplateRetrieveParams implements BaseModel
{
    /** @use SdkModel<TemplateRetrieveParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * For a template written as content (STL): the version whose definition and channel_definitions to
     * return, a number from 1. Without it, what the template sends now. A legacy template refuses it.
     */
    #[Optional(nullable: true)]
    public ?int $version;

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
     */
    public static function with(
        ?int $version = null,
        ?string $xProfileID = null
    ): self {
        $self = new self;

        null !== $version && $self['version'] = $version;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * For a template written as content (STL): the version whose definition and channel_definitions to
     * return, a number from 1. Without it, what the template sends now. A legacy template refuses it.
     */
    public function withVersion(?int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
