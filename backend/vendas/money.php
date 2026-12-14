<?php

const SALE_MAX_CENTS = 2147483647;

function sale_cents($value): int
{
    if ((!is_string($value) && !is_int($value) && !is_float($value))
        || (is_float($value) && !is_finite($value))) {
        throw new InvalidArgumentException('Valor monetário inválido.');
    }
    $text = (string) $value;
    if (!preg_match('/^([0-9]{1,8})(?:\.([0-9]{1,2}))?$/D', $text, $parts)) {
        throw new InvalidArgumentException('Valor monetário inválido.');
    }
    $cents = (int) $parts[1] * 100 + (int) str_pad($parts[2] ?? '', 2, '0');
    return sale_checked_cents($cents);
}

function sale_checked_cents(int $cents): int
{
    if ($cents < 0 || $cents > SALE_MAX_CENTS) {
        throw new InvalidArgumentException('Valor monetário fora do limite.');
    }
    return $cents;
}

function sale_line_cents(int $price, int $quantity): int
{
    sale_checked_cents($price);
    if ($quantity < 1 || ($price > 0 && $quantity > intdiv(SALE_MAX_CENTS, $price))) {
        throw new InvalidArgumentException('Subtotal fora do limite.');
    }
    return $price * $quantity;
}

function sale_total_cents(int $items, int $discount, int $extra): int
{
    sale_checked_cents($items);
    sale_checked_cents($discount);
    sale_checked_cents($extra);
    return sale_checked_cents(max(0, $items - $discount + $extra));
}

function sale_decimal(int $cents): string
{
    sale_checked_cents($cents);
    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}
