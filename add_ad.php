<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");

$conn = new mysqli('localhost', 'root', '', 'propaganda_site');

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Validar e sanitizar os dados de entrada
$content = trim($_POST["content"]);
$link = isset($_POST["link"]) ? trim($_POST["link"]) : null;

// Validar o link se foi fornecido
if ($link && !filter_var($link, FILTER_VALIDATE_URL)) {
    $_SESSION['error'] = "Por favor, insira um link válido (começando com http:// ou https://)";
    header("Location: home.php");
    exit();
}

// Inserir no banco de dados
$stmt = $conn->prepare("INSERT INTO ads (user_id, content, link) VALUES (?, ?, ?)");
if ($stmt === false) {
    die("Erro na preparação da consulta: " . $conn->error);
}

$stmt->bind_param("iss", $_SESSION['user_id'], $content, $link);
if (!$stmt->execute()) {
    $_SESSION['error'] = "Erro ao inserir anúncio: " . $stmt->error;
}

$stmt->close();
$conn->close();
header("Location: home.php");
exit();