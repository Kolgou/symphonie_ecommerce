<?php

namespace App\Service;

use App\Entity\Order;
use Stripe\StripeClient;

class StripePaymentService
{
    public function __construct(
        private readonly StripeClient $stripeClient,
        private readonly string $stripeSecretKey,
        private readonly string $environment,
    ) {
    }

    public function createCheckoutSession(Order $order): array
    {
        if ('test' === $this->environment || str_starts_with($this->stripeSecretKey, 'sk_test_')) {
            return [
                'id' => sprintf('cs_test_%d', $order->getId() ?? random_int(1000, 9999)),
                'url' => '/cart/paid/' . ($order->getId() ?? 0),
                'mode' => 'fake',
            ];
        }

        $lineItems = [];
        foreach ($order->getItems() as $item) {
            $lineItems[] = [
                'quantity' => $item->getQuantity(),
                'price_data' => [
                    'currency' => 'eur',
                    'unit_amount' => (int) ((float) $item->getUnitPrice() * 100),
                    'product_data' => ['name' => sprintf('%s - %s', $item->getSweatshirt()->getName(), $item->getSize())],
                ],
            ];
        }

        $session = $this->stripeClient->checkout->sessions->create([
            'mode' => 'payment',
            'success_url' => 'http://localhost/cart/paid/' . $order->getId(),
            'cancel_url' => 'http://localhost/cart',
            'line_items' => $lineItems,
        ]);

        return ['id' => $session->id, 'url' => $session->url, 'mode' => 'stripe'];
    }
}