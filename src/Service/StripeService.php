<?php

namespace App\Service;

use Stripe\PaymentIntent;
use Stripe\Stripe;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class StripeService
{
    public function __construct(
        // Récupère la clé secrète Stripe depuis .env / .env.local
        #[Autowire('%env(STRIPE_SECRET_KEY)%')]
        private string $secretKey
    ) {}

    // Crée un PaymentIntent Stripe (montant en centimes)
    public function createPaymentIntent(int $amount, string $currency = 'eur'): PaymentIntent
{
    Stripe::setApiKey($this->secretKey);

    return PaymentIntent::create([
        'amount' => $amount,
        'currency' => $currency,
        // Supprimer payment_method_types, utiliser automatic_payment_methods à la place
        'automatic_payment_methods' => ['enabled' => true],
    ]);
}
}