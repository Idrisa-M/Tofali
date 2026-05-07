<?php include 'db.php'; ?>

<?php
$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT * FROM images WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Tour Details</title>
</head>
<body>

<h1><?php echo $data['title']; ?></h1>

<img src="images/<?php echo $data['image']; ?>" width="500">

<p><?php echo $data['description']; ?></p>

<a href="index.php">← Back</a>

</body>
</html>