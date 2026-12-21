<?php

namespace App\Tests\Unit;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

class CartServiceTest extends TestCase
{
    // Crée un CartService avec une session en mémoire
    private function makeCart(): array
    {
        $session = new Session(new MockArraySessionStorage());
        $stack = $this->createMock(RequestStack::class);
        $stack->method('getSession')->willReturn($session);
        return [new CartService($stack), $session];
    }

    // Test 1 : ajout d'un article
    public function testAddIncrementsQuantity(): void
    {
        [$cart, $session] = $this->makeCart();
        $cart->add(1, 'M');
        $cart->add(1, 'M');
        $this->assertSame(['1_M' => 2], $session->get('cart'));
    }

    // Test 2 : suppression d'un article
    public function testRemoveItem(): void
    {
        [$cart, $session] = $this->makeCart();
        $session->set('cart', ['1_M' => 2, '2_L' => 1]);
        $cart->remove(1, 'M');
        $this->assertSame(['2_L' => 1], $session->get('cart'));
    }

    // Test 3 : calcul du total
    public function testTotalCalculation(): void
    {
        $product = new Product();
        $product->setPrice(2900);

        $repo = $this->createMock(ProductRepository::class);
        $repo->method('find')->willReturn($product);

        [$cart, $session] = $this->makeCart();
        $session->set('cart', ['1_M' => 2]);

        $this->assertSame(5800, $cart->getTotal($repo));
    }
}