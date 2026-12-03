<?php
namespace App\Controller;

use App\Dto\CompanyDto;
use App\Entity\Company;
use App\Entity\Employee;
use App\Repository\CompanyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/companies', name: 'app_companies')]
final class CompanyController extends AbstractController
{
    private const READ = ['groups' => ['company:read']];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CompanyRepository $repository,
    ) {
    }

    #[Route('', name: '_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json($this->repository->findBy([], ['name' => 'ASC']), context: self::READ);
    }

    #[Route('/{id}', name: '_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Company $company): JsonResponse
    {
        return $this->json($company, context: self::READ);
    }

    #[Route('', name: '_create', methods: ['POST'])]
    public function create(#[MapRequestPayload(validationGroups: ['post'])] CompanyDto $dto): JsonResponse
    {

        $company = new Company();
        $this->hydrate($company, $dto);

        $this->em->persist($company);
        $this->em->flush();

        return $this->json($company, Response::HTTP_CREATED, context: self::READ);
    }

    #[Route('/{id}', name: '_update', requirements: ['id' => '\d+'], methods: ['PUT'])]
    public function update(Company $company, #[MapRequestPayload(validationGroups: ['put'])] CompanyDto $dto): JsonResponse
    {

        $this->hydrate($company, $dto);
        $this->em->flush();

        return $this->json($company, context: self::READ);
    }

    #[Route('/{id}', name: '_delete', methods: ['DELETE'], requirements: ['id' => '\d+'])]
    public function delete(Company $company): JsonResponse
    {
        if (!$company->getSessions()->isEmpty()) {
            throw new ConflictHttpException('Cette entreprise est inscrite à des sessions.');
        }

        $this->em->remove($company); // cascade remove sur les collaborateurs
        $this->em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    private function hydrate(Company $company, CompanyDto $dto): Company
    {
        $company->setName($dto->name)->setRegistrationNumber($dto->registrationNumber);

        // PUT = remplacement complet de la liste des collaborateurs (orphanRemoval supprime les anciens)
        foreach ($company->getEmployees()->toArray() as $employee) {
            $company->removeEmployee($employee);
        }
        foreach ($dto->employees as $employeeDto) {
            $company->addEmployee(
                (new Employee())->setFullName($employeeDto->fullName)->setJobTitle($employeeDto->jobTitle)
            );
        }

        return $company;
    }
}
