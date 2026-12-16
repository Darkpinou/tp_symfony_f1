<?php

namespace App\Service;

use App\Entity\Infraction;
use App\Repository\DriverRepository;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class InfractionService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly DriverRepository $driverRepository,
        private readonly TeamRepository $teamRepository,
        private readonly EntityValidator $entityValidator,
        private readonly DriverSuspensionService $driverSuspensionService,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function create(JsonInput $input): Infraction
    {
        $infraction = (new Infraction())
            ->setRaceName($input->string('raceName'))
            ->setDescription($input->string('description'))
            ->setOccurredAt($input->date('occurredAt'))
            ->setPenaltyPoints($input->optionalInt('penaltyPoints'))
            ->setFineAmount($input->optionalInt('fineAmount'));

        $driverId = $input->optionalInt('driverId');
        if ($driverId !== null) {
            $driver = $this->driverRepository->find($driverId);
            if ($driver === null) {
                throw new NotFoundHttpException('Pilote introuvable.');
            }
            $infraction->setDriver($driver);
        }

        $teamId = $input->optionalInt('teamId');
        if ($teamId !== null) {
            $team = $this->teamRepository->find($teamId);
            if ($team === null) {
                throw new NotFoundHttpException('Écurie introuvable.');
            }
            $infraction->setTeam($team);
        }

        $this->entityValidator->validate($infraction);
        $this->applyPenalty($infraction);

        $this->entityManager->persist($infraction);
        $this->entityManager->flush();
        $this->logger->info('Infraction enregistrée', ['infractionId' => $infraction->getId()]);

        return $infraction;
    }

    private function applyPenalty(Infraction $infraction): void
    {
        $driver = $infraction->getDriver();
        $points = $infraction->getPenaltyPoints();
        if ($driver === null || $points === null) {
            return;
        }

        $remaining = $driver->getLicensePoints();
        if ($points > $remaining) {
            throw new UnprocessableEntityHttpException("Le pilote n'a plus que $remaining point(s) sur sa licence.");
        }
        $driver->setLicensePoints($remaining - $points);
        $this->driverSuspensionService->suspendIfNeeded($driver);
    }
}
