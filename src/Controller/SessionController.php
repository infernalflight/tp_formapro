<?php

namespace App\Controller;

use App\Dto\SessionDto;
use App\Dto\SessionFilterDto;
use App\Entity\Category;
use App\Entity\TrainingSession;
use App\Repository\TrainingSessionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Pagination\PaginatorInterface;

#[Route('/sessions', name: 'app_sessions')]
final class SessionController extends AbstractController
{

    private const READ = ['groups' => ['session:read']];

    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/{page}', name: '', requirements: ['page' => '\d+'], defaults: ['page' => 1], methods: ['GET'])]
    public function index(int $page, TrainingSessionRepository $trainingSessionRepository, PaginatorInterface $paginator, #[MapQueryString] SessionFilterDto $filters): JsonResponse
    {
        $limit = $this->getParameter('sessions_list_limit');

        //$trainingSessions = $trainingSessionRepository->findAllSessions();

        $trainingSessions = $paginator
            ->query($trainingSessionRepository->findAllSessions($filters))
            ->perPage($limit)
            ->throwOnOutOfRange()
            ->paginate();

        return $this->json([
            'items' => $trainingSessions->getItems(),
            'total' => $trainingSessions->getTotalItems(),
            'page' => $page,
        ], context: ['groups' => 'session:read']);
    }

    #[Route('/detail/{id}', name: '_detail', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function detail(TrainingSession $session): JsonResponse
    {
        return $this->json($session);
    }

    #[Route('', name: 'create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups: ['post'])] SessionDto $dto): JsonResponse
    {
        $session = new TrainingSession();
        $this->hydrate($session, $dto);

        $this->em->persist($session);
        $this->em->flush();

        return $this->json(
            $session,
            Response::HTTP_CREATED,
            ['Location' => $this->generateUrl('app_sessions_detail', ['id' => $session->getId()])],
            self::READ,
        );
    }

    #[Route('/{id}', name: 'update', methods: ['PUT'], requirements: ['id' => '\d+'])]
    public function update(TrainingSession $session, #[MapRequestPayload(validationGroups: ['put'])] SessionDto $dto): JsonResponse
    {
        if ($dto->capacity < $session->getSeatsTaken()) {
            throw new ConflictHttpException(sprintf(
                'Capacité insuffisante : %d place(s) déjà occupée(s).',
                $session->getSeatsTaken(),
            ));
        }

        $this->hydrate($session, $dto);
        $this->em->flush();

        return $this->json($session, context: self::READ);
    }

    #[Route('/{id}', name: 'delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(TrainingSession $session): JsonResponse
    {
        $this->em->remove($session);
        $this->em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }


    private function hydrate(TrainingSession $session, SessionDto $dto): TrainingSession
    {
        $category = $this->em->find(Category::class, $dto->categoryId)
            ?? throw new UnprocessableEntityHttpException('Catégorie inconnue.');

        return $session
            ->setTitle($dto->title)
            ->setDescription($dto->description)
            ->setStartsAt($dto->startsAt)
            ->setCapacity($dto->capacity)
            ->setCategory($category);
    }
}
