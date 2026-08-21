<?php

declare(strict_types=1);

namespace Sanadwa\WhatsApp\Tests\Unit;

use Sanadwa\WhatsApp\Resources\Webhooks;
use Sanadwa\WhatsApp\TestFixtures;
use Sanadwa\WhatsApp\Tests\TestCase;

final class WebhookVerificationTest extends TestCase
{
    public function test_it_verifies_a_signed_message_sent_webhook(): void
    {
        $fixture = TestFixtures::createMessageSentFixture();

        $result = Webhooks::verify(
            $fixture['rawBody'],
            $fixture['signature'],
            $fixture['secret'],
        );

        self::assertTrue($result->valid);
        self::assertSame('message.sent', $result->event->type);
        self::assertSame('template', $result->event->data['messageType']);
    }

    public function test_it_rejects_an_invalid_webhook_signature(): void
    {
        $fixture = TestFixtures::createTextMessageSentFixture();

        $result = Webhooks::verify(
            $fixture['rawBody'],
            'sha256='.str_repeat('0', 64),
            $fixture['secret'],
        );

        self::assertFalse($result->valid);
        self::assertSame('signature_mismatch', $result->reason);
    }
}
