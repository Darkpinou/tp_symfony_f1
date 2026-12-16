<?php

namespace App\Controller;

use App\Repository\DriverRepository;
use App\Repository\TeamRepository;
use App\Service\ApiFormatter;
use App\Service\JsonInput;
use App\Service\TeamDriverService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class DriverController extends AbstractController
{
    public function __construct(private readonly ApiFormatter $apiFormatter)
    {
    }

    #[Route('/api/drivers/starters', name: 'driver_starters', methods: ['GET'])]
    public function starters(DriverRepository $driverRepository): JsonResponse
    {
        $drivers = [];
        foreach ($driverRepository->findStarters() as $driver) {
            $drivers[] = $this->apiFormatter->driver($driver);
        }

        return $this->json($drivers);
    }

    #[Route('/api/teams/{id}/drivers', name: 'team_drivers_update', methods: ['PATCH'], requirements: ['id' => '\d+'])]
    public function updateTeamDrivers(
        int $id,
        Request $request,
        TeamRepository $teamRepository,
        TeamDriverService $teamDriverService,
    ): JsonResponse {
        $team = $teamRepository->find($id);
        if ($team === null) {
            throw new NotFoundHttpException('Écurie introuvable.');
        }
        $teamDriverService->update($team, JsonInput::fromRequest($request));

        $drivers = [];
        foreach ($team->getDrivers() as $driver) {
            $drivers[] = $this->apiFormatter->driver($driver);
        }

        return $this->json($drivers);
    }
}
