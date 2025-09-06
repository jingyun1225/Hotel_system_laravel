<?php

namespace App\Services\Rooms;

use App\Services\Rooms\SingleRoom;
use App\Services\Rooms\DoubleRoom;
use App\Services\Rooms\DeluxeRoom;
use App\Services\Rooms\SuiteRoom;

class RoomFactory
{
    private array $map = [
        'Single' => ['class' => SingleRoom::class, 'price' => 100.00, 'capacity' => 1],
        'Double' => ['class' => DoubleRoom::class, 'price' => 180.00, 'capacity' => 2],
        'Deluxe' => ['class' => DeluxeRoom::class, 'price' => 300.00, 'capacity' => 3],
        'Suite'  => ['class' => SuiteRoom::class,  'price' => 500.00, 'capacity' => 5],
    ];

    public function createRoom(string $roomType): RoomInterface
    {
        if (!isset($this->map[$roomType])) {
            throw new \InvalidArgumentException("Unsupported type: {$roomType}");
        }

        $config = $this->map[$roomType];
        $class = $config['class'];
        return new $class($config['price'], $config['capacity']);
    }

    public function getMap(): array
    {
        return $this->map;
    }
}