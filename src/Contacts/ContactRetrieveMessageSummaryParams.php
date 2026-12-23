<?php

declare(strict_types=1);

namespace SentDm\Contacts;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Returns counts, time bounds and channels. Per-channel percentages exclude FILTERED, BLOCKED, SCHEDULED and CANCELLED from the denominator; counts and channels include them. Success: SENT, DELIVERED or READ outbound, RECEIVED inbound. Failure: FAILED.
 *
 * @see SentDm\Services\ContactsService::retrieveMessageSummary()
 *
 * @phpstan-type ContactRetrieveMessageSummaryParamsShape = array{
 *   xProfileID?: string|null
 * }
 */
final class ContactRetrieveMessageSummaryParams implements BaseModel
{
    /** @use SdkModel<ContactRetrieveMessageSummaryParamsShape> */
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
