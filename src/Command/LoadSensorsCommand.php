<?php

namespace App\Command;

use App\Entity\Sensor;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:load-sensors',
    description: 'Load test sensors data'
)]
class LoadSensorsCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $sensors = [
            [
                'name' => 'Capteur Principal - Zone A',
                'location' => 'Bâtiment Principal - Rez-de-chaussée',
                'currentValue' => 45.2,
                'threshold' => 50.0,
                'type' => 'pression',
            ],
            [
                'name' => 'Capteur Secondaire - Zone B',
                'location' => 'Bâtiment Secondaire - 1er étage',
                'currentValue' => 38.5,
                'threshold' => 40.0,
                'type' => 'pression',
            ],
            [
                'name' => 'Capteur de Fuite - Parking',
                'location' => 'Parking souterrain - Niveau -1',
                'currentValue' => 65.8,
                'threshold' => 60.0,
                'type' => 'humidite',
            ],
            [
                'name' => 'Capteur Température Eau',
                'location' => 'Salle des machines',
                'currentValue' => 18.5,
                'threshold' => 25.0,
                'type' => 'temperature',
            ],
            [
                'name' => 'Capteur Débit - Circuit Principal',
                'location' => 'Réservoir principal',
                'currentValue' => 120.3,
                'threshold' => 150.0,
                'type' => 'debit',
            ],
        ];

        foreach ($sensors as $sensorData) {
            $sensor = new Sensor();
            $sensor->setName($sensorData['name']);
            $sensor->setLocation($sensorData['location']);
            $sensor->setCurrentValue($sensorData['currentValue']);
            $sensor->setThreshold($sensorData['threshold']);
            $sensor->setType($sensorData['type']);
            $sensor->setIsActive(true);
            
            $this->entityManager->persist($sensor);
            $output->writeln("✅ Capteur créé: {$sensorData['name']}");
        }

        $this->entityManager->flush();
        $output->writeln("\n🎉 Capteurs de test créés avec succès!");

        return Command::SUCCESS;
    }
}
