<?php

namespace App\Services\Rooms;

interface RoomInterface
{
    public function getType(): string;
    public function getCapacity(): int;
    public function getPrice(): float;
}