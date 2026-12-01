<?php

namespace App\DataFixtures;

use App\Entity\TrainingSession;
use App\Enum\SessionStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $remote = (new TrainingSession())
            ->setTitle("Management d'équipe à distance")
            ->setDescription('Animer et fédérer une équipe hybride.')
            ->setStartsAt(new \DateTimeImmutable('+2 months'))
            ->setCapacity(12)
            ->setStatus(SessionStatus::Open);

        $manager->persist($remote);

        $cyber = (new TrainingSession())
            ->setTitle('Introduction à la cybersécurité')
            ->setStartsAt(new \DateTimeImmutable('+4 months'))
            ->setCapacity(10);

        $manager->persist($cyber);

        $manager->flush();
    }
}
