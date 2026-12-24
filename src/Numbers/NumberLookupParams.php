<?php

declare(strict_types=1);

namespace SentDm\Numbers;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Looks up a normalized phone number. Available fields depend on the provider: a carrier name can be available without line type, porting or VoIP data. The internal fallback can create an index contact and seed channel records for a new number, returning 200 with number, validity, line type and country code when available.
 *
 * @see SentDm\Services\NumbersService::lookup()
 *
 * @phpstan-type NumberLookupParamsShape = array{xProfileID?: string|null}
 */
final class NumberLookupParams implements BaseModel
{
    /** @use SdkModel<NumberLookupParamsShape> */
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
