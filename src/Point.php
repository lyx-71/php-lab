<?php

namespace App;

class Point
{
    private float $x;
    private float $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function moveX(float $delta): void
    {
        $this->x += $delta;
    }

    public function moveY(float $delta): void
    {
        $this->y += $delta;
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    public function __toString(): string
    {
        return "Point({$this->x}, {$this->y})";
    }
}