<?php

declare(strict_types=1);

namespace SentDm\Services\Profiles;

use SentDm\Client;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\Profiles\Campaigns\APIResponseOfBrandCampaign;
use SentDm\Profiles\Campaigns\APIResponseOfListOfBrandCampaign;
use SentDm\Profiles\Campaigns\CampaignData;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\Profiles\CampaignsContract;

/**
 * **Deprecated — use Sender Profiles.**.
 *
 * The original profile resource, kept because it has live callers. It still works, and its replacement is `/v3/sender-profiles`, which takes the identity and the campaign in one call instead of across three.
 *
 * New integrations should not start here.
 *
 * @phpstan-import-type CampaignDataShape from \SentDm\Profiles\Campaigns\CampaignData
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class CampaignsService implements CampaignsContract
{
    /**
     * @api
     */
    public CampaignsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CampaignsRawService($client);
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Creates a new campaign scoped under the brand of the specified profile. Each campaign must include at least one use case with sample messages.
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
    ): APIResponseOfBrandCampaign {
        $params = Util::removeNulls(
            [
                'campaign' => $campaign,
                'sandbox' => $sandbox,
                'idempotencyKey' => $idempotencyKey,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($profileID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Updates an existing campaign under the brand of the specified profile. Once the campaign has been submitted to TCR its volume can no longer move between low volume (under 2,000 messages a day) and high volume.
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
    ): APIResponseOfBrandCampaign {
        $params = Util::removeNulls(
            [
                'profileID' => $profileID,
                'campaign' => $campaign,
                'sandbox' => $sandbox,
                'idempotencyKey' => $idempotencyKey,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($campaignID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Retrieves all campaigns linked to the profile's brand, including use cases and sample messages. A profile with inherit_tcr_campaign=true gets its organization's campaigns and, beside them, any campaign of its own (added with POST /v3/channels/sms/US/TEN_DLC/campaigns); `isInherited` says which is which.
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
    ): APIResponseOfListOfBrandCampaign {
        $params = Util::removeNulls(['xProfileID' => $xProfileID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($profileID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Deletes a campaign from the profile's own brand. A profile with only an inherited brand can list campaigns but gets 404 here. Numbers are detached before deregistration. If some remain bound, the campaign stays and the request can return 400 with other numbers already detached. Check assignments before retrying.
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
    ): mixed {
        $params = Util::removeNulls(
            [
                'profileID' => $profileID,
                'sandbox' => $sandbox,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($campaignID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
