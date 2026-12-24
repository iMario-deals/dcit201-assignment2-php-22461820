<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $directory = __DIR__ . '/output';

    // Create the output folder if it does not exist yet.
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $filename = $basename . '.' . $e->getFileExtension();
    file_put_contents($directory . '/' . $filename, $e->export($rows));

    return 'output/' . $filename;
}
