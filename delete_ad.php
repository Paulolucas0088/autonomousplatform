<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'propaganda_site');

$ad_id = $_POST["ad_id"];
$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("DELETE FROM ads WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $ad_id, $user_id);
$stmt->execute();

header("Location: home.php");