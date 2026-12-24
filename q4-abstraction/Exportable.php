<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

// Any report exporter must be able to export rows and tell us its file extension.
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
