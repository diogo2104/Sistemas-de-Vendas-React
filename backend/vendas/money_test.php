<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/money.php';

$checks = 0;
function verify_money($actual, $expected): void
{
    global $checks;
    if ($actual !== $expected) {
        throw new RuntimeException('Unexpected monetary result');
    }
    $checks++;
}
function reject_money(callable $call): void
{
    global $checks;
    try {
        $call();
    } catch (InvalidArgumentException $e) {
        $checks++;
        return;
    }
    throw new RuntimeException('Expected monetary rejection');
}
verify_money(sale_cents('0.10'), 10);
verify_money(sale_cents(0.2), 20);
verify_money(sale_cents(0), 0);
verify_money(sale_cents('19.9'), 1990);
verify_money(sale_cents('21474836.47'), SALE_MAX_CENTS);
verify_money(sale_decimal(1), '0.01');
verify_money(sale_decimal(1990), '19.90');
verify_money(sale_line_cents(10, 3), 30);
verify_money(sale_total_cents(30, 10, 5), 25);
verify_money(sale_total_cents(30, 50, 0), 0);
foreach (['0.001', '1e3', '21474836.48', -1, NAN, INF, null, true, [], ''] as $value) {
    reject_money(fn() => sale_cents($value));
}
reject_money(fn() => sale_line_cents(SALE_MAX_CENTS, 2));
reject_money(fn() => sale_line_cents(10, 0));
reject_money(fn() => sale_total_cents(SALE_MAX_CENTS, 0, 1));
echo "Money: $checks checks passed\n";
