<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Contracts\BaseResponse;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\UsersRawContract;
use SentDm\Users\APIResponseOfUser;
use SentDm\Users\APIResponseOfUsersList;
use SentDm\Users\UserInviteParams;
use SentDm\Users\UserListParams;
use SentDm\Users\UserRemoveParams;
use SentDm\Users\UserRetrieveParams;
use SentDm\Users\UserUpdateRoleParams;

/**
 * The people who can sign in to your organization, and what each may do.
 *
 * Users are dashboard access and nothing else — they do not send, and removing one does not affect traffic. An API key is not a user: it belongs to the organization or to a sender profile, so revoking a person's access leaves your integration running.
 *
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class UsersRawService implements UsersRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieves detailed information about a specific user in an organization or profile. Requires developer role or higher.
     *
     * @param string $userID User ID from route parameter
     * @param array{xProfileID?: string}|UserRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfUser>
     *
     * @throws APIException
     */
    public function retrieve(
        string $userID,
        array|UserRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UserRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v3/users/%1$s', $userID],
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfUser::class,
        );
    }

    /**
     * @api
     *
     * Retrieves all users who have access to the organization or profile identified by the API key, including their roles and status. Shows invited users (pending acceptance) and active users. Requires developer role or higher.
     *
     * @param array{xProfileID?: string}|UserListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfUsersList>
     *
     * @throws APIException
     */
    public function list(
        array|UserListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UserListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v3/users',
            headers: Util::array_transform_keys(
                $parsed,
                ['xProfileID' => 'x-profile-id']
            ),
            options: $options,
            convert: APIResponseOfUsersList::class,
        );
    }

    /**
     * @api
     *
     * Sends an invitation to a user to join the organization or profile with a specific role. Requires admin role: a signed-in admin, or an API key issued with the admin role. The user will receive an invitation email with a token to accept. Invitation tokens expire after 7 days. Inviting someone whose invitation is still pending sends it again with the role given; an email that is already an active member is refused with 409, and their role is changed with PATCH /v3/users/{userId}.
     *
     * @param array{
     *   email?: string,
     *   name?: string,
     *   role?: string,
     *   sandbox?: bool,
     *   idempotencyKey?: string,
     *   xProfileID?: string,
     * }|UserInviteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfUser>
     *
     * @throws APIException
     */
    public function invite(
        array|UserInviteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UserInviteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v3/users',
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfUser::class,
        );
    }

    /**
     * @api
     *
     * Removes a user's access to an organization or profile. Requires admin role: a signed-in admin, or an API key issued with the admin role. You cannot remove yourself or remove the last admin.
     *
     * @param string $userID Path param: User ID from route parameter
     * @param array{sandbox?: bool, xProfileID?: string}|UserRemoveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<mixed>
     *
     * @throws APIException
     */
    public function remove(
        string $userID,
        array|UserRemoveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UserRemoveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['xProfileID' => 'x-profile-id'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v3/users/%1$s', $userID],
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
     * @api
     *
     * Updates a user's role in the organization or profile. Requires admin role: a signed-in admin, or an API key issued with the admin role. You cannot change your own role or demote the last admin.
     *
     * @param string $userID Path param: User ID from route parameter
     * @param array{
     *   role?: string, sandbox?: bool, idempotencyKey?: string, xProfileID?: string
     * }|UserUpdateRoleParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIResponseOfUser>
     *
     * @throws APIException
     */
    public function updateRole(
        string $userID,
        array|UserUpdateRoleParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UserUpdateRoleParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'idempotencyKey' => 'Idempotency-Key', 'xProfileID' => 'x-profile-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'patch',
            path: ['v3/users/%1$s', $userID],
            headers: Util::array_transform_keys(
                array_intersect_key($parsed, array_flip(array_keys($header_params))),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params))
            ),
            options: $options,
            convert: APIResponseOfUser::class,
        );
    }
}
