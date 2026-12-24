<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 1: Encapsulation
declare(strict_types=1);

class StudentRecord
{
    // Private: only methods inside this class can read or change the scores.
    private array $scores = [];

    // Constructor property promotion:
    // $studentId is public (anyone can read it) and readonly (nobody can change it).
    // $name is private (only this class can touch it directly).
    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (preg_match('/^\d{8}$/', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    // Returns true if the score was saved, false if any check failed.
    public function addScore(string $courseCode, float $score): bool
    {
        // 4 capital letters, a space, then 3 digits, e.g. "DCIT 201".
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        // match checks each condition from top to bottom and returns the first match.
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
