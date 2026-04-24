<?php

namespace App\Service;

use App\Entity\Sweatshirt;
use App\Repository\SweatshirtRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class CartService
{
    private const SESSION_KEY = 'stubborn_cart';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly SweatshirtRepository $sweatshirtRepository,
    ) {
    }

    public function getItems(): array
    {
        $items = $this->session()->get(self::SESSION_KEY, []);
        $cart = [];

        foreach ($items as $key => $quantity) {
            [$productId, $size] = explode(':', $key);
            $sweatshirt = $this->sweatshirtRepository->find((int) $productId);

            if (!$sweatshirt instanceof Sweatshirt) {
                continue;
            }

            $cart[] = [
                'key' => $key,
                'sweatshirt' => $sweatshirt,
                'size' => $size,
                'quantity' => (int) $quantity,
                'subtotal' => (float) $sweatshirt->getPrice() * (int) $quantity,
            ];
        }

        return $cart;
    }

    public function add(Sweatshirt $sweatshirt, string $size, int $quantity = 1): void
    {
        $key = $this->makeKey($sweatshirt->getId(), $size);
        $items = $this->session()->get(self::SESSION_KEY, []);
        $items[$key] = ($items[$key] ?? 0) + $quantity;
        $this->session()->set(self::SESSION_KEY, $items);
    }

    public function remove(Sweatshirt $sweatshirt, string $size): void
    {
        $items = $this->session()->get(self::SESSION_KEY, []);
        unset($items[$this->makeKey($sweatshirt->getId(), $size)]);
        $this->session()->set(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        $this->session()->remove(self::SESSION_KEY);
    }

    public function getTotal(): float
    {
        $total = 0.0;

        foreach ($this->getItems() as $item) {
            $total += $item['subtotal'];
        }

        return $total;
    }

    private function makeKey(?int $productId, string $size): string
    {
        return sprintf('%d:%s', $productId ?? 0, strtoupper($size));
    }

    private function session(): SessionInterface
    {
        return $this->requestStack->getSession();
    }
}