<?php

namespace Tests\Services;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SentDm\Client;
use SentDm\Core\Util;
use SentDm\Messages\APIResponseOfCancelledMessage;
use SentDm\Messages\APIResponseOfMessage;
use SentDm\Messages\APIResponseOfMessageActivities;
use SentDm\Messages\MessageSendResponse;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class MessagesTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testCancel(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->cancel(
            '8ba7b830-9dad-11d1-80b4-00c04fd430c8'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfCancelledMessage::class, $result);
    }

    #[Test]
    public function testResend(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->resend(
            '8ba7b830-9dad-11d1-80b4-00c04fd430c8'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(MessageSendResponse::class, $result);
    }

    #[Test]
    public function testRetrieveActivities(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->retrieveActivities(
            '8ba7b830-9dad-11d1-80b4-00c04fd430c8'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfMessageActivities::class, $result);
    }

    #[Test]
    public function testRetrieveStatus(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->retrieveStatus(
            '8ba7b830-9dad-11d1-80b4-00c04fd430c8'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfMessage::class, $result);
    }

    #[Test]
    public function testSend(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->send(
            body: [
                'template' => [
                    'id' => '7ba7b820-9dad-11d1-80b4-00c04fd430c8',
                    'name' => 'order_confirmation',
                    'parameters' => ['name' => 'John Doe', 'order_id' => '12345'],
                ],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(MessageSendResponse::class, $result);
    }

    #[Test]
    public function testSendWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->messages->send(
            body: [
                'sandbox' => true,
                'template' => [
                    'id' => '7ba7b820-9dad-11d1-80b4-00c04fd430c8',
                    'name' => 'order_confirmation',
                    'parameters' => ['name' => 'John Doe', 'order_id' => '12345'],
                    'slug' => 'slug',
                ],
                'agentID' => null,
                'channel' => ['sms', 'whatsapp'],
                'channels' => [
                    'foo' => [
                        [
                            'country' => 'country',
                            'from' => ['S?oC"5"7pRt9'],
                            'strategy' => 'strategy',
                        ],
                    ],
                ],
                'mediaURLs' => ['string'],
                'scheduledAt' => null,
                'subject' => null,
                'text' => null,
                'to' => ['+14155551234', '+14155555678'],
            ],
            idempotencyKey: 'req_abc123_retry1',
            xProfileID: '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(MessageSendResponse::class, $result);
    }
}
