<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:index.php");
    exit();
}
require_once('../connexion_db/conn_db.php');

$id = $_GET['id'];

$sql_supprim = "delete from document where id_document=?";
$stmt = mysqli_prepare($conn, $sql_supprim);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt) or die(mysqli_error($conn));

header("location:liste_document.php");
exit();
?>