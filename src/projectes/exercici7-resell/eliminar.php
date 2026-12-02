<?php
require_once('config.php');

try {
    $pdo = db();
} catch (PDOException $e){
    die('ERROR DE CONEXIÓN: '.$e->getMessage());
}

$id = $_POST['id'];

$sql = '
    DELETE FROM anuncios
    WHERE id_anuncio = :id_anuncio
';

$stmt = $pdo->prepare($sql);
$stmt->execute(['id_anuncio' => $id]);

header('Location: index.php');
exit;
?>