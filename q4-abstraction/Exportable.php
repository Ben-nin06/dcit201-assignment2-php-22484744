<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

interface Exportable{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}