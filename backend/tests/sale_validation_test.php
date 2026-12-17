<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/../vendas/validation.php';

$checks = 0;
function verify($actual, $expected): void
{
    global $checks;
    if ($actual !== $expected) {
        throw new RuntimeException('Unexpected validation result');
    }
    $checks++;
}
function invalid(callable $call): void
{
    global $checks;
    try {
        $call();
    } catch (InvalidArgumentException $e) {
        $checks++;
        return;
    }
    throw new RuntimeException('Expected invalid input to be rejected');
}
verify(sale_integer('12', 1), 12);
verify(sale_integer(0, 0), 0);
verify(sale_amount('12.50'), 12.5);
verify(sale_amount(0), 0.0);
verify(sale_quantities([
    ['produto_id' => 8, 'quantidade' => 2],
    ['produto_id' => '3', 'quantidade' => '4'],
    ['produto_id' => 8, 'quantidade' => 5],
]), [3 => 4, 8 => 7]);
foreach ([null, true, [], -1, 0, 1.5, '2.5', 'abc', '2147483648'] as $value) {
    invalid(fn() => sale_integer($value, 1));
}
foreach ([null, false, [], -1, INF, NAN, '1e999', 'abc'] as $value) {
    invalid(fn() => sale_amount($value));
}
foreach ([[], null, ['not-a-list' => []], ['invalid'], [['produto_id' => 1, 'quantidade' => 0]],
    [['produto_id' => 1, 'quantidade' => 2147483647], ['produto_id' => 1, 'quantidade' => 1]]] as $items) {
    invalid(fn() => sale_quantities($items));
}
verify(sale_can_reverse_receivables([]), true);
verify(sale_can_reverse_receivables(['pendente', 'pendente']), true);
verify(sale_can_reverse_receivables(['pago']), false);
verify(sale_can_reverse_receivables(['pendente', 'parcial']), false);
verify(sale_can_reverse_receivables([null]), false);
verify(sale_can_reverse_receivables(['desconhecido']), false);
echo "Sale validation: $checks checks passed\n";
