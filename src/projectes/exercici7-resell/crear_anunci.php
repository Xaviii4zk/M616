<?php
require_once('config.php');
$pdo = db();
// ----------------------------------------------------
// PROCESSAR EL FORMULARI
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $titulo = $_POST['titulo'];
  $descripcio = $_POST['descripcio'];
  $preu = $_POST['preu'];
  $categoria = $_POST['categoria'];
    $fotografia = $_POST['fotografia'] ?? '';

    $sql = '
        INSERT INTO anuncios
        (id_usuario, id_categoria, titulo, descripcion, precio, fotografia)
        VALUES
        (:id_usuario, :id_categoria, :titulo, :descripcion, :precio, :fotografia)
    ';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id_usuario' => 1,
        'id_categoria' => $categoria,
        'titulo' => $titulo,
        'descripcion' => $descripcio,
        'precio' => $preu,
        'fotografia' => $fotografia
    ]);
    
    echo '<p>El anuncio se ha creado de manera satisfactoria!</p>';
    header('Location: crear_anunci.php');
    exit;
}
// ----------------------------------------------------
// OBTENIR VIDEOJOCS PER AL SELECT
// ----------------------------------------------------

$sql = 'SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria';
$stmt = $pdo->query($sql);
$categorias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear el teu propi anunci</title>
    <style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f3f5f7;
    color: #263238;
    min-height: 100vh;
    padding: 50px 20px;
}

h1 {
    text-align: center;
    font-size: 32px;
    color: #183b35;
    margin-bottom: 12px;
}

h1::after {
    content: "";
    display: block;
    width: 60px;
    height: 4px;
    background-color: #38a47b;
    margin: 18px auto 35px;
    border-radius: 10px;
}

form {
    width: 100%;
    max-width: 650px;
    margin: auto;
    background-color: white;
    padding: 40px;
    border-radius: 15px;
    border: 1px solid #e2e8e5;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
}

label {
    display: block;
    font-size: 15px;
    font-weight: bold;
    color: #344b44;
    margin-bottom: 20px;
}

input,
textarea,
select {
    display: block;
    width: 100%;
    margin-top: 10px;
    padding: 13px;
    border: 1px solid #d8e0dc;
    border-radius: 8px;
    background-color: #fafbfc;
    color: #263238;
    font-size: 15px;
    font-family: Arial, Helvetica, sans-serif;
    outline: none;
    transition: border 0.2s, box-shadow 0.2s;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #38a47b;
    box-shadow: 0 0 0 3px rgba(56, 164, 123, 0.12);
    background-color: white;
}

textarea {
    min-height: 130px;
    resize: vertical;
}

select {
    cursor: pointer;
}

button {
    width: 100%;
    padding: 15px;
    margin-top: 10px;
    background-color: #246b50;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: background-color 0.2s, transform 0.2s;
}

button:hover {
    background-color: #18543d;
    transform: translateY(-2px);
}

button:active {
    transform: translateY(0);
}

body > p {
    max-width: 650px;
    margin: 0 auto 20px;
    padding: 15px;
    background-color: #e6f5ed;
    color: #246b50;
    border: 1px solid #c5e6d3;
    border-radius: 8px;
    text-align: center;
}

@media (max-width: 600px) {
    body {
        padding: 30px 15px;
    }

    h1 {
        font-size: 26px;
    }

    form {
        padding: 25px 20px;
    }
}

    </style>
</head>
<body>
    <h1>Crear anunci</h1>
    <form method="post">
        <label>
            Titulo:
            <input type="text" name="titulo">
        </label>
        <br><br>
        <label>
            Descripció:
            <textarea name="descripcio"></textarea>
        </label>
        <br><br>
        <label>
            Preu:
            <input type="number" name="preu">
        </label>
        <br><br>
        <label>
            Categoria
            <select name="categoria">
            <?php foreach ($categorias as $categoria): ?>
            <option value="<?= $categoria['id_categoria'] ?>">
                <?= $categoria['nombre'] ?>
            </option>
            <?php endforeach; ?>
            </select>
        </label>
        <br><br>
        <label>
            URL de l'imatge:
            <input type="text" name="fotografia">
        </label>
        <button type="submit">
            Crear anunci
        </button>
    </form>
</body>
</html>