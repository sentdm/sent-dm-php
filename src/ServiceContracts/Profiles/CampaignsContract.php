<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Profiles;

use SentDm\Core\Exceptions\APIException;
use SentDm\Profiles\Campaigns\APIResponseOfBrandCampaign;
use SentDm\Profiles\Campaigns\APIResponseOfListOfBrandCampaign;
use SentDm\Profiles\Campaigns\CampaignData;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type CampaignDataShape from \SentDm\Profiles\Campaigns\CampaignData
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface CampaignsContract
{
    /**
     * @deprecated
     *
     * @api
     *
     * @param string $profileID Path param: Profile ID from route
     * @param CampaignData|CampaignDataShape $campaign Body param: Campaign data for create or update operation
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $profileID,
        CampaignData|array $campaign,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfBrandCampaign;

    /**
     * @deprecated
     *
     * @api
     *
     * @param string $campaignID Path param: Campaign ID from route
     * @param string $profileID Path param: Profile ID from route
     * @param CampaignData|CampaignDataShape $campaign Body param: Campaign data for create or update operation
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $campaignID,
        string $profileID,
        CampaignData|array $campaign,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfBrandCampaign;

    /**
     * @deprecated
     *
     * @api
     *
     * @param string $profileID Profile ID from route
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function list(
        string $profileID,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfListOfBrandCampaign;

    /**
     * @deprecated
     *
     * @api
     *
     * @param string $campaignID Path param: Campaign ID from route parameter
     * @param string $profileID Path param: Profile ID from route parameter
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $campaignID,
        string $profileID,
        ?bool $sandbox = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
