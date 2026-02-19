<?php
    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        die("Acesso inválido.");
    }

    $nome            = trim($_POST['nome'] ?? '');
    $apelido         = trim($_POST['apelido'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $data_nascimento = trim($_POST['data_nascimento'] ?? '');
    $pais            = $_POST['pais'] ?? '';
    $experiencia     = $_POST['experiencia'] ?? '';
    $interesses      = $_POST['interesses'] ?? [];
    $curriculo       = $_POST['curriculo'] ?? '';
    $exp_salario     = $_POST['exp_salario'] ?? '';
    $observacao      = trim($_POST['observacao'] ?? '');

    $data_formatado = '';
    $erros = [];

    if (empty($nome)) $erros[] = "O campo nome é obrigatório.";
    if (empty($email)) $erros[] = "O campo e-mail é obrigatório.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "O e-mail informado é inválido.";
    }
    if (empty($data_nascimento)) $erros[] = "A campo data de nascimento é obrigatória.";
    if (!empty($data_nascimento)) {
        $data = new DateTime($data_nascimento);
        $data_formatada = $data->format('d/m/Y');
    }
    if (empty($pais)) $erros[] = "O campo país é obrigatório.";
    if (empty($experiencia)) $erros[] = "O nível de experiência é obrigatório.";
    if (empty($interesses)) $erros[] = "Selecione pelo menos uma área de interesse.";
    if (empty($exp_salario)) $erros[] = "A expectativa salarial é obrigatória.";

    $uploadPath = "";
    if(isset($_FILES['curriculo']) && $_FILES['curriculo']['error'] === 0){
        $arquivoNome = $_FILES['curriculo']['name'];
        $arquivoTmp  = $_FILES['curriculo']['tmp_name'];
        $extensao    = strtolower(pathinfo($arquivoNome, PATHINFO_EXTENSION));

        if($extensao === "pdf"){
            $uploadPath = "uploads/pdf/" . uniqid() . ".pdf";
        }elseif($extensao === "doc"){
            $uploadPath = "uploads/doc/" . uniqid() . ".doc";
        }elseif($extensao === "docx"){
            $uploadPath = "uploads/doc/" . uniqid() . ".docx";
        }else{
            $erros[] = "Formato de arquivo não permitido. Apenas PDF, DOC ou DOCX.";
        }

        if(empty($erros)){
            move_uploaded_file($arquivoTmp, $uploadPath);
        }

    }else{
    $erros[] = "Erro no upload do currículo.";
    }

    if (!empty($erros)) {
        echo "<h3>Erros encontrados:</h3><ul>";
        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul>";
        echo '<a href="javascript:history.back()">Voltar</a>';
        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <title>Resumo do Registo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <div class="card shadow p-4">
        <h2 class="mb-4">Resumo do Registo</h2>

        <p><strong>Nome:</strong> <?= htmlspecialchars($nome) ?> <?= htmlspecialchars($apelido) ?></p>
        <p><strong>E-mail:</strong> <?= htmlspecialchars($email) ?></p>
        <p><strong>Data de Nascimento:</strong> <?= htmlspecialchars($data_formatada)?></p>
        <p><strong>País:</strong> <?= htmlspecialchars($pais) ?></p>
        <p><strong>Nível de Experiência:</strong> <?= htmlspecialchars($experiencia) ?></p>
        <p><strong>Expectativa Salarial:</strong> R$ <?= htmlspecialchars($exp_salario) ?></p>

        <p><strong>Áreas de Interesse:</strong></p>
        <ul>
            <?php foreach ($interesses as $interesse): ?>
                <li><?= htmlspecialchars($interesse) ?></li>
            <?php endforeach; ?>
        </ul>

        <p>
            <strong>Currículo Enviado:</strong><br>
            <a href="<?= $uploadPath ?>" target="_blank">Abrir Currículo</a>
        </p>

        <?php if (!empty($observacao)): ?>
            <p><strong>Observações:</strong><br>
                <?= nl2br(htmlspecialchars($observacao)) ?>
            </p>
        <?php endif; ?>

        <a href="form_cadastro.html" class="btn btn-primary mt-3">Voltar ao Formulário</a>
    </div>

</body>
</html>