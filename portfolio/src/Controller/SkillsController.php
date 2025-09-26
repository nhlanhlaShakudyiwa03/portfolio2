<?php

namespace App\Controller;

use App\Repository\SkillRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SkillsController extends AbstractController
{
    #[Route('/skills', name: 'app_skills')]
    public function index(SkillRepository $skillRepository): Response
    {
        $skills = $skillRepository->findBy([], ['displayOrder' => 'ASC']);
        $skillsByCategory = [];
        
        foreach ($skills as $skill) {
            $skillsByCategory[$skill->getCategory()][] = $skill;
        }

        return $this->render('skills/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'skillsByCategory' => $skillsByCategory,
        ]);
    }
}
