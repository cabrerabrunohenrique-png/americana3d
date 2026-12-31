<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/carrinho.css">
    <title>Pagamentos | Americana 3D</title>
</head>
<body>
    <div class="logotipo">
        <h1>Americana 3D</h1>
    </div>

    <div class="espaco"></div>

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
            <a class="letramenu" href="../contato/contato.php">
                <i class="bi bi-envelope"></i> Contato
            </a>
        </div>
        <div>
            <a id="link-carrinho" class="btn btn-success mb-4 mt-3 ms-auto" href="/carrinho/carrinho.php">
                <i class="bi bi-cart"></i> Meu carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho"></span>
            </a>
        </div>
    </header>

    <div class="categoria">
        <h1>PAGAMENTO</h1>
    </div>

    <main class="container my-4">
        <?php
        $accessToken = getenv('MP_ACCESS_TOKEN') ?: 'APP_USR-1367513480153519-123114-e8b2718b25231cd910e38ab3b0b57895-2558911192';


        $mensagemStatus = '';
        $tipoAlerta = '';
        $dadosCobranca = null;

        $pedidoId = (int)($_GET['pedido_id'] ?? $_POST['pedido_id'] ?? 0);
        $listaDeProdutos = $_POST['produtos'] ?? '';
        $subtotalProdutos = 0.0;
        $valorFrete = max(0, (float)($_POST['valor_frete'] ?? 0));
        $totalFinal = 0.0;

        $formaPagamento = $_POST['forma_pagamento'] ?? 'pix';
        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $cpf = preg_replace('/\D/', '', $_POST['cpf'] ?? '');

        $conexao = mysqli_connect("localhost", "root", "", "americana3d");
        if (!$conexao) {
            die('Erro na conexão com o banco: ' . mysqli_connect_error());
        }

        mysqli_set_charset($conexao, 'utf8mb4');

        if ($pedidoId > 0) {
            $stmtPedido = mysqli_prepare(
                $conexao,
                "SELECT subtotal_produtos, valor_frete, valor_total FROM pedidos WHERE id = ?"
            );
            if ($stmtPedido) {
                mysqli_stmt_bind_param($stmtPedido, "i", $pedidoId);
                mysqli_stmt_execute($stmtPedido);
                $resPedido = mysqli_stmt_get_result($stmtPedido);
                if ($pedido = mysqli_fetch_assoc($resPedido)) {
                    $subtotalProdutos = (float)$pedido['subtotal_produtos'];
                    $valorFrete = (float)$pedido['valor_frete'];
                    $totalFinal = (float)$pedido['valor_total'];
                }
                mysqli_stmt_close($stmtPedido);
            }
        } elseif ($listaDeProdutos !== '') {
            $idsBrutos = array_filter(
                array_map('trim', explode(',', $listaDeProdutos)),
                fn($id) => ctype_digit($id) && (int)$id > 0
            );

            if (!empty($idsBrutos)) {
                $contagemPorId = array_count_values(array_map('intval', $idsBrutos));
                $idsUnicos = array_keys($contagemPorId);
                $listaSql = implode(',', $idsUnicos);

                $resProdutos = mysqli_query($conexao, "SELECT id, valor FROM produtos WHERE id IN ($listaSql)");
                while ($item = mysqli_fetch_assoc($resProdutos)) {
                    $idItem = (int)$item['id'];
                    $subtotalProdutos += (float)$item['valor'] * ($contagemPorId[$idItem] ?? 1);
                }
            }
            $totalFinal = round($subtotalProdutos + $valorFrete, 2);
        }

        if ($totalFinal <= 0 && isset($_POST['total'])) {
            $totalFinal = round(max(0, (float)$_POST['total']), 2);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'gerar') {
            if (!in_array($formaPagamento, ['pix', 'bolbradesco'], true)) {
                $mensagemStatus = 'Escolha Pix ou Boleto.';
                $tipoAlerta = 'danger';
            } elseif ($totalFinal <= 0) {
                $mensagemStatus = 'O valor total do pedido precisa ser maior que zero.';
                $tipoAlerta = 'danger';
            } elseif ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($cpf) !== 11) {
                $mensagemStatus = 'Preencha nome completo, e-mail válido e CPF com 11 números.';
                $tipoAlerta = 'danger';
            } else {
                $partesNome = preg_split('/\s+/', $nome, 2);
                $primeiroNome = $partesNome[0];
                $sobrenome = $partesNome[1] ?? $partesNome[0];

               /* $payload = [
                    'transaction_amount' => $totalFinal,
                    'description' => 'Pedido Americana 3D',
                    'payment_method_id' => $formaPagamento,
                    'payer' => [
                        'email' => $email,
                        'first_name' => $primeiroNome,
                        'last_name' => $sobrenome,
                        'identification' => [
                            'type' => 'CPF',
                            'number' => $cpf,
                        ],
                    ],
                ];

                $esquema = 'https';
                $hostApi = implode('.', ['api', 'mercadopago', 'com']);
                $caminhoApi = implode('/', ['', 'v1', 'payments']);
                $urlApiMercadoPago = $esquema . '://' . $hostApi . $caminhoApi;

                $ch = curl_init($urlApiMercadoPago);


                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 20,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $accessToken,
                        'X-Idempotency-Key: ' . uniqid('pedido_', true),
                    ],
                    CURLOPT_POSTFIELDS => json_encode($payload),
                ]);

                $respostaRaw = curl_exec($ch);
                $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $erroCurl = curl_error($ch);
                curl_close($ch);

                $resposta = json_decode($respostaRaw ?: '', true);

                if ($erroCurl !== '' || $httpCode < 200 || $httpCode >= 300 || !is_array($resposta)) {
                    $causa = $resposta['cause'][0]['description'] ?? '';
                    $detalheApi = $resposta['message'] ?? $erroCurl ?: ("HTTP {$httpCode} - resposta: " . substr((string)$respostaRaw, 0, 200));
                    if ($causa !== '') {
                        $detalheApi .= " ({$causa})";
                    }
                    $mensagemStatus = 'Erro ao gerar cobrança: ' . $detalheApi;
                    $tipoAlerta = 'danger';
                } else {
                    $paymentId = (string)($resposta['id'] ?? '');
                    $statusPagamento = (string)($resposta['status'] ?? 'pending');
                    $qrCode = (string)($resposta['point_of_interaction']['transaction_data']['qr_code'] ?? '');
                    $qrCodeBase64 = (string)($resposta['point_of_interaction']['transaction_data']['qr_code_base64'] ?? '');
                    $linkBoleto = (string)($resposta['transaction_details']['external_resource_url'] ?? '');*/
                    
                    $isPix = $formaPagamento === 'pix';
                    $valorFormatado = number_format($totalFinal, 2, '.', '');

                    $payload = [
                        'type' => 'online',
                        'total_amount' => $valorFormatado,
                        'external_reference' => 'pedido_' . ($pedidoId > 0 ? $pedidoId : time()),
                        'processing_mode' => 'automatic',
                        'config' => [
                            'location' => [
                                'state_id' => 'BR-SP',
                            ],
                        ],
                        'transactions' => [
                            'payments' => [
                                [
                                    'amount' => $valorFormatado,
                                    'payment_method' => [
                                        'id' => $formaPagamento,
                                        'type' => $isPix ? 'bank_transfer' : 'ticket',
                                    ],
                                ],
                            ],
                        ],
                        'payer' => [
                            'email' => $email,
                            'first_name' => $primeiroNome,
                            'last_name' => $sobrenome,
                            'identification' => [
                                'type' => 'CPF',
                                'number' => $cpf,
                            ],
                        ],
                    ];

                    $esquema = 'https';
                    $hostApi = implode('.', ['api', 'mercadopago', 'com']);
                    $caminhoApi = implode('/', ['', 'v1', 'orders']);
                    $urlApiMercadoPago = $esquema . '://' . $hostApi . $caminhoApi;

                    $ch = curl_init($urlApiMercadoPago);
                    curl_setopt_array($ch, [
                        CURLOPT_POST => true,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT => 20,
                        CURLOPT_HTTPHEADER => [
                            'accept: application/json',
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $accessToken,
                            'X-Idempotency-Key: ' . uniqid('pedido_', true),
                        ],
                        CURLOPT_POSTFIELDS => json_encode($payload),
                    ]);

                    $respostaRaw = curl_exec($ch);
                    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    $erroCurl = curl_error($ch);
                    curl_close($ch);

                    $resposta = json_decode($respostaRaw ?: '', true);

                    if ($erroCurl !== '' || $httpCode < 200 || $httpCode >= 300 || !is_array($resposta)) {
                        $causa = $resposta['errors'][0]['message'] ?? $resposta['cause'][0]['description'] ?? '';
                        $detalheApi = $resposta['message'] ?? $erroCurl ?: ("HTTP {$httpCode} - resposta: " . substr((string)$respostaRaw, 0, 200));
                        if ($causa !== '') {
                            $detalheApi .= " ({$causa})";
                        }
                        $mensagemStatus = 'Erro ao gerar cobrança: ' . $detalheApi;
                        $tipoAlerta = 'danger';
                    } else {
                        $pagamentoRetorno = $resposta['transactions']['payments'][0] ?? [];
                        $metodoRetorno = $pagamentoRetorno['payment_method'] ?? [];

                        $paymentId = (string)($pagamentoRetorno['id'] ?? $resposta['id'] ?? '');
                        $statusPagamento = (string)($pagamentoRetorno['status'] ?? $resposta['status'] ?? 'action_required');
                        $qrCode = (string)($metodoRetorno['qr_code'] ?? '');
                        $qrCodeBase64 = (string)($metodoRetorno['qr_code_base64'] ?? '');
                        $linkBoleto = (string)($metodoRetorno['ticket_url'] ?? '');


                    $sql = "INSERT INTO pagamentos
                                (payment_id, forma_pagamento, status, valor_total, nome_cliente, email_cliente, cpf_cliente, qr_code, link_boleto)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $stmt = mysqli_prepare($conexao, $sql);
                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssdsssss",
                        $paymentId,
                        $formaPagamento,
                        $statusPagamento,
                        $totalFinal,
                        $nome,
                        $email,
                        $cpf,
                        $qrCode,
                        $linkBoleto
                    );
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);

                    $dadosCobranca = [
                        'id' => $paymentId,
                        'forma' => $formaPagamento,
                        'qr_code' => $qrCode,
                        'qr_code_base64' => $qrCodeBase64,
                        'link_boleto' => $linkBoleto,
                    ];

                    $mensagemStatus = $formaPagamento === 'pix'
                        ? 'Pix gerado com sucesso! Escaneie o QR Code ou copie o código.'
                        : 'Boleto gerado com sucesso!';
                    $tipoAlerta = 'success';
                }
            }
        }

        mysqli_close($conexao);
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
                        <h2 class="h4 mb-3">Escolha como pagar</h2>

                        <form method="post" action="pagamento.php">
                            <input type="hidden" name="pedido_id" value="<?= (int)$pedidoId ?>">
                        
                            <input type="hidden" name="pedido_id" value="<?= (int)$pedidoId ?>">
                            <input type="hidden" name="produtos" value="<?= htmlspecialchars($listaDeProdutos, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="valor_frete" value="<?= number_format($valorFrete, 2, '.', '') ?>">
                            <input type="hidden" name="total" value="<?= number_format($totalFinal, 2, '.', '') ?>">

                            <div class="mb-3">
                                <label class="form-label d-block">Forma de pagamento</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="forma_pagamento" id="forma_pix" value="pix" <?= $formaPagamento === 'pix' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="forma_pix">Pix</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="forma_pagamento" id="forma_boleto" value="bolbradesco" <?= $formaPagamento === 'bolbradesco' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="forma_boleto">Boleto bancário</label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome completo</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nome"
                                    name="nome"
                                    value="<?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?>"
                                    required
                                >
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-7">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>

                                <div class="col-sm-5">
                                    <label for="cpf" class="form-label">CPF</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="cpf"
                                        name="cpf"
                                        maxlength="14"
                                        placeholder="000.000.000-00"
                                        value="<?= htmlspecialchars($cpf, ENT_QUOTES, 'UTF-8') ?>"
                                        required
                                    >
                                </div>
                            </div>

                            <button type="submit" name="acao" value="gerar" class="btn btn-success">
                                <i class="bi bi-qr-code"></i> Gerar Pix ou Boleto
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <h2 class="h4 mb-1">Resumo do pagamento</h2>

                        <div class="border-top pt-3 mt-1">
                            <p class="mb-1 text-body-secondary">
                                Produtos: R$ <?= number_format($subtotalProdutos, 2, ',', '.') ?>
                            </p>
                            <p class="mb-1 text-body-secondary">
                                Frete: R$ <?= number_format($valorFrete, 2, ',', '.') ?>
                            </p>
                            <strong><i class="bi bi-receipt text-success"></i> Total a pagar</strong>
                            <p class="fs-5 fw-bold text-success mb-0">
                                R$ <?= number_format($totalFinal, 2, ',', '.') ?>
                            </p>
                        </div>

                        <?php if ($dadosCobranca): ?>
                            <div class="border-top pt-3 mt-1 d-flex flex-column gap-2">
                                <?php if ($dadosCobranca['forma'] === 'pix'): ?>
                                    <?php if ($dadosCobranca['qr_code_base64'] !== ''): ?>
                                        <div class="text-center">
                                            <img
                                                src="data:image/png;base64,<?= htmlspecialchars($dadosCobranca['qr_code_base64'], ENT_QUOTES, 'UTF-8') ?>"
                                                alt="QR Code Pix"
                                                class="img-fluid border rounded p-2"
                                                style="max-width: 220px;"
                                            >
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($dadosCobranca['qr_code'] !== ''): ?>
                                        <div>
                                            <label for="pix_copia_cola" class="form-label fw-semibold">Pix copia e cola</label>
                                            <textarea
                                                id="pix_copia_cola"
                                                class="form-control"
                                                rows="3"
                                                readonly
                                            ><?= htmlspecialchars($dadosCobranca['qr_code'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                        </div>
                                    <?php endif; ?>
                                <?php elseif ($dadosCobranca['link_boleto'] !== ''): ?>
                                    <a
                                        href="<?= htmlspecialchars($dadosCobranca['link_boleto'], ENT_QUOTES, 'UTF-8') ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-primary"
                                    >
                                        <i class="bi bi-upc-scan"></i> Abrir / imprimir
                                    </a>
                                <?php endif; ?>
                            </div>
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
</body>
</html>
