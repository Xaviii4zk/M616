<?php
require_once('config.php');

// Obtenim la connexió de bd
try {
    $pdo = db();
} catch (PDOException $e){
    die('ERRORRR DE CONNEXIÓN!! AMB BASE DE DADES'.$e->getMessage());
}

$id_categoria = $_GET['categoria'] ?? '';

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

$sql2 = '
    SELECT * FROM categorias;
';

$sql3 = '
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
    WHERE a.id_categoria = :id_categoria
    ORDER BY a.id_anuncio ASC
';

$stmt2 = $pdo->query($sql2);

if ($id_categoria == '') {
    $stmt = $pdo->query($sql);
    $anuncios = $stmt->fetchAll();
}
else {
    $stmt3 = $pdo->prepare($sql3);
    $stmt3->execute([
        'id_categoria' => $id_categoria
    ]);
    $anuncios = $stmt3->fetchAll();
}

$categorias = $stmt2->fetchAll();
$editar = "";
$eliminar = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anuncios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h1>Benvingut als millors anuncis de cara a l'hivern!</h1>

    <?php $contador = 1; ?>

    <form method="GET" class="filtres">
        <h3>Quina categoria vols buscar?</h3>

        <select name="categoria" onchange="this.form.submit()">
            <option value="">Todos los productos</option>

            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id_categoria'] ?>"
                    <?= $id_categoria == $categoria['id_categoria'] ? 'selected' : '' ?>>
                    <?= $categoria['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php foreach ($anuncios as $anunci): ?>

        <?php
        if (isset($_SESSION['usuari_rol']) && $_SESSION['usuari_rol'] === 'usuario') {
            $editar = "";
            $eliminar = "";
        } if (isset($_SESSION['usuari_rol']) && $_SESSION['usuari_rol'] === 'admin') {
            $editar = "<a href='fitxa.php?id=" . $anunci['id_anuncio'] . "'>Consultar anunci</a>";
            $eliminar = '<button type="submit" class="boto eliminar">Eliminar anunci</button>';
        }
        ?>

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

            <?php echo $editar ?>

            <form action="eliminar.php" method="POST" onsubmit="return confirm('Segur que vols eliminar aquest anunci?')">
                <input type="hidden" name="id" value="<?= $anunci['id_anuncio'] ?>">

                <?php echo $eliminar ?>
            </form>
        </article>

        <?php $contador++; ?>
        <hr>

    <?php endforeach; ?>

</body>
</html>