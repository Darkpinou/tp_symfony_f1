<?php

namespace App\Service;

use App\Entity\Driver;
use App\Entity\Team;
use App\Enum\DriverRole;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TeamDriverService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly EntityValidator $entityValidator,
    ) {
    }

    public function update(Team $team, JsonInput $input): void
    {
        foreach ($input->list('drivers') as $item) {
            $driver = $this->findInTeam($team, $item->int('id'));
            $this->updateDriver($driver, $item);
        }
        $this->entityValidator->validate($team);
        $this->entityManager->flush();
    }

    private function findInTeam(Team $team, int $driverId): Driver
    {
        foreach ($team->getDrivers() as $driver) {
            if ($driver->getId() === $driverId) {
                return $driver;
            }
        }

        throw new NotFoundHttpException("Le pilote $driverId n'appartient pas à cette écurie.");
    }

    private function updateDriver(Driver $driver, JsonInput $item): void
    {
        if ($item->has('firstName')) {
            $driver->setFirstName($item->string('firstName'));
        }
        if ($item->has('lastName')) {
            $driver->setLastName($item->string('lastName'));
        }
        if ($item->has('startedAt')) {
            $driver->setStartedAt($item->date('startedAt'));
        }
        if ($item->has('role')) {
            $role = DriverRole::tryFrom($item->string('role'));
            if ($role === null) {
                throw new BadRequestHttpException('Le rôle doit être titulaire ou reserviste.');
            }
            $driver->setRole($role);
        }
    }
}
