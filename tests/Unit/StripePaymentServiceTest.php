<?php

namespace App\Tests\Unit;

use App\Entity\Order;
use App\Service\StripePaymentService;
use PHPUnit\Framework\TestCase;
use Stripe\StripeClient;

class StripePaymentServiceTest extends TestCase
{
    public function testFakeCheckoutSessionIsReturnedInTestMode(): void
    {
        $stripeClient = $this->createMock(StripeClient::class);
        $service = new StripePaymentService($stripeClient, 'test');

        $order = new Order();
        $result = $service->createCheckoutSession($order);

        self::assertSame('fake', $result['mode']);
        self::assertStringStartsWith('/cart/paid/', $result['url']);
    }
}