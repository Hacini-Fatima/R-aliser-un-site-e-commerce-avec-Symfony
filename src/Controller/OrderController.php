<?php

namespace App\Controller;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Repository\ProductRepository;
use App\Service\CartService;
use App\Service\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class OrderController extends AbstractController
{
    // Finaliser la commande + Stripe
    #[Route('/order/checkout', name: 'app_order_checkout')]
    #[IsGranted('ROLE_USER')]
    public function checkout(
        CartService $cart,
        ProductRepository $productRepo,
        EntityManagerInterface $em,
        StripeService $stripe
    ): Response {
        $items = $cart->getItems($productRepo);
        if (empty($items)) {
            return $this->redirectToRoute('app_cart');
        }

        // Création commande
        $order = new Order();
        $order->setUser($this->getUser());
        $order->setStatus('pending');
        $order->setTotal($cart->getTotal($productRepo));
        $order->setCreatedAt(new \DateTimeImmutable());

        foreach ($items as $item) {
            $oi = new OrderItem();
            $oi->setProduct($item['product']);
            $oi->setSize($item['size']);
            $oi->setQuantity($item['quantity']);
            $oi->setUnitPrice($item['product']->getPrice());
            $oi->setPurchaseOrder($order);
            $em->persist($oi);
        }

        $em->persist($order);
        $em->flush();

        // Paiement Stripe
        $intent = $stripe->createPaymentIntent($order->getTotal());

        $cart->clear();

        return $this->render('order/checkout.html.twig', [
            'clientSecret' => $intent->client_secret,
            'order' => $order,
        ]);
    }

    // Page de succès
    #[Route('/order/success/{id}', name: 'app_order_success')]
    #[IsGranted('ROLE_USER')]
    public function success(Order $order, EntityManagerInterface $em): Response
    {
        $order->setStatus('paid');
        $em->flush();

        return $this->render('order/success.html.twig', ['order' => $order]);
    }
}