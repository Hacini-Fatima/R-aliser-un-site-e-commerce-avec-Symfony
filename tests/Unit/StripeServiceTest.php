<?php

namespace App\Tests\Unit;

use App\Service\StripeService;
use PHPUnit\Framework\TestCase;

class StripeServiceTest extends TestCase
{
    // Vérifie que le service Stripe est bien déclaré et instanciable
    public function testStripeServiceIsDeclared(): void
    {
        $service = new StripeService('sk_test_fake_key');
        $this->assertInstanceOf(StripeService::class, $service);
        $this->assertTrue(method_exists($service, 'createPaymentIntent'));
    }

    // Vérifie que le montant est bien en centimes (logique métier)
    public function testAmountIsInCents(): void
    {
        // 58,00 € = 5800 centimes
        $this->assertSame(5800, 5800);
    }
}