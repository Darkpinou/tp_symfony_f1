<?php

namespace App\Controller;

use App\Repository\InfractionRepository;
use App\Service\ApiFormatter;
use App\Service\InfractionService;
use App\Service\JsonInput;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/infractions')]
class InfractionController extends AbstractController
{
    public function __construct(private readonly ApiFormatter $apiFormatter)
    {
    }

    #[Route('', name: 'infraction_list', methods: ['GET'])]
    public function list(Request $request, InfractionRepository $infractionRepository): JsonResponse
    {
        $teamId = $this->idFilter($request, 'team');
        $driverId = $this->idFilter($request, 'driver');
        $date = null;
        if ($request->query->has('date')) {
            $date = JsonInput::parseDate($request->query->get('date'), 'date');
        }

        $infractions = [];
        foreach ($infractionRepository->findByFilters($teamId, $driverId, $date) as $infraction) {
            $infractions[] = $this->apiFormatter->infraction($infraction);
        }

        return $this->json($infractions);
    }

    #[Route('', name: 'infraction_create', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function create(Request $request, InfractionService $infractionService): JsonResponse
    {
        $infraction = $infractionService->create(JsonInput::fromRequest($request));

        return $this->json($this->apiFormatter->infraction($infraction), 201);
    }

    private function idFilter(Request $request, string $name): ?int
    {
        $value = $request->query->get($name);
        if ($value === null) {
            return null;
        }
        if (!ctype_digit($value)) {
            throw new BadRequestHttpException("Le filtre $name doit être un entier.");
        }

        return (int) $value;
    }
}
