<?php

namespace App\DataFixtures;

use App\Entity\Driver;
use App\Entity\Engine;
use App\Entity\Infraction;
use App\Entity\Team;
use App\Entity\User;
use App\Enum\DriverRole;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        foreach (['admin@f1.test' => ['ROLE_ADMIN'], 'user@f1.test' => []] as $email => $roles) {
            $user = (new User())->setEmail($email)->setRoles($roles);
            $user->setPassword($this->passwordHasher->hashPassword($user, 'password'));
            $manager->persist($user);
        }

        $engines = [];
        foreach (['Ferrari', 'Mercedes', 'Honda'] as $brand) {
            $engines[$brand] = (new Engine())->setBrand($brand);
            $manager->persist($engines[$brand]);
        }

        $teams = ['Ferrari' => 'Ferrari', 'Mercedes' => 'Mercedes', 'McLaren' => 'Mercedes', 'Williams' => 'Mercedes', 'Aston Martin' => 'Honda'];
        foreach ($teams as $name => $brand) {
            $team = (new Team())->setName($name)->setEngine($engines[$brand]);
            $manager->persist($team);

            for ($i = 1; $i <= 3; $i++) {
                $driver = (new Driver())
                    ->setFirstName('Pilote' . $i)
                    ->setLastName($name)
                    ->setStartedAt(new \DateTimeImmutable("-$i years"))
                    ->setRole($i <= 2 ? DriverRole::Starter : DriverRole::Reserve);
                $team->addDriver($driver);
                $manager->persist($driver);
            }

            $infraction = (new Infraction())
                ->setRaceName('Grand Prix de Monaco')
                ->setDescription('Arrêt au stand non conforme')
                ->setOccurredAt(new \DateTimeImmutable('2026-06-07'))
                ->setFineAmount(5000)
                ->setTeam($team);
            $manager->persist($infraction);
        }
        $manager->flush();
    }
}
