<?php

namespace App\DataTransferObjects;

class CephalopodMathProblem
{
    public function __construct(public array $numbers, public string $operator, public int $width)
    {
        $this->numbers = array_map(fn ($number) => substr($number . '    ', 0, $width), $this->numbers);
    }

    public function parse(string $data): self
    {
        return is_numeric($data)
            ? $this->pushNumber($data)
            : $this->setOperator($data);
    }

    public function pushNumber(string $number): self
    {
        $this->numbers []= $number;
        return $this;
    }

    public function setOperator(string $operator): self
    {
        $this->operator = $operator;
        return $this;
    }

    public function getNumbers(bool $rotated = false): array
    {
        if ($rotated) {
            $numbers = [];
            for ($column = $this->width - 1; $column >= 0; $column--) {
                $n = '';
                foreach ($this->numbers as $number) {
                    $n .= $number[$column];
                }
                $numbers []= (int)$n;
            }
            return $numbers;
        }

        return collect($this->numbers)
            ->map(fn ($number) => (int)$number)
            ->toArray();
    }

    public function solve(bool $rotated = false): int
    {
        $numbers = $this->getNumbers($rotated);
        return collect($numbers)
            ->slice(1)
            ->reduce(function (int $current, int $number) {
                return match ($this->operator) {
                    '+' => $current + $number,
                    '*' => $current * $number,
                    default => $current,
                };
            }, $numbers[0]);
    }
}
