<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request): Response
    {
        return $this->render('contact/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'title' => 'Computer Systems Engineer',
            'phone' => '0783662424',
        ]);
    }
}
