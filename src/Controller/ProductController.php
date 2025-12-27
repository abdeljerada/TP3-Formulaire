<?php

namespace App\Controller;

use App\Form\ProductType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product', name: 'product_page')]
    public function index(Request $request): Response
    {
        // Création du formulaire
        $form = $this->createForm(ProductType::class);
        $form->handleRequest($request);

        // Ajouter le flash seulement si le formulaire est soumis et valide
        if ($form->isSubmitted() && $form->isValid()) {
            $this->addFlash('success', 'Produit ajouté avec succès !');
        }

        // Rendu du template
        return $this->render('product/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
