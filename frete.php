<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Frete e Envio | Americana 3D</title>
</head>
<body>
    <div class="logotipo">
        <h1>Americana 3D</h1>
    </div>

    <div class="espaco"></div>

    <header class="menu">
        <div>
            <a class="letramenu" href="../index.php">inicio</a>
        </div>
        <div>
            <a class="letramenu" href="../produtos/produtos1.php">produtos</a>
        </div>
        <div>
            <a class="letramenu" href="../contato/contato.php">contato</a>
        </div>
        <div>
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho"></span>
            </a>
        </div>
    </header>

    <div class="categoria">
        <h1>ENDEREÇO DE ENVIO</h1>
    </div>

    <main class="container my-4">
        <?php
            function buscarFaixaFrete(mysqli $conexao, string $cep): ?array
            {
                $sql = "SELECT regiao, valor, prazo_dias
                        FROM faixas_frete
                        WHERE ? BETWEEN cep_inicio AND cep_fim
                        ORDER BY (CAST(cep_fim AS UNSIGNED) - CAST(cep_inicio AS UNSIGNED)) ASC
                        LIMIT 1";

                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt, "s", $cep);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);
                $faixa = mysqli_fetch_assoc($resultado) ?: null;
                mysqli_stmt_close($stmt);

                return $faixa;
            }

            $mensagemStatus = '';
            $tipoAlerta = '';
            $resultadoFrete = null;

            $cep = '';
            $rua = '';
            $numero = '';
            $complemento = '';
            $bairro = '';
            $cidade = '';
            $uf = '';
            $telefone = '';
            $referencia = '';
            $listaDeProdutos = '';
            $subtotalProdutos = 0.0;
            $pedidoId = (int)($_POST['pedido_id'] ?? $_GET['pedido'] ?? 0);
            $enderecoId = (int)($_POST['endereco_id'] ?? 0);

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $acao = $_POST['acao'] ?? 'salvar';
                $cep = preg_replace('/\D/', '', $_POST['cep'] ?? '');
                $rua = trim($_POST['rua'] ?? '');
                $numero = trim($_POST['numero'] ?? '');
                $complemento = trim($_POST['complemento'] ?? '');
                $bairro = trim($_POST['bairro'] ?? '');
                $cidade = trim($_POST['cidade'] ?? '');
                $uf = strtoupper(trim($_POST['uf'] ?? ''));
                $telefone = trim($_POST['telefone'] ?? '');
                $referencia = trim($_POST['referencia'] ?? '');
                $listaDeProdutos = $_POST['produtos'] ?? '';

                if (strlen($cep) !== 8) {
                    $mensagemStatus = 'Informe um CEP válido com 8 números.';
                    $tipoAlerta = 'danger';
                } else {
                    $conexao = mysqli_connect("localhost", "root", "", "americana3d");

                    if (!$conexao) {
                        $mensagemStatus = 'Erro ao conectar com o banco de dados.';
                        $tipoAlerta = 'danger';
                    } else {
                        mysqli_set_charset($conexao, 'utf8mb4');
                        $resultadoFrete = buscarFaixaFrete($conexao, $cep);

                        $idsBrutos = array_filter(
                            array_map('trim', explode(',', $listaDeProdutos)),
                            fn($id) => ctype_digit($id) && (int)$id > 0
                        );

                        if (!empty($idsBrutos)) {
                            $contagemPorId = array_count_values(array_map('intval', $idsBrutos));
                            $idsUnicos = array_keys($contagemPorId);
                            $listaSql = implode(',', $idsUnicos);

                            $sqlProdutos = "SELECT id, valor FROM produtos WHERE id IN ($listaSql)";
                            $resProdutos = mysqli_query($conexao, $sqlProdutos);

                            while ($item = mysqli_fetch_assoc($resProdutos)) {
                                $idItem = (int)$item['id'];
                                $qtdItem = $contagemPorId[$idItem] ?? 1;
                                $subtotalProdutos += (float)$item['valor'] * $qtdItem;
                            }
                        }

                        if (!$resultadoFrete) {
                            $mensagemStatus = 'Não encontramos uma faixa de frete para este CEP.';
                            $tipoAlerta = 'warning';
                        } elseif ($acao === 'salvar') {
                            if ($rua === '' || $numero === '' || $bairro === '' || $cidade === '' || strlen($uf) !== 2) {
                                $mensagemStatus = 'Preencha rua, número, bairro, cidade e UF para cadastrar o envio.';
                                $tipoAlerta = 'danger';
                            } else {
                                $regiaoFrete = $resultadoFrete['regiao'];
                                $valorFrete = (float)$resultadoFrete['valor'];
                                $prazoDias = (int)$resultadoFrete['prazo_dias'];

                                $sql = "INSERT INTO enderecos_entrega
                                            (cep, rua, numero, complemento, bairro, cidade, uf, telefone, referencia, regiao_frete, valor_frete, prazo_dias)
                                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                                $stmt = mysqli_prepare($conexao, $sql);
                                mysqli_stmt_bind_param(
                                    $stmt,
                                    "ssssssssssdi",
                                    $cep,
                                    $rua,
                                    $numero,
                                    $complemento,
                                    $bairro,
                                    $cidade,
                                    $uf,
                                    $telefone,
                                    $referencia,
                                    $regiaoFrete,
                                    $valorFrete,
                                    $prazoDias
                                );

                                if (mysqli_stmt_execute($stmt)) {
                                    $enderecoId = (int)mysqli_insert_id($conexao);
                                    $mensagemStatus = 'Endereço cadastrado e frete calculado com sucesso!';
                                    $tipoAlerta = 'success';
                                } else {
                                    $mensagemStatus = 'Não foi possível salvar o endereço. Tente novamente.';
                                    $tipoAlerta = 'danger';
                                }

                                mysqli_stmt_close($stmt);
                            }
                        }

                        if ($resultadoFrete && $pedidoId > 0) {
                            $valorFreteAtual = round((float)$resultadoFrete['valor'], 2);

                            $sqlUpdate = "UPDATE pedidos
                                        SET valor_frete = ?,
                                            valor_total = subtotal_produtos + ?,
                                            endereco_id = COALESCE(NULLIF(?, 0), endereco_id)
                                        WHERE id = ?";
                            $stmtUpd = mysqli_prepare($conexao, $sqlUpdate);
                            mysqli_stmt_bind_param($stmtUpd, "ddii", $valorFreteAtual, $valorFreteAtual, $enderecoId, $pedidoId);
                            mysqli_stmt_execute($stmtUpd);
                            mysqli_stmt_close($stmtUpd);
                        }

                        mysqli_close($conexao);
                    }
                }
            }
            ?>


        <?php if ($mensagemStatus !== ''): ?>
            <div class="alert alert-<?= $tipoAlerta ?>" role="alert">
                <?= htmlspecialchars($mensagemStatus, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-3">Dados para entrega</h2>

                        <form method="post" action="frete.php">
                            <input type="hidden" name="pedido_id" value="<?= $pedidoId ?>">
                            <input type="hidden" name="endereco_id" value="<?= $enderecoId ?>">
                            <input type="hidden" name="produtos" id="produtos_frete" value="<?= htmlspecialchars($listaDeProdutos, ENT_QUOTES, 'UTF-8') ?>">


                            <div class="row g-3 align-items-end mb-3">
                                <div class="col-sm-6">
                                    <label for="cep" class="form-label">CEP de destino</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="cep"
                                        name="cep"
                                        maxlength="9"
                                        placeholder="13455-000"
                                        value="<?= htmlspecialchars($cep, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>
                                <div class="col-sm-6">
                                    <button type="submit" name="acao" value="calcular" class="btn btn-outline-primary" formnovalidate>
                                        <i class="bi bi-truck"></i> Calcular frete
                                    </button>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-9">
                                    <label for="rua" class="form-label">Rua / Avenida</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="rua"
                                        name="rua"
                                        value="<?= htmlspecialchars($rua, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-sm-3">
                                    <label for="numero" class="form-label">Número</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="numero"
                                        name="numero"
                                        value="<?= htmlspecialchars($numero, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-5">
                                    <label for="complemento" class="form-label">Complemento</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="complemento"
                                        name="complemento"
                                        placeholder="Apto, bloco (opcional)"
                                        value="<?= htmlspecialchars($complemento, ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                </div>

                                <div class="col-sm-7">
                                    <label for="bairro" class="form-label">Bairro</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                                                            id="bairro"
                                        name="bairro"
                                        value="<?= htmlspecialchars($bairro, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-9">
                                    <label for="cidade" class="form-label">Cidade</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="cidade"
                                        name="cidade"
                                        value="<?= htmlspecialchars($cidade, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-sm-3">
                                    <label for="uf" class="form-label">UF</label>
                                    <input
                                        type="text"
                                        class="form-control text-uppercase"
                                        id="uf"
                                        name="uf"
                                        maxlength="2"
                                        placeholder="SP"
                                        value="<?= htmlspecialchars($uf, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-sm-5">
                                    <label for="telefone" class="form-label">WhatsApp / Telefone</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="telefone"
                                        name="telefone"
                                        placeholder="(19) 99999-9999"
                                        value="<?= htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-sm-7">
                                    <label for="referencia" class="form-label">Ponto de referência</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="referencia"
                                        name="referencia"
                                        placeholder="Próximo à praça, mercado... (opcional)"
                                        value="<?= htmlspecialchars($referencia, ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                </div>
                            </div>


                            <button type="submit" name="acao" value="salvar" class="btn btn-success">
                                <i class="bi bi-check-circle"></i> Calcular e cadastrar endereço
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <h2 class="h4 mb-1">Resumo do frete</h2>

                        <?php if ($resultadoFrete): ?>
                            <div>
                                <strong><i class="bi bi-map text-primary"></i> Região</strong>
                                <p class="mb-0 text-body-secondary">
                                    <?= htmlspecialchars($resultadoFrete['regiao'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div>
                                <strong><i class="bi bi-cash-coin text-success"></i> Valor do frete</strong>
                                <p class="mb-0 text-body-secondary">
                                    R$ <?= number_format((float)$resultadoFrete['valor'], 2, ',', '.') ?>
                                </p>
                            </div>

                            <div>
                                <strong><i class="bi bi-clock text-secondary"></i> Prazo estimado</strong>
                                <p class="mb-0 text-body-secondary">
                                    <?= (int)$resultadoFrete['prazo_dias'] ?> dia(s) útil(eis)
                                </p>
                            </div>
                             <div>
                                <strong><i class="bi bi-clock text-secondary"></i> Prazo estimado</strong>
                                <p class="mb-0 text-body-secondary">
                                    <?= (int)$resultadoFrete['prazo_dias'] ?> dia(s) útil(eis)
                                </p>
                            </div>

                            
                            <?php $totalComFrete = $subtotalProdutos + (float)$resultadoFrete['valor']; ?>

                          <div class="border-top pt-3 mt-1 d-flex justify-content-between align-items-center gap-3">
                            <div>
                                <p class="mb-1 text-body-secondary">
                                    Produtos: R$ <?= number_format($subtotalProdutos, 2, ',', '.') ?>
                                </p>
                                <strong><i class="bi bi-receipt text-success"></i> Total (produtos + frete)</strong>
                                <p class="fs-5 fw-bold text-success mb-0">
                                    R$ <?= number_format($totalComFrete, 2, ',', '.') ?>
                                </p>
                            </div>

                           <form method="post" action="criar_pedido.php" class="m-0">
                                <input type="hidden" name="produtos" value="<?= htmlspecialchars($listaDeProdutos, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="valor_frete" value="<?= number_format((float)$resultadoFrete['valor'], 2, '.', '') ?>">
                                <input type="hidden" name="total_com_frete" value="<?= number_format((float)$totalComFrete, 2, '.', '') ?>">
                                <input type="hidden" name="endereco_id" value="<?= (int)$enderecoId ?>">
                                <button type="submit" class="btn btn-success text-nowrap">
                                    <i class="bi bi-check-circle"></i> Finalizar pedido
                                </button>
                            </form>


                            


                        </div>
                            
                        <?php else: ?>
                            <p class="mb-0 text-body-secondary">
                                Informe o CEP de destino e clique em <strong>Calcular frete</strong> ou cadastre o endereço completo para ver região, valor e prazo.
                            </p>
                        <?php endif; ?>

                        <div>
                            <strong><i class="bi bi-geo-alt text-secondary"></i> Origem do envio</strong>
                            <p class="mb-0 text-body-secondary">Americana - SP</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="/js/app.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const campoProdutos = document.getElementById("produtos_frete");
            if (!campoProdutos) return;

            const listaDosProdutos = JSON.parse(
                localStorage.getItem("lista_dos_codigos")
            ) || [];

            if (listaDosProdutos.length > 0 && campoProdutos.value === "") {
                campoProdutos.value = listaDosProdutos.join(",");
            }
        });
        </script>

</body>
</html>
