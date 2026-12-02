<?php
namespace App\Repository;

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

    public function findAllSessions(): QueryBuilder
    {
        return $this->createQueryBuilder('s')
            ->addSelect('c')
            ->addSelect('comp')
            ->addSelect('e')
            ->leftJoin('s.category', 'c')
            ->leftJoin('s.companies', 'comp')
            ->leftJoin('comp.employees', 'e')
            ->orderBy('s.title', \SortDirection::Descending);
    }
}
