<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Soft-deletes a template and can remove its automatic profile copies. Protected onboarding and required auto-reply templates return 400 BUSINESS_030. `delete_from_meta: true` requests best-effort Meta cleanup, skipped for non-imported drafts and previously deleted templates. An STL template's Meta templates (one for each version registered with Meta) are deleted only with `delete_from_meta: true`; one another template still sends with (an account sharing the WhatsApp Business Account), or one Meta fails to delete, is left at Meta. A 204 confirms local deletion only.
 *
 * @see SentDm\Services\TemplatesService::delete()
 *
 * @phpstan-type TemplateDeleteParamsShape = array{
 *   deleteFromMeta?: bool|null, sandbox?: bool|null, xProfileID?: string|null
 * }
 */
final class TemplateDeleteParams implements BaseModel
{
    /** @use SdkModel<TemplateDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Whether to also delete the template from WhatsApp/Meta (optional, defaults to false).
     */
    #[Optional('delete_from_meta', nullable: true)]
    public ?bool $deleteFromMeta;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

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
        ?bool $deleteFromMeta = null,
        ?bool $sandbox = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $deleteFromMeta && $self['deleteFromMeta'] = $deleteFromMeta;
        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * Whether to also delete the template from WhatsApp/Meta (optional, defaults to false).
     */
    public function withDeleteFromMeta(?bool $deleteFromMeta): self
    {
        $self = clone $this;
        $self['deleteFromMeta'] = $deleteFromMeta;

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

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
