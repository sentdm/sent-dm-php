<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Retrieves a specific template by its ID. `status` and `definition` describe what the template sends now; for a template written as content (STL, `content_format: content`), `definition` is the STL document, null until a version is approved. `versions` lists the latest version and each older one a channel still needs, newest first, with its content and its review on each channel: `live` says which version a channel sends, and `reviewer` who a channel in review is waiting on (`meta` or `sent`). An edit not submitted yet is listed as `DRAFT`. The `version` query parameter returns that version alone in `versions` (404 when the template has no such version, 400 for a number below 1). A legacy template keeps no earlier versions and lists the current one as version 1. Example: `"definition": { "stlVersion": "1.0", "body": "Your order shipped" }`.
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
     * The one version to return in versions, a number from 1. Without it, the latest version and each older one a
     * channel still needs. A legacy template has version 1 only.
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
     * The one version to return in versions, a number from 1. Without it, the latest version and each older one a
     * channel still needs. A legacy template has version 1 only.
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
