<?php

namespace App\Controller;

use App\Entity\TrainingSession;
use App\Repository\TrainingSessionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Pagination\PaginatorInterface;

#[Route('/sessions', name: 'app_session')]
final class SessionController extends AbstractController
{

    #[Route('/{page}', name: '', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function index(int $page, TrainingSessionRepository $trainingSessionRepository, PaginatorInterface $paginator): JsonResponse
    {

        //$trainingSessions = $trainingSessionRepository->findAllSessions();

        $trainingSessions = $paginator->query($trainingSessionRepository->findAllSessions())
            ->perPage(2)
            ->throwOnOutOfRange()
            ->paginate();

        return $this->json([
            'items' => $trainingSessions->getItems(),
            'total' => $trainingSessions->getTotalItems(),
            'page' => $page,
        ], context: ['groups' => 'session:read']);
    }

    #[Route('/detail/{id}', name: '_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(TrainingSession $session): JsonResponse
    {
        return $this->json($session);
    }
}
