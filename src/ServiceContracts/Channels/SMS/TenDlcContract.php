<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Channels\SMS;

use SentDm\Channels\Markets\APIResponseOfChannelMarket;
use SentDm\Channels\SMS\TenDlc\TenDlcAddCampaignParams\Body;
use SentDm\Channels\SMS\TenDlc\TenDlcListCampaignsResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type BodyShape from \SentDm\Channels\SMS\TenDlc\TenDlcAddCampaignParams\Body
 * @phpstan-import-type BodyShape from \SentDm\Channels\SMS\TenDlc\TenDlcUpdateCampaignParams\Body as BodyShape1
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface TenDlcContract
{
    /**
     * @api
     *
     * @param Body|BodyShape $body Body param: The campaign's fields, at the top level. Reuse an `Idempotency-Key` on identical retries to replay a stored success.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function addCampaign(
        Body|array $body,
        string $idempotencyKey,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;

    /**
     * @api
     *
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listCampaigns(
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): TenDlcListCampaignsResponse;

    /**
     * @api
     *
     * @param string $campaignID Path param: The campaign: its id in the market's compliance.campaigns.
     * @param \SentDm\Channels\SMS\TenDlc\TenDlcUpdateCampaignParams\Body|BodyShape1 $body Body param: The fields to change, at the top level. Partial: a field left out keeps its value.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function updateCampaign(
        string $campaignID,
        \SentDm\Channels\SMS\TenDlc\TenDlcUpdateCampaignParams\Body|array $body,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfChannelMarket;
}
