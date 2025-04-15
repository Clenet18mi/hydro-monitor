<?php

namespace App\Controller;

use App\Repository\SensorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    public function __construct(
        private SensorRepository $sensorRepository
    ) {
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $sensors = $this->sensorRepository->findAll();
        $recentReadings = $this->sensorRepository->getRecentReadings(24);
        
        return $this->render('dashboard/index.html.twig', [
            'title' => 'Hydro-Monitor Dashboard',
            'sensors' => $sensors,
            'recentReadings' => $recentReadings,
        ]);
    }
}
