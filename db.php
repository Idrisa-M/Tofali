<?php
$conn = mysqli_connect("localhost", "root", "", "dddw");

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>