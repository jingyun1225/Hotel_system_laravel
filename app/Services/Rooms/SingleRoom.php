<?php

namespace App\Services\Rooms;

class SingleRoom implements RoomInterface
{
    protected $price;
    protected $capacity;

    public function __construct(float $price, int $capacity)
    {
        $this->price = $price;
        $this->capacity = $capacity;
    }

    public function getType(): string
    {
        return 'Single';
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
