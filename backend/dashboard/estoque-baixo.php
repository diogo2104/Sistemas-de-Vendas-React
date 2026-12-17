<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


require_once __DIR__ . '/../config/database.php';

try {
    $sql = "
        SELECT
            p.id,
            p.nome,
            p.quantidade,
            p.quantidade_minima,
            p.preco_venda,
            c.nome AS categoria_nome,
            f.nome AS fornecedor_nome
        FROM produtos p
        LEFT JOIN categorias c ON c.id = p.categoria_id
        LEFT JOIN fornecedores f ON f.id = p.fornecedor_id
        WHERE p.quantidade <= p.quantidade_minima
        ORDER BY p.quantidade ASC, p.id DESC
    ";

    $stmt = $pdo->query($sql);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($produtos, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    api_server_error('Erro ao carregar produtos com estoque baixo');
}
