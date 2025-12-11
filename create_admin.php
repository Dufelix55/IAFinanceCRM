<?php
require_once 'src/db.php';

$nome = 'Administrador';
$email = 'admin@iafinance.com';
$senha = 'admin123';
$role = 'admin';

// Hash da senha
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

try {
    // Verifica se já existe
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo "Usuário admin já existe!\n";
        echo "Email: $email\n";
        echo "Senha: (a mesma que você definiu anteriormente)\n";
        exit;
    }

    // Insere novo admin
    $stmt = $pdo->prepare("INSERT INTO users (nome, email, senha_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nome, $email, $senha_hash, $role]);

    echo "Usuário Admin criado com sucesso!\n";
    echo "--------------------------------\n";
    echo "Email: $email\n";
    echo "Senha: $senha\n";
    echo "--------------------------------\n";

} catch (PDOException $e) {
    echo "Erro ao criar admin: " . $e->getMessage();
}
?>