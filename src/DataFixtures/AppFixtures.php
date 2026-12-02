<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Company;
use App\Entity\Employee;
use App\Entity\TrainingSession;
use App\Enum\SessionStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categories = [];
        foreach (['Management', 'Cybersécurité', 'Gestion de projet'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        // Entreprises clientes et leurs collaborateurs
        $companies = [];
        foreach ([
                     ['Acme Industries', '12345678901234', 4],
                     ['Nordia Conseil', '23456789012345', 3],
                     ['Banque de la Vallée', '34567890123456', 6],
                     ['Logistix', '45678901234567', 2],
                 ] as [$name, $siret, $headcount]) {
            $company = (new Company())->setName($name)->setRegistrationNumber($siret);
            for ($i = 1; $i <= $headcount; $i++) {
                $company->addEmployee(
                    (new Employee())->setFullName(sprintf('Collaborateur %d (%s)', $i, $name))->setJobTitle('Chargé de mission')
                );
            }
            $manager->persist($company);
            $companies[] = $company;
        }

        $remote = (new TrainingSession())
            ->setTitle("Management d'équipe à distance")
            ->setDescription('Animer et fédérer une équipe hybride.')
            ->setStartsAt(new \DateTimeImmutable('+2 months'))
            ->setCapacity(12)
            ->setStatus(SessionStatus::Open)
            ->setCategory($categories[0]);

        $remote->addCompany($companies[0])->addCompany($companies[2]);

        $manager->persist($remote);

        $cyber = (new TrainingSession())
            ->setTitle('Introduction à la cybersécurité')
            ->setStartsAt(new \DateTimeImmutable('+4 months'))
            ->setCapacity(10)
            ->setCategory($categories[1]);

        $manager->persist($cyber);

        $manager->flush();
    }
}
