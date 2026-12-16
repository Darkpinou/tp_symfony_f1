<?php

namespace App\Service;

use App\Entity\Driver;
use App\Enum\DriverStatus;
use Psr\Log\LoggerInterface;

class DriverSuspensionService
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function suspendIfNeeded(Driver $driver): void
    {
        if ($driver->getLicensePoints() < 1) {
            $driver->setStatus(DriverStatus::Suspended);
            $this->logger->info('Pilote suspendu', ['driverId' => $driver->getId()]);
        }
    }
}
