<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Channels;

use SentDm\Channels\Markets\APIResponseOfChannelMarket;
use SentDm\Channels\Markets\APIResponseOfListOfChannelMarket;
use SentDm\Channels\Markets\APIResponseOfMarketNumbers;
use SentDm\Channels\Markets\MarketUpdateParams\Body;
use SentDm\Channels\SMS\SMSNumberRequest;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type BodyShape from \SentDm\Channels\Markets\MarketUpdateParams\Body
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 * @phpstan-import-type SMSNumberRequestShape from \SentDm\Channels\SMS\SMSNumberRequest
 */
interface MarketsContract
{
    /**
     * @api
     *
     * @param string $type path param: Sender type, case-insensitive: LOCAL, TOLL_FREE, SHORT_CODE, ALPHANUMERIC, TEN_DLC, MOBILE, 10DLC
     * @param string $channel Path param: Use sms. Other recognized channels return 501.
     * @param string $country path param: Use a two-letter ISO 3166-1 country code
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $type,
        string $channel,
        string $country,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;

    /**
     * @api
     *
     * @param string $type path param: Sender type, case-insensitive: LOCAL, TOLL_FREE, SHORT_CODE, ALPHANUMERIC, TEN_DLC, MOBILE, 10DLC
     * @param string $channel Path param: Use sms. Other recognized channels return 501.
     * @param string $country path param: Use a two-letter ISO 3166-1 country code
     * @param Body|BodyShape $body Body param: Base for v3 request DTOs. The API key is not bound here: CustomerV3AuthenticationHandler reads it from
     * the headers and endpoints read the customer from the CustomerId claim. An endpoint that takes no input
     * uses FastEndpoints' EmptyRequest, because a request DTO with nothing to bind fails on its first request.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $type,
        string $channel,
        string $country,
        Body|array $body,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;

    /**
     * @api
     *
     * @param string $channel Use sms. Other recognized channels return 501.
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $channel,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfListOfChannelMarket;

    /**
     * @api
     *
     * @param string $type path param: Sender type, case-insensitive: LOCAL, TOLL_FREE, SHORT_CODE, ALPHANUMERIC, TEN_DLC, MOBILE, 10DLC
     * @param string $channel Path param: Use sms. Other recognized channels return 501.
     * @param string $country path param: Use a two-letter ISO 3166-1 country code
     * @param list<SMSNumberRequest|SMSNumberRequestShape> $numbers Body param: The numbers, one entry per area code, e.g. [{"area_code": "415", "quantity": 2}, {"quantity": 1}].
     * quantity defaults to 1, and an entry without area_code means any area code. Required.
     *
     * POST adds them to what the market or campaign already asks for; PATCH replaces that list
     * with them, and has to cover every number already held, since none is ever released. The sum of all quantities must not exceed 49.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string|null $campaignID Body param: The campaign to add the numbers to, as campaigns[].id reports it. Required on SMS US TEN_DLC,
     * where every number belongs to a campaign; refused on a market without campaigns.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addNumbers(
        string $type,
        string $channel,
        string $country,
        array $numbers,
        string $idempotencyKey,
        ?string $campaignID = null,
        ?bool $sandbox = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;

    /**
     * @api
     *
     * @param string $type path param: Sender type, case-insensitive: LOCAL, TOLL_FREE, SHORT_CODE, ALPHANUMERIC, TEN_DLC, MOBILE, 10DLC
     * @param string $channel Path param: Use sms. Other recognized channels return 501.
     * @param string $country path param: Use a two-letter ISO 3166-1 country code
     * @param string|null $campaignID query param: Only the numbers of this campaign (US TEN_DLC); all of the market's when absent
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listNumbers(
        string $type,
        string $channel,
        string $country,
        ?string $campaignID = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfMarketNumbers;

    /**
     * @api
     *
     * @param string $type path param: Sender type, case-insensitive: LOCAL, TOLL_FREE, SHORT_CODE, ALPHANUMERIC, TEN_DLC, MOBILE, 10DLC
     * @param string $channel Path param: Use sms. Other recognized channels return 501.
     * @param string $country path param: Use a two-letter ISO 3166-1 country code
     * @param list<SMSNumberRequest|SMSNumberRequestShape> $numbers Body param: The numbers, one entry per area code, e.g. [{"area_code": "415", "quantity": 2}, {"quantity": 1}].
     * quantity defaults to 1, and an entry without area_code means any area code. Required.
     *
     * POST adds them to what the market or campaign already asks for; PATCH replaces that list
     * with them, and has to cover every number already held, since none is ever released. The sum of all quantities must not exceed 49.
     * @param string|null $campaignID Body param: The campaign to add the numbers to, as campaigns[].id reports it. Required on SMS US TEN_DLC,
     * where every number belongs to a campaign; refused on a market without campaigns.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function replaceNumbers(
        string $type,
        string $channel,
        string $country,
        array $numbers,
        ?string $campaignID = null,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;
}
