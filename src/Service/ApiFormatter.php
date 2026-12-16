<?php

namespace App\Service;

use App\Entity\Driver;
use App\Entity\Infraction;
use App\Entity\Team;

class ApiFormatter
{
    public function driver(Driver $driver): array
    {
        return [
            'id' => $driver->getId(),
            'firstName' => $driver->getFirstName(),
            'lastName' => $driver->getLastName(),
            'licensePoints' => $driver->getLicensePoints(),
            'startedAt' => $driver->getStartedAt()->format('Y-m-d'),
            'role' => $driver->getRole()->value,
            'status' => $driver->getStatus()->value,
            'team' => $this->team($driver->getTeam()),
        ];
    }

    public function infraction(Infraction $infraction): array
    {
        $driver = null;
        if ($infraction->getDriver() !== null) {
            $driver = $this->driver($infraction->getDriver());
        }
        $team = null;
        if ($infraction->getTeam() !== null) {
            $team = $this->team($infraction->getTeam());
        }

        return [
            'id' => $infraction->getId(),
            'raceName' => $infraction->getRaceName(),
            'description' => $infraction->getDescription(),
            'occurredAt' => $infraction->getOccurredAt()->format('Y-m-d'),
            'penaltyPoints' => $infraction->getPenaltyPoints(),
            'fineAmount' => $infraction->getFineAmount(),
            'driver' => $driver,
            'team' => $team,
        ];
    }

    private function team(Team $team): array
    {
        return ['id' => $team->getId(), 'name' => $team->getName()];
    }
}
