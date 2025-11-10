<?php
// Script para crear el usuario admin con la contraseña correcta
$hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);

$admin = [
    "id" => "user_001",
    "username" => "admin",
    "password" => $hashedPassword,
    "role" => "admin",
    "name" => "Administrador",
    "email" => "admin@sistema.com",
    "created_at" => date('Y-m-d H:i:s')
];

$users = [$admin];

// Crear directorio si no existe
if (!is_dir('../storage/data')) {
    mkdir('../storage/data', 0777, true);
}

file_put_contents('../storage/data/users.json', json_encode($users, JSON_PRETTY_PRINT));

echo "Usuario admin creado correctamente\n";
echo "Usuario: admin\n";
echo "Contraseña: admin123\n";
echo "Hash: " . $hashedPassword . "\n";
?>
