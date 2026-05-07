<?php include 'db.php'; ?>

<?php
$id = intval($_GET['id']);

mysqli_query($conn, "DELETE FROM images WHERE id=$id");

header("Location: index.php");
?>