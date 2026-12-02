<?php
namespace App\Controller;

use App\Entity\Company;
use App\Repository\CompanyRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/companies', name: 'api_companies_')]
final class CompanyController extends AbstractController
{
    private const READ = ['groups' => ['company:read']];


    #[Route('', name: 'index', methods: ['GET'])]
    public function index(CompanyRepository $repository): JsonResponse
    {
        return $this->json($repository->findBy([], ['name' => 'ASC']), context: self::READ);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Company $company): JsonResponse
    {
        return $this->json($company, context: self::READ);
    }
}
