<?php

namespace App\Actions;

use InvalidArgumentException;

class CalculateMessageCost
{
    public function __invoke(string $model, int $inputTokens, int $outputTokens): float
    {
        $prices = config('yoru.prices')[$model] ?? null;

        if ($prices === null) {
            throw new InvalidArgumentException('Le tarif de ce modèle est indisponible.');
        }

        return round(($inputTokens * $prices['input'] + $outputTokens * $prices['output']) / 1_000_000, 8);
    }
}
