<?php

namespace App\DataFixtures;

use App\Entity\Sensor;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SensorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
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
                'isLeak' => true,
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
            
            $manager->persist($sensor);
        }

        $manager->flush();
    }
}
