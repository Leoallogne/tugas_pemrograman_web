<?php
include_once "includes/db_connect.php";

if (isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  $conn->query("DELETE FROM nilai_mahasiswa WHERE id=$id");
}

header("Location: lihat.php?delete=success");
exit;
?>
