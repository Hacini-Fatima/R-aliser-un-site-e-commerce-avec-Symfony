<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    // Liste + formulaire d'ajout (/admin)
    #[Route('', name: 'app_admin')]
    public function index(ProductRepository $repo): Response
    {
        return $this->render('admin/index.html.twig', ['products' => $repo->findAll()]);
    }

    // Ajouter un produit
    #[Route('/new', name: 'app_admin_new', methods: ['POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $p = new Product();
        $p->setName($request->request->get('name'));
        $p->setPrice((int)$request->request->get('price'));
        $p->setImage($request->request->get('image'));
        $p->setFeatured((bool)$request->request->get('featured'));
        $p->setStockXS((int)$request->request->get('stockXS', 2));
        $p->setStockS((int)$request->request->get('stockS', 2));
        $p->setStockM((int)$request->request->get('stockM', 2));
        $p->setStockL((int)$request->request->get('stockL', 2));
        $p->setStockXL((int)$request->request->get('stockXL', 2));
        $em->persist($p);
        $em->flush();
        return $this->redirectToRoute('app_admin');
    }

    // Modifier un produit
    #[Route('/{id}/edit', name: 'app_admin_edit', methods: ['POST'])]
    public function edit(Product $p, Request $request, EntityManagerInterface $em): Response
    {
        $p->setName($request->request->get('name'));
        $p->setPrice((int)$request->request->get('price'));
        $p->setImage($request->request->get('image'));
        $p->setFeatured((bool)$request->request->get('featured'));
        $p->setStockXS((int)$request->request->get('stockXS'));
        $p->setStockS((int)$request->request->get('stockS'));
        $p->setStockM((int)$request->request->get('stockM'));
        $p->setStockL((int)$request->request->get('stockL'));
        $p->setStockXL((int)$request->request->get('stockXL'));
        $em->flush();
        return $this->redirectToRoute('app_admin');
    }

    // Supprimer un produit
    #[Route('/{id}/delete', name: 'app_admin_delete', methods: ['POST'])]
    public function delete(Product $p, EntityManagerInterface $em): Response
    {
        $em->remove($p);
        $em->flush();
        return $this->redirectToRoute('app_admin');
    }
}