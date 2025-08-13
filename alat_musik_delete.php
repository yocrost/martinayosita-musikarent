<?php
require '../session.php';
include '../Database/database.php';
$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM alat_musiks WHERE id = :id");
$stmt->execute(['id' => $id]);

header("Location: alat_musik.php");
exit;