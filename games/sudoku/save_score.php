<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$score = 100; // Puedes calcularlo dinámicamente

$stmt = $pdo->prepare("INSERT INTO scores (user_id, score) VALUES (?, ?)");
$stmt->execute([$user_id, $score]);

echo "Puntaje guardado";
