<?php include 'db.php'; ?>

<?php
$result = mysqli_query($conn, "SELECT * FROM images ORDER BY id DESC");

if (!$result) {
  die("Query Error: " . mysqli_error($conn));
}

$images = [];

while ($row = mysqli_fetch_assoc($result)) {
  if (!empty($row['image'])) {
    $images[] = [
      "src" => "images/" . $row['image'],
      "title" => !empty($row['title']) ? $row['title'] : "Zanzibar Tour",
      "desc" => !empty($row['description']) ? $row['description'] : "Explore Zanzibar beauty"
    ];
  }
}

if (count($images) == 0) {
  $images = [
    [
      "src"=>"https://picsum.photos/id/1015/600/400",
      "title"=>"Prison Island + Nakupenda",
      "desc"=>"Combine history, nature, and relaxation in one unforgettable adventure."
    ],
    [
      "src"=>"https://picsum.photos/id/1016/600/400",
      "title"=>"Mnemba Island Snorkeling",
      "desc"=>"Explore marine life and swim with dolphins in crystal waters."
    ],
    [
      "src"=>"https://picsum.photos/id/1018/600/400",
      "title"=>"Safari Blue Tour",
      "desc"=>"Enjoy a full-day tour with snorkeling and fresh seafood."
    ]
  ];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Kendwa Beach</title>

<style>
body {
  margin:0;
  font-family:Segoe UI;
  background:#f1f5f9;
}

/* NAVBAR */
.navbar {
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:15px 40px;
  background:linear-gradient(to right,#9ae6b4,#d6bcfa);
}

.logo {
  display:flex;
  align-items:center;
  gap:10px;
  font-weight:bold;
}

.logo img {
  width:50px;
  border-radius:50%;
}

.nav-links a {
  margin:0 15px;
  text-decoration:none;
  color:#000;
  font-weight:500;
}

.nav-links a:hover {
  color:green;
}

/* HEADER */
.header {
  text-align:center;
  padding:40px 20px;
}

.header h1 {
  margin:0;
}

/* TOURS GRID */
.tours {
  display:grid;
  grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
  gap:25px;
  padding:40px;
}

/* CARD */
.tour-card {
  background:#fff;
  border-radius:10px;
  overflow:hidden;
  box-shadow:0 5px 15px rgba(0,0,0,0.15);
  transition:0.3s;
}

.tour-card:hover {
  transform:translateY(-5px);
}

/* IMAGE */
.tour-img {
  width:100%;
  height:220px;
  object-fit:cover;
}

/* CONTENT */
.tour-content {
  padding:15px;
}

.tour-content h3 {
  margin:10px 0;
}

.tour-content p {
  color:#555;
}

/* BUTTON */
.btn {
  display:inline-block;
  margin-top:10px;
  padding:10px 15px;
  background:#c47a00;
  color:#fff;
  text-decoration:none;
  border-radius:5px;
}

.btn:hover {
  background:#a86400;
}

/* FOOTER */
.footer {
  text-align:center;
  padding:20px;
  background:#020617;
  color:white;
}
</style>

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
  <div class="logo">
    <img src="images/logo.png">
    Kendwa Beach
  </div>

  <div class="nav-links">
    <a href="#">HOME</a>
    <a href="#">ABOUT</a>
    <a href="#">TOURS</a>
    <a href="#">CONTACT</a>
    <a href="upload.php">UPLOAD</a>
  </div>
</div>

<!-- HEADER -->
<div class="header">
  <h1>Explore Zanzibar Tours</h1>
  <p>Best tours and experiences in Zanzibar</p>
</div>

<!-- TOURS -->
<div class="tours">
  <?php foreach($images as $img): ?>
    <div class="tour-card">

      <img src="<?php echo $img['src']; ?>" class="tour-img">

      <div class="tour-content">
        <h3><?php echo $img['title']; ?></h3>

        <p><?php echo $img['desc']; ?></p>

        <a href="#" class="btn">SEE DETAILS</a>
      </div>

    </div>
  <?php endforeach; ?>
</div>

<!-- FOOTER -->
<div class="footer">
  <p>© <?php echo date("Y"); ?> Kendwa Beach</p>
</div>

</body>
</html>