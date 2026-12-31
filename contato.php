<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/index.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Contato | Americana 3D</title>
</head>
<body>

    <!-- CABEÇALHO -->
    <div class="logotipo">
        <h1>Americana <span>3D</span></h1>
        <p>Transformando ideias em realidade</p>
    </div>

    <!-- MENU -->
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
            <a id="link-carrinho" class="btn btn-success" href="/carrinho/carrinho.php">
                <i class="bi bi-cart3"></i>
                Meu Carrinho
                <span class="badge text-bg-danger" id="qtd-carrinho">0</span>
            </a>
        </div>

    </header>


    <div class="categoria">
        <h1>CONTATO</h1>
    </div>

    <main class="container my-4">
        <?php
        $mensagemStatus = '';
        $tipoAlerta = '';

        $nome = '';
        $email = '';
        $telefone = '';
        $assunto = '';
        $mensagem = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');
            $assunto = trim($_POST['assunto'] ?? '');
            $mensagem = trim($_POST['mensagem'] ?? '');

            if ($nome === '' || $email === '' || $mensagem === '') {
                $mensagemStatus = 'Preencha nome, e-mail e mensagem para enviar.';
                $tipoAlerta = 'danger';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $mensagemStatus = 'Informe um endereço de e-mail válido.';
                $tipoAlerta = 'danger';
            } else {
    $conexao = mysqli_connect("localhost", "root", "", "americana3d");

    if (!$conexao) {
        $mensagemStatus = 'Erro ao conectar com o banco de dados.';
        $tipoAlerta = 'danger';
    } else {
            mysqli_set_charset($conexao, 'utf8mb4');

            $sql = "INSERT INTO contatos (nome, email, telefone, assunto, mensagem)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $nome,
                $email,
                $telefone,
                $assunto,
                $mensagem
            );

            if (mysqli_stmt_execute($stmt)) {
                $mensagemStatus = 'Mensagem enviada com sucesso! Em breve entraremos em contato.';
                $tipoAlerta = 'success';

                $nome = '';
                $email = '';
                $telefone = '';
                $assunto = '';
                $mensagem = '';
            } else {
                $mensagemStatus = 'Não foi possível salvar a mensagem. Tente novamente.';
                $tipoAlerta = 'danger';
            }

            mysqli_stmt_close($stmt);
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
                        <h2 class="h4 mb-3">Envie uma mensagem</h2>

                        <form method="post" action="contato.php">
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
                                <div class="col-sm-6">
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

                                <div class="col-sm-6">
                                    <label for="telefone" class="form-label">WhatsApp / Telefone</label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="telefone"
                                        name="telefone"
                                        placeholder="(19) 99999-9999"
                                        value="<?= htmlspecialchars($telefone, ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="assunto" class="form-label">Assunto</label>
                                <select class="form-select" id="assunto" name="assunto">
                                    <option value="Orçamento 3D" <?= $assunto === 'Orçamento 3D' ? 'selected' : '' ?>>Orçamento de impressão 3D</option>
                                    <option value="Dúvida sobre produto" <?= $assunto === 'Dúvida sobre produto' ? 'selected' : '' ?>>Dúvida sobre produto</option>
                                    <option value="Pedido em andamento" <?= $assunto === 'Pedido em andamento' ? 'selected' : '' ?>>Pedido em andamento</option>
                                    <option value="Outro" <?= $assunto === 'Outro' ? 'selected' : '' ?>>Outro</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="mensagem" class="form-label">Mensagem</label>
                                <textarea
                                    class="form-control"
                                    id="mensagem"
                                    name="mensagem"
                                    rows="4"
                                    required
                                ><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-send"></i> Enviar mensagem
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex flex-column gap-3">
                        <h2 class="h4 mb-1">Canais de atendimento</h2>

                        <div>
                            <strong><i class="bi bi-whatsapp text-success"></i> WhatsApp</strong>
                            <p class="mb-0 text-body-secondary">(19) 99999-9999</p>
                        </div>

                        <div>
                            <strong><i class="bi bi-envelope text-primary"></i> E-mail</strong>
                            <p class="mb-0 text-body-secondary">contato@americana3d.com.br</p>
                        </div>

                        <div>
                            <strong><i class="bi bi-instagram text-danger"></i> Instagram</strong>
                            <p class="mb-0 text-body-secondary">@americana3d</p>
                        </div>

                        <div>
                            <strong><i class="bi bi-geo-alt text-secondary"></i> Localização</strong>
                            <p class="mb-0 text-body-secondary">Americana - SP</p>
                        </div>

                        <div>
                            <strong><i class="bi bi-clock text-secondary"></i> Horário</strong>
                            <p class="mb-0 text-body-secondary">Segunda a sexta, das 9h às 18h</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
     <footer class="rodape">
        <p>© Americana 3D | Impressão 3D com criatividade e qualidade</p>
    </footer>

    <script src="/js/app.js"></script>
</body>
</html>
