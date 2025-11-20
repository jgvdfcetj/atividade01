<?php
include "conexao.php";

// Validar e sanitizar dados
$nome = isset($_POST['nome']) ? htmlspecialchars(trim($_POST['nome'])) : '';
$email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';

// Validação básica
if (empty($nome) || empty($email)) {
    die("Nome e email são obrigatórios! <a href='index.php'>Voltar</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Email inválido! <a href='index.php'>Voltar</a>");
}

// Verificar se já existe (com Prepared Statement)
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Email já existe, mas permite ir para cardápio mesmo assim
    header("Location: cardapio.php");
    exit();
}

// Inserir com Prepared Statement
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (?, ?)");
$stmt->bind_param("ss", $nome, $email);

if ($stmt->execute()) {
    // Redirecionar para cardápio após salvar
    header("Location: cardapio.php");
    exit();
} else {
    echo "Erro ao salvar! " . $conn->error . " <a href='index.php'>Voltar</a>";
}
?>

