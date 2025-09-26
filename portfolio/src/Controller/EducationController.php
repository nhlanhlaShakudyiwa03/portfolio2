<?php

namespace App\Controller;

use App\Repository\EducationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EducationController extends AbstractController
{
    #[Route('/education', name: 'app_education')]
    public function index(EducationRepository $educationRepository): Response
    {
        $education = $educationRepository->findBy([], ['displayOrder' => 'ASC']);

        return $this->render('education/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'education' => $education,
        ]);
    }
}
