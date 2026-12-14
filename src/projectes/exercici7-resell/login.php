<?php
require_once('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $contraseña = $_POST['contraseña'];

    if (!isset($email) || !isset($contraseña) || $email === '' || $contraseña === '') {
        echo 'Tots els camps son obligatoris';
    } else {
        $pdo = db();
        $sql = 'SELECT id_usuario, nombre, email, contraseña, rol FROM
        usuarios WHERE email = :email';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch();

        if ($usuario && password_verify($contraseña, $usuari['contraseña'])) {
            echo 'Inici de sessió correcte. Benvingut, ' . $usuari['nombre'];
            $_SESSION['usuari_id'] = $usuario['id_usuario'];
            $_SESSION['usuari_nom'] = $usuario['nombre'];
            $_SESSION['usuari_email'] = $usuario['email'];
            $_SESSION['usuari_rol'] = $usuario['rol'];
        } else {
            echo 'Correu o contrasenya incorrectes';
        }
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
    margin-bottom: 30px;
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

<h1>INICI DE SESSIÓ D'USUARI</h1>

<form action="index.php" method="POST">
    Email <input type="email" name="email" required>
    Contraseña <input type="password" name="contrasenya" required>
    <button type="submit">ENTRAR</button>
</form>

<a href="registre.php">NO TINC UN COMPTE CREAT</a>
