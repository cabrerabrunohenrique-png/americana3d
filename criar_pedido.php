<?php
$listaDeProdutos = $_POST['produtos'] ?? '';
$valorFrete = round(max(0, (float)($_POST['valor_frete'] ?? 0)), 2);

$idsBrutos = array_filter(
    array_map('trim', explode(',', $listaDeProdutos)),
    fn($id) => ctype_digit($id) && (int)$id > 0
);

if (empty($idsBrutos)) {
    header('Location: carrinho.php');
    exit;
}

$conexao = mysqli_connect("localhost", "root", "", "americana3d");
if (!$conexao) {
    die('Erro ao conectar com o banco de dados.');
}
mysqli_set_charset($conexao, 'utf8mb4');

$contagemPorId = array_count_values(array_map('intval', $idsBrutos));
$idsUnicos = array_keys($contagemPorId);
$listaSql = implode(',', $idsUnicos);

$res = mysqli_query($conexao, "SELECT id, valor FROM produtos WHERE id IN ($listaSql)");

$itens = [];
$subtotalProdutos = 0.0;

while ($linha = mysqli_fetch_assoc($res)) {
    $id = (int)$linha['id'];
    $qtd = $contagemPorId[$id] ?? 1;
    $valorUnitario = (float)$linha['valor'];
    $subtotal = round($valorUnitario * $qtd, 2);

    $subtotalProdutos += $subtotal;
    $itens[] = [
        'produto_id' => $id,
        'quantidade' => $qtd,
        'valor_unitario' => $valorUnitario,
        'subtotal' => $subtotal,
    ];
}

if (empty($itens)) {
    mysqli_close($conexao);
    header('Location: carrinho.php');
    exit;
}

$subtotalProdutos = round($subtotalProdutos, 2);
$valorTotal = round($subtotalProdutos + $valorFrete, 2);

mysqli_begin_transaction($conexao);

try {
    $sqlPedido = "INSERT INTO pedidos (subtotal_produtos, valor_frete, valor_total, status)
                  VALUES (?, ?, ?, 'aberto')";
    $stmtPedido = mysqli_prepare($conexao, $sqlPedido);
    mysqli_stmt_bind_param($stmtPedido, "ddd", $subtotalProdutos, $valorFrete, $valorTotal);
    mysqli_stmt_execute($stmtPedido);
    $pedidoId = (int)mysqli_insert_id($conexao);
    mysqli_stmt_close($stmtPedido);

    $sqlItem = "INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, valor_unitario, subtotal)
                VALUES (?, ?, ?, ?, ?)";
    $stmtItem = mysqli_prepare($conexao, $sqlItem);

    foreach ($itens as $item) {
        mysqli_stmt_bind_param(
            $stmtItem,
            "iiidd",
            $pedidoId,
            $item['produto_id'],
            $item['quantidade'],
            $item['valor_unitario'],
            $item['subtotal']
        );
        mysqli_stmt_execute($stmtItem);
    }

    mysqli_stmt_close($stmtItem);
    mysqli_commit($conexao);
    mysqli_close($conexao);

    header('Location: pagamento.php?pedido_id=' . $pedidoId);
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conexao);
    mysqli_close($conexao);
    die('Não foi possível criar o pedido: ' . $e->getMessage());
}
