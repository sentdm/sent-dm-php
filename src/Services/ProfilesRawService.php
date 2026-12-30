<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\Profiles\APIResponseOfProfileCompletionResult;
use SentDm\Profiles\APIResponseOfProfileDetail;
use SentDm\Profiles\APIResponseOfProfilesList;
use SentDm\Profiles\BillingContactInfo;
use SentDm\Profiles\BrandsBrandData;
use SentDm\Profiles\PaymentDetails;
use SentDm\Profiles\ProfileCompleteParams;
use SentDm\Profiles\ProfileCreateParams;
use SentDm\Profiles\ProfileCreateParams\WhatsappBusinessAccount;
use SentDm\Profiles\ProfileDeleteParams;
use SentDm\Profiles\ProfileListParams;
use SentDm\Profiles\ProfileRetrieveParams;
use SentDm\Profiles\ProfileUpdateParams;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\ProfilesRawContract;

/**
 * **Deprecated — use Sender Profiles.**.
 *
 * The original profile resource, kept because it has live callers. It still works, and its replacement is `/v3/sender-profiles`, which takes the identity and the campaign in one call instead of across three.
 *
 * New integrations should not start here.
 *
 * @phpstan-import-type WhatsappBusinessAccountShape from \SentDm\Profiles\ProfileCreateParams\WhatsappBusinessAccount
 * @phpstan-import-type BillingContactInfoShape from \SentDm\Profiles\BillingContactInfo
 * @phpstan-import-type BrandsBrandDataShape from \SentDm\Profiles\BrandsBrandData
 * @phpstan-import-type PaymentDetailsShape from \SentDm\Profiles\PaymentDetails
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class ProfilesRawService implements ProfilesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Creates a new sender profile within an organization. Profiles represent different brands, departments, or use cases, each with their own messaging configuration and settings. Requires admin role in the organization: a signed-in admin, or an API key issued with the admin role.
     *
     * ## WhatsApp Business Account
     *
     * To connect WhatsApp, provide `whatsapp_business_account` with `waba_id` and `access_token`. You can also supply `phone_number_id` for an existing number. Obtain these from Meta Business Manager by creating a System User with `whatsapp_business_messaging` and `whatsapp_business_management` permissions. With a number, Sent’s Meta app must be subscribed to the account’s webhooks: Sent subscribes it with your `access_token`, which has to be issued for Sent’s app. The request fails when the subscription cannot be confirmed.
     *
     * Omit the object to create a profile without WhatsApp. The organization’s account is never inherited. Only creation with credentials returns a live `waba_id`. Profile reads and updates omit it. Sandbox creation can return a placeholder ID.
     *
     * ## Brand
     *
     * Include the optional `brand` field to create the brand for this profile at the same time. Cannot be used when `inherit_tcr_brand` is `true`.
     *
     * ## Payment Details
     *
     * `billing_model` defaults to `profile`. Explicit `profile` and `profile_and_organization` require `billing_contact` for validation. This legacy route does not save an invoice recipient or register a card. Omit `payment_details` and manage payment methods in the dashboard.
     *
     * @param array{
     *   allowContactSharing?: bool|null,
     *   allowTemplateSharing?: bool|null,
     *   billingContact?: BillingContactInfo|BillingContactInfoShape|null,
     *   billingModel?: string|null,
     *   brand?: BrandsBrandData|BrandsBrandDataShape|null,
     *   description?: string|null,
     *   icon?: string|null,
     *   inheritContacts?: bool|null,
     *   inheritTcrBrand?: bool|null,
     *   inheritTcrCampaign?: bool|null,
     *   inheritTemplates?: bool|null,
     *   name?: string,
     *   paymentDetails?: PaymentDetails|PaymentDetailsShape|null,
     *   sandbox?: bool,
     *   shortName?: string|null,
     *   whatsappBusinessAccount?: WhatsappBusinessAccount|WhatsappBusinessAccountShape|null,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|ProfileCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfProfileDetail>
     *
     * @throws APIException
     */
    public function create(
        array|ProfileCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v3/profiles',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfProfileDetail::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Retrieves detailed information about a specific sender profile within an organization, including brand and KYC information if a brand has been configured.
     *
     * @param string $profileID Profile ID from route parameter
     * @param array{xProfileID?: string}|ProfileRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfProfileDetail>
     *
     * @throws APIException
     */
    public function retrieve(
        string $profileID,
        array|ProfileRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/profiles/%1$s', $profileID],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfProfileDetail::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Updates a profile's configuration and settings. Requires admin role in the organization: a signed-in admin, or an API key issued with the admin role. Supply at least one supported change. An SMS number can be changed on its own. Number transfers involve separate operations. If release or association fails, other profile edits may already be saved and the old number may have been released. Check assignments before retrying. Replace an existing US SMS sender with a US number. Without a US sender, a first non-US assignment adds a sender in that market and `sending_phone_number` stays null. Check `GET /v3/channels/sms` for market senders. A number being released cannot be the final sender on the other channel. A WhatsApp-only change cannot release a number used by SMS in any market, MMS or voice. Configure WhatsApp on the profile before assigning a WhatsApp number. Changing the number clears its old Meta phone number ID. The new number needs registration before it can send. An empty `sending_phone_number` releases the current US sender when paired with another supported edit. Empty input alone returns 400. Whitespace alone is ignored. Set `short_name` to `""` to clear it. Omission, null and whitespace-only input leave it unchanged.
     *
     * ## Brand Management
     *
     * Include the optional `brand` field to create or update the brand associated with this profile. The brand holds KYC and TCR compliance data (legal business info, contact details, messaging vertical). Once a brand has been submitted to TCR it cannot be modified. Setting `inherit_tcr_brand: true` and providing `brand` in the same request is not allowed.
     *
     * ## Payment Details
     *
     * Only `billing_model` changes billing. Switching to `profile` or `profile_and_organization` requires `billing_contact`. It is validated for compatibility but does not change the invoice recipient. A change of payer returns `400` while the current payer has a negative balance. Sandbox checks billing transitions only for an existing profile you administer in this organization, and does not check the payer's balance: a change it accepts can still return `400` live. A request with only `billing_contact` returns `400`. Do not send `payment_details`: this route does not register a card. Manage payment methods in the dashboard.
     *
     * ## Deprecated fields
     *
     * `sending_phone_number_profile_id` and `sending_whatsapp_number_profile_id` are **accepted and ignored**. Sender borrowing is gone: a profile cannot send from another profile's number, because two profiles behind one sender makes an inbound reply and a delivery receipt ambiguous about whose they are.
     *
     * Neither field counts as a change. Sending only retired fields returns `400`. Both read back as `null`.
     *
     * Give the profile a sender of its own instead — `POST /v3/channels/sms` or `POST /v3/channels/whatsapp`, sent with the `x-profile-id` header naming it.
     *
     * @param string $profileID Path param: Profile ID from route parameter
     * @param array{
     *   allowContactSharing?: bool|null,
     *   allowNumberChangeDuringOnboarding?: bool|null,
     *   allowTemplateSharing?: bool|null,
     *   billingContact?: BillingContactInfo|BillingContactInfoShape|null,
     *   billingModel?: string|null,
     *   brand?: BrandsBrandData|BrandsBrandDataShape|null,
     *   description?: string|null,
     *   icon?: string|null,
     *   inheritContacts?: bool|null,
     *   inheritTcrBrand?: bool|null,
     *   inheritTcrCampaign?: bool|null,
     *   inheritTemplates?: bool|null,
     *   name?: string|null,
     *   paymentDetails?: PaymentDetails|PaymentDetailsShape|null,
     *   sandbox?: bool,
     *   sendingPhoneNumber?: string|null,
     *   sendingPhoneNumberProfileID?: string|null,
     *   sendingWhatsappNumberProfileID?: string|null,
     *   shortName?: string|null,
     *   whatsappPhoneNumber?: string|null,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|ProfileUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfProfileDetail>
     *
     * @throws APIException
     */
    public function update(
        string $profileID,
        array|ProfileUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v3/profiles/%1$s', $profileID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfProfileDetail::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Retrieves all sender profiles within an organization, including brand information for each profile. Profiles represent different brands, departments, or use cases within an organization, each with their own messaging configuration. When authenticated as a specific sender profile, only that profile is returned.
     *
     * @param array{xProfileID?: string}|ProfileListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfProfilesList>
     *
     * @throws APIException
     */
    public function list(
        array|ProfileListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/profiles',
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfProfilesList::class,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Soft deletes a sender profile. The profile will be marked as deleted but data is retained. Resource cleanup is best effort. Numbers may remain assigned. WhatsApp deregistration is attempted only for the last live account using the number. Requires admin role in the organization: a signed-in admin, or an API key issued with the admin role.
     *
     * A number it holds that your WhatsApp Business Account still carries refuses the delete with a `409 CONFLICT_012`, and nothing is deleted: the number would return to our shared inventory while Meta still routes WhatsApp to it, and only you can take it off the account — deregister **and** delete it in WhatsApp Manager, then try again. A `409 CONFLICT_013` means the account could not be read, so we cannot tell.
     *
     * @param string $profileID Path param: Profile ID from route parameter
     * @param array{sandbox?: bool, xProfileID?: string}|ProfileDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function delete(
        string $profileID,
        array|ProfileDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['xProfileID' => 'x-profile-id'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v3/profiles/%1$s', $profileID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: null,
        );
    }

    /**
     * @deprecated
     *
     * @api
     *
     * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
     *
     * Checks setup prerequisites in order. A failure returns 400 at that step; correct it and retry to check the remaining steps. An already onboarded profile that passes the initial checks returns 200. Otherwise a successful request returns 202 and starts background provisioning. Sent attempts to report the outcome to `webHookUrl`. A 202 does not guarantee activation or callback delivery.
     *
     * Requires admin role: a signed-in admin, or an API key issued with the admin role. The key can be the organization's or the profile's own, and its account must be an admin or owner of the profile, or of the organization it belongs to. The key a new profile is issued is a developer key and is refused.
     *
     * Live setup checks the following prerequisites. The last check applies only to profiles that still need onboarding. Sandbox returns a simulated 202 after access checks and skips provisioning.
     *
     * - Profile must have a name, short name, and description (short name max 50 characters, description max 5000)
     * - webHookUrl must be supplied on the request
     * - A KYC form submission is required
     * - A brand is required, either on the profile or inherited from the parent organization
     * - TCR applications must have at least one campaign, own or inherited
     * - Main destinations outside the US must satisfy the applicable document groups
     * - TCR applications must state whether they inherit the organization's TCR brand and campaign
     *
     * Outcome:
     * - Successful onboarding sets the profile's public status to `approved`. Check the brand, campaigns and channels separately for registration and availability.
     * - A profile can complete setup without WhatsApp.
     * - If the callback does not arrive, read the profile before retrying. A failed attempt can leave some setup steps complete.
     *
     * @param string $profileID Path param: Profile ID from route
     * @param array{
     *   webHookURL: string,
     *   sandbox?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|ProfileCompleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfProfileCompletionResult>
     *
     * @throws APIException
     */
    public function complete(
        string $profileID,
        array|ProfileCompleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProfileCompleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v3/profiles/%1$s/complete', $profileID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfProfileCompletionResult::class,
        );
    }
}
