<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Carrinho | Americana 3D</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Ícones Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <!-- CSS do seu site -->
    <link rel="stylesheet" href="../css/index.css">

    <style>
        .carrinho-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 25px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .carrinho-titulo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #333;
        }

        .carrinho-total {
            font-size: 24px;
            font-weight: bold;
            color: #198754;
        }

        .btn-finalizar {
            padding: 12px 30px;
            font-size: 18px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <!-- LOGOTIPO -->
    <div class="logotipo">
        <h1>Americana 3D</h1>
    </div>

    <div class="espaco"></div>

    <!-- MENU -->
    <header class="menu">
        <div><a class="letramenu" href="../index.php">Início</a></div>
        <div><a class="letramenu" href="">Produtos</a></div>
        <div><a class="letramenu" href="">Contato</a></div>
        <div><a class="letramenu" href="">Quem Somos</a></div>
    </header>

    <div class="espaco"></div>

    <!-- CARRINHO -->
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

                        // Validar os IDs recebidos
                        $ids = array_filter(
                            array_map('trim', explode(',', $listaDeProdutos)),
                            fn($id) => ctype_digit($id) && (int)$id > 0
                        );

                        $ids = array_unique(array_map('intval', $ids));

                        if (!empty($ids)) {

                            $listaDeProdutos = implode(',', $ids);

                            $sql = "SELECT id, nome, valor
                                    FROM produtos
                                    WHERE id IN ($listaDeProdutos)";

                            $resultado = mysqli_query($conexao, $sql);

                            while ($linha = mysqli_fetch_assoc($resultado)) {

                                $id = (int)$linha['id'];

                                $nome = htmlspecialchars(
                                    $linha['nome'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );

                                $valor = (float)$linha['valor'];

                                $total += $valor;

                                echo "<tr id='linha{$id}'>";

                                echo "<td>{$id}</td>";

                                echo "<td>{$nome}</td>";

                                echo "<td>R$ " . number_format($valor, 2, ',', '.') . "</td>";

                                echo "<td>
                                        <button
                                            type='button'
                                            class='btn btn-outline-danger btn-sm'
                                            onclick='fnExcluir({$id})'
                                        >
                                            <i class='bi bi-trash'></i>
                                            Excluir
                                        </button>
                                      </td>";

                                echo "</tr>";
                            }
                        }
                    }

                    mysqli_close($conexao);

                    ?>

                </tbody>

            </table>

        </div>

        <!-- TOTAL -->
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

        <!-- FORMULÁRIO DE FINALIZAÇÃO -->
        <form id="form_venda" method="post" action="vendas/vendas.php">

            <input type="hidden" name="produtos" id="produtos">

            <input type="hidden" name="total" id="total_venda">

            <div class="d-flex justify-content-between mt-4">

                <a href="../index.php" class="btn btn-outline-secondary">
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