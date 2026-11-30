<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sessions', name: 'app_session')]
final class SessionController extends AbstractController
{

    #[Route('/{page}', name: '', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function index(int $page): JsonResponse
    {

        return $this->json([
            'message' => 'Welcome to your new controller!',
            'page' => $page,
        ]);
    }
}
