<?php
require_once('config.php');

//Obtenim la connexió de bd
try {
    $pdo = db();
} catch (PDOException $e){
    die('ERRORRR DE CONNEXIÓN!! AMB BASE DE DADES'.$e->getMessage());
}
$sql = '
    SELECT
        a.id_anuncio,
        a.titulo,
        a.descripcion,
        a.precio,
        a.fotografia,
        c.nombre AS categoria,
        u.nombre AS propietario
    FROM anuncios AS a
    JOIN categorias AS c
        ON c.id_categoria = a.id_categoria
    JOIN usuarios AS u
        ON u.id_usuario = a.id_usuario
    ORDER BY a.id_anuncio ASC
';
$stmt = $pdo->query($sql);
?>

<?php
// uso el metodo fetchAll para convertir este objeto
$anuncios = $stmt->fetchAll();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncios</title>
    <link rel= "stylesheet" href="estilos.css">
</head>
<body>
    <h1>Benvingut als millors anuncis de cara a l'hivern!</h1>
    <?php $contador = 1; ?>
  <?php foreach ($anuncios as $anunci): ?>
    <article>
        <h2><?= $contador ?></h2>
     <p>
       <?= $anunci['titulo'] ?>
     </p>
     <p>
       Descripcio:
       <?= $anunci['descripcion'] ?>
     </p>
     <p>
        Preu:
       <?= $anunci['precio'] ?> €
     </p>
     <p>
        Fotografia:
        <img src="<?= $anunci['fotografia'] ?>" alt="<?= $anunci['titulo'] ?>" width="200">
    </p>
    </article>
        <?php $contador++; ?>
    <hr>
  <?php endforeach; ?>
</body>
</html>