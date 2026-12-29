<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
