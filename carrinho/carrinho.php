<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/carrinho.css">
    <title>Carrinho | Americana 3D</title>
</head>

<body>
    <div class="logotipo">
        <h1>Americana <span>3D</span></h1>
        <p>Transformando ideias em realidade</p>
    </div>
    <header class="menu">
        <div>
            <a class="letramenu" href="../index.php">
                <i class="bi bi-house"></i> Início
            </a>
        </div>
        <div>
            <a class="letramenu" href="../produtos/produtos1.php">
                <i class="bi bi-grid"></i> Produtos
            </a>
        </div>
        <div>
            <a class="letramenu" href="../contato.php">
                <i class="bi bi-envelope"></i> Contato
            </a>
        </div>
    </header>
    <div class="espaco"></div>
    <main class="carrinho-container">
        <h1 class="carrinho-titulo">
            <i class="bi bi-cart3"></i>
            Meu Carrinho
        </h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                <?php

                $conexao = mysqli_connect(
                "localhost",
                "root",
                "",
                "americana3d"
                );

                $listaDeProdutos = $_POST['produtos'] ?? '';

                $total = 0;

                if (!empty($listaDeProdutos)) {

                $idsBrutos = array_filter(
                array_map('trim', explode(',', $listaDeProdutos)),
                fn($id) => ctype_digit($id) && (int)$id > 0
                );

                $idsInt = array_map('intval', $idsBrutos);
                $contagemPorId = array_count_values($idsInt);
                $idsUnicos = array_keys($contagemPorId);

                if (!empty($idsUnicos)) {

                $listaSql = implode(',', $idsUnicos);

                $sql = "SELECT id, nome, valor
                    FROM produtos
                    WHERE id IN ($listaSql)";

                $resultado = mysqli_query($conexao, $sql);

                while ($linha = mysqli_fetch_assoc($resultado)) {

                $id = (int)$linha['id'];
                $quantidade = $contagemPorId[$id] ?? 1;

                $nome = htmlspecialchars(
                    $linha['nome'],
                    ENT_QUOTES,
                    'UTF-8'
                );

                $valor = (float)$linha['valor'];
                $subtotal = $valor * $quantidade;

                $total += $subtotal;

                echo "<tr id='linha{$id}' class='linha-produto' data-id='{$id}' data-preco='{$valor}'>";

                echo "<td>{$id}</td>";

                echo "<td>{$nome}</td>";

                echo "<td class='preco-item'>R$ " . number_format($subtotal, 2, ',', '.') . "</td>";

                echo "<td>
                        <div class='input-group input-group-sm' style='max-width: 130px;'>
                            <button
                                type='button'
                                class='btn btn-outline-secondary'
                                onclick='fnAlterarQtd({$id}, -1)'
                            >-</button>
                            <input
                                type='number'
                                id='qtd{$id}'
                                class='form-control text-center input-qtd'
                                value='{$quantidade}'
                                min='1'
                                oninput='fnAtualizarTotal()'
                            >
                            <button
                                type='button'
                                class='btn btn-outline-secondary'
                                onclick='fnAlterarQtd({$id}, 1)'
                            >+</button>
                        </div>
                        </td>";
                echo "<td>
                <div class='d-flex gap-2'>
                    <button
                        type='button'
                        class='btn btn-outline-primary btn-sm'
                        onclick='fnAtualizar({$id})'
                    >
                        <i class='bi bi-arrow-clockwise'></i>
                        Atualizar
                    </button>

                    
                    <button
                        type='button'
                        class='btn btn-outline-danger btn-sm'
                        onclick='fnExcluir({$id})'
                    >
                        <i class='bi bi-trash'></i>
                        Excluir
                    </button>
                </div>
                </td>";

                }
                }
                }

                mysqli_close($conexao);

                ?>
                        

                </tbody>

            </table>

        </div>
        <div class="d-flex justify-content-end align-items-center gap-3 mt-4">
            <span class="fs-5 fw-semibold">Total:</span>
            <span class="carrinho-total">
                R$ <span id="total">
                    <?= number_format($total, 2, ',', '.') ?>
                </span>
            </span>
        </div>
        <hr>
        <form id="form_produtos" method="post" action="carrinho.php">
            <input type="hidden" name="produtos" id="produtos">
        </form>
        <form id="form_venda" method="post" action="../frete.php">
            <input type="hidden" name="produtos" id="produtos_venda">
            <input type="hidden" name="total" id="total_venda">
            <div class="d-flex justify-content-between mt-4">
                <a href="../produtos/produtos1.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i>
                    Continuar Comprando
                </a>
                <button
                    type="button"
                    class="btn btn-success btn-finalizar"
                    onclick="fnFecharCompra()"
                >
                    <i class="bi bi-check-circle"></i>
                    FECHAR COMPRA
                </button>
            </div>
        </form>
    </main>
    
    <script src="/js/app.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            // Verifica se o PHP recebeu os produtos pelo formulário
            const produtosRecebidos = <?php
                echo json_encode(isset($_POST['produtos']));
            ?>;

            // Se não recebeu produtos, recupera do localStorage
            if (!produtosRecebidos) {

                let listaDosProdutos = JSON.parse(
                    localStorage.getItem("lista_dos_codigos")
                ) || [];

                if (listaDosProdutos.length > 0) {

                    document.getElementById("produtos").value =
                        listaDosProdutos.join(",");

                    document.getElementById("form_produtos").submit();
                }
            }

        });
    </script>
    


</body>
</html>

</body>
</html>