<?php
namespace App\Repository;

use App\Dto\SessionFilterDto;
use App\Entity\TrainingSession;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<TrainingSession> */
class TrainingSessionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TrainingSession::class);
    }

    public function findAllSessions(SessionFilterDto $filters): QueryBuilder
    {
        $qb = $this->createQueryBuilder('s')
            ->addSelect('c')
            ->addSelect('comp')
            ->addSelect('e')
            ->leftJoin('s.category', 'c')
            ->leftJoin('s.companies', 'comp')
            ->leftJoin('comp.employees', 'e')
            ->orderBy('s.title', \SortDirection::Descending);

        if ($filters->category !== null) {
            $qb->andWhere('c.name = :category')->setParameter('category', $filters->category);
        }
        if ($filters->status !== null) {
            $qb->andWhere('s.status = :status')->setParameter('status', $filters->status->value);
        }

        return $qb;
    }
}
