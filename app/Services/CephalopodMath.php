<?php

namespace App\Services;

use App\DataTransferObjects\CephalopodMathProblem;

class CephalopodMath
{
    /**
     * @var array<CephalopodMathProblem>
     */
    public array $problems;

    public function parse(string $content): self
    {
        $lines = explode(PHP_EOL, rtrim($content));
        $numericLines = array_slice($lines, 0, -1);
        $operators = preg_split('/\s+/', last($lines));
        $totalLength = strlen($numericLines[0]);

        $offset = 0;
        while (($problem = $this->nextColumn($numericLines, array_shift($operators), $totalLength, $offset)) !== null) {
            $this->problems []= $problem;
            $offset += $problem->width + 1;
        }

        return $this;
    }

    public function total(bool $rotated = false): int
    {
        return collect($this->problems)
            ->reduce(
                fn (int $total, CephalopodMathProblem $p) => $total + $p->solve($rotated),
                0
            );
    }

    /**
     * @param array $numericLines
     * @param ?string $operator
     * @param int $totalLength
     * @param int $offset
     * @return ?CephalopodMathProblem
     */
    public function nextColumn(array $numericLines, ?string $operator, int $totalLength, int $offset = 0): ?CephalopodMathProblem
    {
        if (!$operator) {
            return null;
        }

        $numbers = [];
        for ($width = 5; $width >= 1; $width--) {
            $ns = collect();
            foreach ($numericLines as $line) {
                $ns->push(substr($line, $offset, $width));
            }

            if (($offset + $width) >= $totalLength) {
                $numbers = $ns->toArray();
                $width = $totalLength - $offset + 1;
                break;
            }

            $allEndInSpace = $ns->every(fn ($n) => $n[strlen($n) - 1] === ' ');
            if ($allEndInSpace) {
                $width -= 1;
                $numbers = $ns->toArray();
                break;
            }
        }
        if (empty($numbers)) {
            dd([
                'offset' => $offset,
                'operator' => $operator,
                'first-line' => substr($numericLines[0], $offset),
            ]);
            return null;
        }

        return new CephalopodMathProblem($numbers, $operator, $width);
    }
}
