<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/conexao.php';

function responder($dados, $status = 200) {
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

$entrada = json_decode(file_get_contents('php://input'), true);
if (!$entrada) responder(['ok' => false, 'erro' => 'Dados inválidos.'], 400);

$nome = trim($entrada['nome'] ?? '');
$endereco = trim($entrada['endereco'] ?? '');
$pagamento = $entrada['pagamento'] ?? '';
$itens = $entrada['itens'] ?? [];

$formas = ['Pix', 'Cartão de Crédito', 'Cartão de Débito', 'Boleto'];
if ($nome === '' || $endereco === '') responder(['ok' => false, 'erro' => 'Preencha nome e endereço.'], 400);
if (!in_array($pagamento, $formas, true)) responder(['ok' => false, 'erro' => 'Forma de pagamento inválida.'], 400);
if (!is_array($itens) || count($itens) === 0) responder(['ok' => false, 'erro' => 'Carrinho vazio.'], 400);

try {
    $pdo->beginTransaction();

    // Os preços vêm do banco, nunca do navegador (evita fraude de preço).
    $busca = $pdo->prepare("SELECT id, nome, preco FROM produtos WHERE id = ? AND ativo = 1");
    $linhas = [];
    $total = 0;
    foreach ($itens as $item) {
        $qtd = (int)($item['quantidade'] ?? 0);
        if ($qtd < 1 || $qtd > 99) throw new Exception('Quantidade inválida.');
        $busca->execute([(int)($item['id'] ?? 0)]);
        $prod = $busca->fetch();
        if (!$prod) throw new Exception('Produto não encontrado.');
        $linhas[] = [$prod, $qtd];
        $total += $prod['preco'] * $qtd;
    }

    $codigo = 'RPA-' . random_int(100000, 999999);
    $stmt = $pdo->prepare("INSERT INTO pedidos (codigo, nome_cliente, endereco, pagamento, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$codigo, $nome, $endereco, $pagamento, $total]);
    $pedidoId = $pdo->lastInsertId();

    $ins = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, nome_produto, preco_unitario, quantidade) VALUES (?, ?, ?, ?, ?)");
    foreach ($linhas as [$prod, $qtd]) {
        $ins->execute([$pedidoId, $prod['id'], $prod['nome'], $prod['preco'], $qtd]);
    }

    $pdo->commit();
    responder(['ok' => true, 'codigo' => $codigo]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    responder(['ok' => false, 'erro' => 'Não foi possível salvar o pedido: ' . $e->getMessage()], 500);
}
