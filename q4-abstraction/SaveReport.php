<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

require_once __DIR__ . "/Exportable.php";

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $extension = $e->getFileExtension();

    $filePath = $folder . "/" . $basename . "." . $extension;

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}