<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';

    if (!is_dir($folder) && !mkdir($folder, 0775, true)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = "$folder/$basename.{$e->getFileExtension()}";

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }

    return $path;
}
