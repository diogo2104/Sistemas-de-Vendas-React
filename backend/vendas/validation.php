<?php

function sale_integer($value, int $minimum): int
{
    if ((!is_int($value) && !is_string($value))
        || filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => $minimum, 'max_range' => 2147483647]]) === false) {
        throw new InvalidArgumentException('Quantidade ou identificador inválido.');
    }
    return (int) $value;
}

function sale_amount($value): float
{
    if ((!is_string($value) && !is_int($value) && !is_float($value))
        || !is_numeric($value) || !is_finite((float) $value) || (float) $value < 0) {
        throw new InvalidArgumentException('Valor monetário inválido.');
    }
    return (float) $value;
}

function sale_quantities($items): array
{
    if (!is_array($items) || !array_is_list($items) || count($items) === 0) {
        throw new InvalidArgumentException('A venda precisa ter pelo menos um item.');
    }
    $totals = [];
    foreach ($items as $item) {
        if (!is_array($item)) {
            throw new InvalidArgumentException('Item de venda inválido.');
        }
        $id = sale_integer($item['produto_id'] ?? null, 1);
        $quantity = sale_integer($item['quantidade'] ?? null, 1);
        $total = ($totals[$id] ?? 0) + $quantity;
        if ($total > 2147483647) {
            throw new InvalidArgumentException('Quantidade total inválida.');
        }
        $totals[$id] = $total;
    }
    ksort($totals, SORT_NUMERIC);
    return $totals;
}

// A settled or unknown receivable requires a dedicated financial reversal.
function sale_can_reverse_receivables(array $statuses): bool
{
    foreach ($statuses as $status) {
        if ($status !== 'pendente') {
            return false;
        }
    }
    return true;
}
