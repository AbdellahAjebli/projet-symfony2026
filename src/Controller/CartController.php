<?php

namespace App\Controller;

use App\Service\CartHandler;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CartController extends AbstractController
{
    #[Route('/cart/add/{id}', name: 'cart_add', methods: ['POST'])]
    public function add(int $id, Request $request, CartHandler $cartHandler): Response
    {
        $quantity = $request->request->getInt('quantity', 1);
        $cartHandler->addToCart($id, $quantity);

        $this->addFlash('success', 'Produit ajouté au panier !');

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/remove/{id}', name: 'cart_remove')]
    public function remove(int $id, CartHandler $cartHandler): Response
    {
        $cartHandler->removeFromCart($id);
        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler): Response
    {
        $cartData = $cartHandler->getFullCart();

        return $this->render('main/cart.html.twig', [
            'items' => $cartData['items'],
            'total' => $cartData['total']
        ]);
    }
}
