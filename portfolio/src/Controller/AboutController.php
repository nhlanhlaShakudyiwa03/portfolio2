<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AboutController extends AbstractController
{
    #[Route('/about', name: 'app_about')]
    public function index(): Response
    {
        return $this->render('about/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'title' => 'Computer Systems Engineer',
            'summary' => 'Experienced Computer Systems Engineer specializing in embedded systems, network security, and full-stack development. Passionate about bridging software and hardware to create optimized, reliable solutions that solve real-world problems.',
            'phone' => '0783662424',
        ]);
    }
}
