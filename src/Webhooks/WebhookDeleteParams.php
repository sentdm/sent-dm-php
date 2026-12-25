<?php

declare(strict_types=1);

namespace SentDm\Webhooks;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Deletes a webhook you own. Omit the body for a live deletion. Set `sandbox: true` in an application/json body or use `?sandbox=true` to simulate. True in either place prevents deletion and returns 204 with `X-Sandbox: true`. Malformed JSON, unsupported body types and invalid or repeated sandbox query values are refused. Inherited webhooks return 409 CONFLICT_016. Use the owning organization's credentials.
 *
 * @see SentDm\Services\WebhooksService::delete()
 *
 * @phpstan-type WebhookDeleteParamsShape = array{xProfileID?: string|null}
 */
final class WebhookDeleteParams implements BaseModel
{
    /** @use SdkModel<WebhookDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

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
    public static function with(?string $xProfileID = null): self
    {
        $self = new self;

        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
