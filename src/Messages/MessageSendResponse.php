<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Webhooks\APIMeta;
use SentDm\Webhooks\ErrorDetail;

/**
 * Standard API response envelope for all v3 endpoints.
 *
 * @phpstan-import-type MessageSendResultShape from \SentDm\Messages\MessageSendResult
 * @phpstan-import-type APIMetaShape from \SentDm\Webhooks\APIMeta
 * @phpstan-import-type ErrorDetailShape from \SentDm\Webhooks\ErrorDetail
 *
 * @phpstan-type MessageSendResponseShape = array{
 *   data: MessageSendResult|MessageSendResultShape,
 *   meta: APIMeta|APIMetaShape,
 *   success: bool,
 *   error?: null|ErrorDetail|ErrorDetailShape,
 * }
 */
final class MessageSendResponse implements BaseModel
{
    /** @use SdkModel<MessageSendResponseShape> */
    use SdkModel;

    /**
     * The result of a multi-recipient send.
     *
     * Declared here rather than in the service layer. POST /v3/messages used to publish
     * MessageSendResult — a type in Common.Services.Messaging.Contracts — so the public contract was
     * whatever the send service happened to return, and changing that service for an internal reason changed the
     * API. The service keeps its result; this is what a caller sees, and the mapping between them is a decision the
     * endpoint makes.
     *
     * The shape of an immediate send: it never has a scheduled_at key. A send that carried
     * scheduled_at is a ScheduledSendMessageResponse, and the endpoint decides which of the two to
     * answer with. From always returns this type.
     */
    #[Required]
    public MessageSendResult $data;

    /**
     * Request and response metadata.
     */
    #[Required]
    public APIMeta $meta;

    /**
     * Indicates whether the request was successful.
     */
    #[Required]
    public bool $success;

    /**
     * Error information.
     */
    #[Optional(nullable: true)]
    public ?ErrorDetail $error;

    /**
     * `new MessageSendResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessageSendResponse::with(data: ..., meta: ..., success: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessageSendResponse)->withData(...)->withMeta(...)->withSuccess(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param MessageSendResult|MessageSendResultShape $data
     * @param APIMeta|APIMetaShape $meta
     * @param ErrorDetail|ErrorDetailShape|null $error
     */
    public static function with(
        MessageSendResult|array $data,
        APIMeta|array $meta,
        bool $success,
        ErrorDetail|array|null $error = null,
    ): self {
        $self = new self;

        $self['data'] = $data;
        $self['meta'] = $meta;
        $self['success'] = $success;

        null !== $error && $self['error'] = $error;

        return $self;
    }

    /**
     * The result of a multi-recipient send.
     *
     * Declared here rather than in the service layer. POST /v3/messages used to publish
     * MessageSendResult — a type in Common.Services.Messaging.Contracts — so the public contract was
     * whatever the send service happened to return, and changing that service for an internal reason changed the
     * API. The service keeps its result; this is what a caller sees, and the mapping between them is a decision the
     * endpoint makes.
     *
     * The shape of an immediate send: it never has a scheduled_at key. A send that carried
     * scheduled_at is a ScheduledSendMessageResponse, and the endpoint decides which of the two to
     * answer with. From always returns this type.
     *
     * @param MessageSendResult|MessageSendResultShape $data
     */
    public function withData(MessageSendResult|array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }

    /**
     * Request and response metadata.
     *
     * @param APIMeta|APIMetaShape $meta
     */
    public function withMeta(APIMeta|array $meta): self
    {
        $self = clone $this;
        $self['meta'] = $meta;

        return $self;
    }

    /**
     * Indicates whether the request was successful.
     */
    public function withSuccess(bool $success): self
    {
        $self = clone $this;
        $self['success'] = $success;

        return $self;
    }

    /**
     * Error information.
     *
     * @param ErrorDetail|ErrorDetailShape|null $error
     */
    public function withError(ErrorDetail|array|null $error): self
    {
        $self = clone $this;
        $self['error'] = $error;

        return $self;
    }
}
