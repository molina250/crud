<?php
require 'db.php';
require 'functions.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
}
redirect("read.php");
?>