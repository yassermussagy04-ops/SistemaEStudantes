<?php
session_start();
require '../config/database.php';

// 1. Só aceita quem veio do formulário
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

// 2. Abrir o envelope
$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// 3. Ver se vieram preenchidos
if ($email === '' || $senha === '') {
    $_SESSION['erro_login'] = 'Preencha o email e a senha.';
    header('Location: login.php');
    exit;
}

// 4. Procurar o email na lista
$stmt = $pdo->prepare("SELECT id, nome, email, palavra_passe FROM administrador WHERE email = ? LIMIT 1");
$stmt->execute([$email]);
$admin = $stmt->fetch();

// 5. Comparar a senha
if ($admin && password_verify($senha, $admin['palavra_passe'])) {

    session_regenerate_id(true);

    $_SESSION['admin'] = [
        'id'    => $admin['id'],
        'nome'  => $admin['nome'],
        'email' => $admin['email'],
    ];

    header('Location: ../index.php');
    exit;
}

// 6. Se chegou aqui, algo estava errado
$_SESSION['erro_login'] = 'Email ou senha incorrectos.';
header('Location: login.php');
exit;