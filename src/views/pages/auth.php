<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';



    echo "<h1>Dados Recebidos</h1>";
    echo "<p><strong>Usuário:</strong> " . htmlspecialchars($username) . "</p>";
    echo "<p><strong>Senha:</strong> " . htmlspecialchars($password) . "</p>";
    echo '<a href="home.php">Voltar</a>';
} else {
    header("Location: home.php");
    exit;
}
?>
