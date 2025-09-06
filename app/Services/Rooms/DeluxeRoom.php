<?php

namespace App\Services\Rooms;

class DeluxeRoom implements RoomInterface
{
    private float $price;
    private int $capacity;

    public function __construct(float $price, int $capacity)
    {
        $this->price = $price;
        $this->capacity = $capacity;
    }

    public function getType(): string
    {
        return 'Deluxe';
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }
}
