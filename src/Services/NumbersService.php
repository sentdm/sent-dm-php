<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\Numbers\APIResponseOfNumberLookupResult;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\NumbersContract;

/**
 * What a phone number actually is, before you send to it.
 *
 * A lookup returns the number's country, line type and carrier, which is what decides whether it is reachable on a channel and what it costs. Worth doing on import rather than on send: a landline in a contact list is a message that can never be delivered.
 *
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class NumbersService implements NumbersContract
{
    /**
     * @api
     */
    public NumbersRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new NumbersRawService($client);
    }

    /**
     * @api
     *
     * Looks up a normalized phone number. Available fields depend on the provider: a carrier name can be available without line type, porting or VoIP data. The internal fallback can create an index contact and seed channel records for a new number, returning 200 with number, validity, line type and country code when available.
     *
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function lookup(
        string $phoneNumber,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfNumberLookupResult {
        $params = Util::removeNulls(['xProfileID' => $xProfileID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->lookup($phoneNumber, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
