<?php

namespace Tests\Services\Channels\SMS;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SentDm\Channels\Markets\APIResponseOfChannelMarket;
use SentDm\Channels\SMS\TenDlc\TenDlcListCampaignsResponse;
use SentDm\Client;
use SentDm\Core\Util;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class TenDlcTest extends TestCase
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
    public function testAddCampaign(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->channels->sms->tenDlc->addCampaign(
            body: [
                'description' => 'Appointment reminders for patients who opted in when booking.',
                'helpKeywords' => 'HELP',
                'helpMessage' => 'Example Clinic: Call +12125550100 for help. Reply STOP to opt out.',
                'messageFlow' => 'Patients opt in on the booking form by checking a consent box.',
                'optInKeywords' => 'START',
                'optInMessage' => 'Example Clinic: You are subscribed to reminders. Reply STOP to opt out.',
                'optOutKeywords' => 'STOP',
                'optOutMessage' => 'Example Clinic: You have unsubscribed from reminders.',
                'privacyPolicyLink' => 'https://example.com/privacy',
                'termsAndConditionsLink' => 'https://example.com/terms',
                'useCases' => [
                    [
                        'sampleMessages' => [
                            'Reminder: your appointment is tomorrow at 10:00. Reply STOP to opt out.',
                        ],
                        'useCase' => 'ACCOUNT_NOTIFICATION',
                    ],
                ],
                'volume' => '1000',
            ],
            idempotencyKey: 'req_abc123_retry1',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfChannelMarket::class, $result);
    }

    #[Test]
    public function testAddCampaignWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->channels->sms->tenDlc->addCampaign(
            body: [
                'description' => 'Appointment reminders for patients who opted in when booking.',
                'helpKeywords' => 'HELP',
                'helpMessage' => 'Example Clinic: Call +12125550100 for help. Reply STOP to opt out.',
                'messageFlow' => 'Patients opt in on the booking form by checking a consent box.',
                'optInKeywords' => 'START',
                'optInMessage' => 'Example Clinic: You are subscribed to reminders. Reply STOP to opt out.',
                'optOutKeywords' => 'STOP',
                'optOutMessage' => 'Example Clinic: You have unsubscribed from reminders.',
                'privacyPolicyLink' => 'https://example.com/privacy',
                'termsAndConditionsLink' => 'https://example.com/terms',
                'useCases' => [
                    [
                        'sampleMessages' => [
                            'Reminder: your appointment is tomorrow at 10:00. Reply STOP to opt out.',
                        ],
                        'useCase' => 'ACCOUNT_NOTIFICATION',
                    ],
                ],
                'volume' => '1000',
                'sandbox' => false,
            ],
            idempotencyKey: 'req_abc123_retry1',
            xProfileID: '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfChannelMarket::class, $result);
    }

    #[Test]
    public function testListCampaigns(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->channels->sms->tenDlc->listCampaigns();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TenDlcListCampaignsResponse::class, $result);
    }

    #[Test]
    public function testUpdateCampaign(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->channels->sms->tenDlc->updateCampaign(
            '3f2a6c1e-8b4d-4e2a-9c7f-1d5b0a9e4c21',
            body: []
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfChannelMarket::class, $result);
    }

    #[Test]
    public function testUpdateCampaignWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->channels->sms->tenDlc->updateCampaign(
            '3f2a6c1e-8b4d-4e2a-9c7f-1d5b0a9e4c21',
            body: [
                'description' => 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'helpKeywords' => 'help_keywords',
                'helpMessage' => 'Example Clinic: for help call +1 212 555 0100. Reply STOP to opt out.',
                'messageFlow' => 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
                'optInKeywords' => 'opt_in_keywords',
                'optInMessage' => 'xxxxxxxxxxxxxxxxxxxx',
                'optOutKeywords' => 'opt_out_keywords',
                'optOutMessage' => 'xxxxxxxxxxxxxxxxxxxx',
                'privacyPolicyLink' => 'privacy_policy_link',
                'sandbox' => false,
                'termsAndConditionsLink' => 'terms_and_conditions_link',
                'useCases' => [
                    ['sampleMessages' => [(object) []], 'useCase' => 'MARKETING'],
                ],
                'volume' => 'volume',
            ],
            idempotencyKey: 'req_abc123_retry1',
            xProfileID: '182bd5e5-6e1a-4fe4-a799-aa6d9a6ab26e',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(APIResponseOfChannelMarket::class, $result);
    }
}
