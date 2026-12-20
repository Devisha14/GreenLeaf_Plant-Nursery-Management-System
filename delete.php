<?php
include 'db.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = $conn->prepare("delete from plant where id=?");
    $sql->bind_param("i", $id);
    if ($sql->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting plant";
    }

} else {
    echo "Plant ID not found!";
}
?>