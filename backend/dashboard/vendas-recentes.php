<?php

require_once __DIR__ . '/../config/http.php';
api_request(['GET']);


require_once __DIR__ . '/../config/database.php';

try {
    $sql = "
        SELECT
            v.id,
            v.data_venda,
            v.valor_total,
            v.tipo_pagamento,
            v.status,
            c.nome AS cliente_nome,
            fp.nome AS forma_pagamento_nome
        FROM vendas v
        INNER JOIN clientes c ON c.id = v.cliente_id
        LEFT JOIN formas_pagamento fp ON fp.id = v.forma_pagamento_id
        ORDER BY v.data_venda DESC, v.id DESC
        LIMIT 10
    ";

    $stmt = $pdo->query($sql);
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($vendas, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    api_server_error('Erro ao carregar vendas recentes');
}
