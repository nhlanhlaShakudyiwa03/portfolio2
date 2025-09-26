<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjectsController extends AbstractController
{
    #[Route('/projects', name: 'app_projects')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $featuredProjects = $projectRepository->findBy(['featured' => true], ['displayOrder' => 'ASC']);
        $allProjects = $projectRepository->findBy([], ['displayOrder' => 'ASC']);

        return $this->render('projects/index.html.twig', [
            'name' => 'NHLANHLA SHAKUDYIWA',
            'featuredProjects' => $featuredProjects,
            'allProjects' => $allProjects,
        ]);
    }

    #[Route('/projects/{id}', name: 'app_project_detail', requirements: ['id' => '\d+'])]
    public function detail(ProjectRepository $projectRepository, int $id): Response
    {
        $project = $projectRepository->find($id);
        
        if (!$project) {
            throw $this->createNotFoundException('Project not found');
        }

        return $this->render('projects/detail.html.twig', [
            'project' => $project,
        ]);
    }
}
