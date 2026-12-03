<?php
namespace App\Controller;

use App\Dto\CategoryDto;
use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/categories', name: 'app_categories')]
final class CategoryController extends AbstractController
{
    private const READ = ['groups' => ['category:read']];

    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    #[Route('', name: '_index', methods: ['GET'])]
    public function index(CategoryRepository $repository): JsonResponse
    {
        return $this->json($repository->findBy([], ['name' => 'ASC']), context: self::READ);
    }

    #[Route('/{id}', name: '_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Category $category): JsonResponse
    {
        return $this->json($category, context: self::READ);
    }

    #[Route('', name: '_create', methods: ['POST'])]
    public function create(#[MapRequestPayload] CategoryDto $dto): JsonResponse
    {
        $category = (new Category())->setName($dto->name);
        $this->em->persist($category);
        $this->em->flush();

        return $this->json($category, Response::HTTP_CREATED, context: self::READ);
    }

    #[Route('/{id}', name: '_update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(Category $category, #[MapRequestPayload] CategoryDto $dto): JsonResponse
    {
        $category->setName($dto->name);
        $this->em->flush();

        return $this->json($category, context: self::READ);
    }

    #[Route('/{id}', name: '_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(Category $category): JsonResponse
    {
        if (!$category->getSessions()->isEmpty()) {
            throw new ConflictHttpException('Cette catégorie est utilisée par des sessions.');
        }

        $this->em->remove($category);
        $this->em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
