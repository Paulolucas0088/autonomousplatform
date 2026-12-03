<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Cadastro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="css/cadastro.css">
</head>
<body>
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal">
            <p>Tem certeza que quer criar uma nova conta?</p>
            <button class="btn btn-sim" onclick="window.location.href='register.php'">
                <i class="fas fa-check"></i> Sim
            </button>
            <button class="btn btn-nao" onclick="window.location.href='home.php'">
                <i class="fas fa-times"></i> Não
            </button>
        </div>
    </div>
</body>
</html>