<?php include 'db.php'; ?>

<?php
if (isset($_POST['submit'])) {

  $title = $_POST['title'];
  $desc = $_POST['description'];

  $image = $_FILES['image']['name'];
  $tmp = $_FILES['image']['tmp_name'];

  move_uploaded_file($tmp, "images/" . $image);

  mysqli_query($conn, "INSERT INTO images (image,title,description) 
  VALUES ('$image','$title','$desc')");

  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<body>

<h2>Upload Tour</h2>

<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="Title" required><br><br>
  <textarea name="description" placeholder="Description" required></textarea><br><br>
  <input type="file" name="image" required><br><br>
  <button name="submit">Upload</button>
</form>

</body>
</html>