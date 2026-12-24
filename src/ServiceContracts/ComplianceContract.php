<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts;

use SentDm\Compliance\APIResponseOfComplianceRequirements;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface ComplianceContract
{
    /**
     * @deprecated
     *
     * @api
     *
     * @param string|null $channel Query param: Defaults to sms. Other recognized channels, including mms, whatsapp and rcs, return 501.
     * @param string|null $country Query param: ISO 3166-1 alpha-2 country code, e.g. US, XK, IN
     * @param string|null $type Query param: Sender type: LOCAL, MOBILE, TEN_DLC, TOLL_FREE, SHORT_CODE, ALPHANUMERIC. 10DLC is accepted as a synonym of TEN_DLC, the same as on POST /v3/sender-profiles. Applies to channel=sms, the only channel whose senders have a type.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveRequirements(
        ?string $channel = null,
        ?string $country = null,
        ?string $type = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfComplianceRequirements;
}
