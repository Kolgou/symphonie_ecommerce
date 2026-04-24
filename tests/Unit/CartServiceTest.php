<?php

namespace App\Tests\Unit;

use App\Entity\Sweatshirt;
use App\Repository\SweatshirtRepository;
use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class CartServiceTest extends TestCase
{
    public function testCartTotalsAndRemoval(): void
    {
        $session = new Session(new MockArraySessionStorage());
        $session->start();

        $product = new Sweatshirt();
        $product->setName('Blackbelt')->setPrice('29.90')->setImagePath('images/blackbelt.svg')->setStockBySize(['XS' => 2, 'S' => 2, 'M' => 2, 'L' => 2, 'XL' => 2]);
        $this->setEntityId($product, 1);

        $repository = $this->createMock(SweatshirtRepository::class);
        $repository->method('find')->with(1)->willReturn($product);

        $cart = new CartService($session, $repository);
        $cart->add($product, 'M', 2);

        self::assertSame(2, $cart->getItems()[0]['quantity']);
        self::assertEquals(59.8, $cart->getTotal());

        $cart->remove($product, 'M');
        self::assertSame([], $cart->getItems());
    }

    private function setEntityId(object $entity, int $id): void
    {
        $reflection = new \ReflectionProperty($entity, 'id');
        $reflection->setAccessible(true);
        $reflection->setValue($entity, $id);
    }
}