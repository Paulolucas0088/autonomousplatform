<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'propaganda_site');

if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}

$ad_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT ads.*, users.username FROM ads JOIN users ON ads.user_id = users.id WHERE ads.id = ?");
$stmt->bind_param("i", $ad_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Propaganda não encontrada.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da Propaganda</title>
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            padding: 30px;
        }

        h2 {
            color: #2c3e50;
        }

        .info-section {
            margin-top: 20px;
        }

        .back-button {
            display: inline-block;
            margin-top: 25px;
            background-color: #3498db;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo htmlspecialchars($row['title']); ?></h2>
        <p><strong>Postado por:</strong> <?php echo htmlspecialchars($row['username']); ?></p>

        <div class="info-section">
            <p><strong>Descrição:</strong><br> <?php echo nl2br(htmlspecialchars($row['content'])); ?></p>

            <?php if (!empty($row['category'])): ?>
                <p><strong>Categoria:</strong> <?php echo htmlspecialchars($row['category']); ?></p>
            <?php endif; ?>

            <?php if (!empty($row['phone'])): ?>
                <p><strong>Telefone para contato:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
            <?php endif; ?>


            <p><strong>Data de criação:</strong> <?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></p>
        </div>

        <a href="home.php" class="back-button">&larr; Voltar para o início</a>
    </div>
</body>
</html>
