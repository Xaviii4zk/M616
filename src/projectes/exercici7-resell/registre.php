<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    if ($nombre === '' || $email === '' || $contraseña === '') {
        echo '<p class="mensaje error">Tots els camps són obligatoris</p>';
    } else {
        $pdo = db();

        $sql = 'INSERT INTO usuarios (nombre, email, contraseña) VALUES (:nombre, :email, :contrasena)';        $stmt = $pdo->prepare($sql);
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'nombre' => $nombre,
            'email' => $email,
            'contrasena' => password_hash($contraseña, PASSWORD_DEFAULT)
        ]);

        echo '<p class="mensaje correcto">Usuari registrat correctament!</p>';
    }
}
?>

<style>

body {
    margin: 0;
    padding: 40px 20px;
    font-family: Arial, sans-serif;
    background-color: #eaf0f8;
    color: #1e293b;
}

h1 {
    text-align: center;
    color: #1e3a8a;
    margin-bottom: 35px;
    font-size: 30px;
}

form {
    background-color: white;
    max-width: 380px;
    margin: 0 auto;
    padding: 35px;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.10);
    display: flex;
    flex-direction: column;
    gap: 12px;
}

input {
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    margin-bottom: 12px;
    outline: none;
}

input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 5px rgba(37, 99, 235, 0.2);
}

button {
    background-color: #2563eb;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s;
}

button:hover {
    background-color: #1d4ed8;
}

a {
    display: block;
    text-align: center;
    margin: 25px auto;
    color: #2563eb;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}


.mensaje {
    max-width: 380px;
    margin: 20px auto;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    font-weight: bold;
    font-size: 14px;
}

.mensaje.correcto {
    background-color: #dcfce7;
    color: #166534;
    border: 1px solid #86efac;
}

.mensaje.error {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

</style>

<h1>REGISTRE USUARI</h1>

<form method="post">
    Nom<input type="text" name="nombre" required>
    Email<input type="email" name="email" required>
    Contrasenya<input type="password" name="contraseña" required minlength="8">
    <button type="submit">REGISTER</button>
</form>

<a href="login.php">JA TINC UN COMPTE CREAT</a>