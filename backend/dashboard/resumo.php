<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


require_once __DIR__ . '/../config/database.php';

try {
    $totalClientes = $pdo->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
    $totalProdutos = $pdo->query("SELECT COUNT(*) FROM produtos")->fetchColumn();
    $totalVendas = $pdo->query("SELECT COUNT(*) FROM vendas")->fetchColumn();
    $valorTotalVendido = $pdo->query("
        SELECT COALESCE(SUM(valor_total), 0)
        FROM vendas
        WHERE status = 'finalizada'
    ")->fetchColumn();
    $estoqueBaixo = $pdo->query("
        SELECT COUNT(*)
        FROM produtos
        WHERE quantidade <= quantidade_minima
    ")->fetchColumn();

    echo json_encode([
        'total_clientes' => (int) $totalClientes,
        'total_produtos' => (int) $totalProdutos,
        'total_vendas' => (int) $totalVendas,
        'valor_total_vendido' => (float) $valorTotalVendido,
        'produtos_estoque_baixo' => (int) $estoqueBaixo
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    api_server_error('Erro ao carregar resumo do dashboard');
}
