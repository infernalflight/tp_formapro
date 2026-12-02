<?php
namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/categories', name: 'api_categories_')]
final class CategoryController extends AbstractController
{
    private const READ = ['groups' => ['category:read']];


    #[Route('', name: 'index', methods: ['GET'])]
    public function index(CategoryRepository $repository): JsonResponse
    {
        return $this->json($repository->findBy([], ['name' => 'ASC']), context: self::READ);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Category $category): JsonResponse
    {
        return $this->json($category, context: self::READ);
    }
}
