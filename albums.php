<?php include("config.php"); session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Westlife | Albums</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:"Times New Roman", serif;
    background:#f6f6f6;
    color:#111;
    overflow-x:hidden;
}

/* ================= NAVBAR ================= */

nav{
    width:100%;
    background:white;
    border-top:4px solid #3a3a3a;
    padding:20px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:sticky;
    top:0;
    z-index:1000;
    animation:slideDown 1s ease;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.logo{
    font-size:46px;
    letter-spacing:10px;
    color:#4a4030;
    font-weight:bold;
    animation:fadeIn 1.2s ease;
}

nav ul{
    list-style:none;
    display:flex;
    align-items:center;
    gap:28px;
}

nav ul li a{
    text-decoration:none;
    color:black;
    font-size:15px;
    font-weight:bold;
    padding:12px 18px;
    transition:0.3s;
    position:relative;
}

nav ul li a::after{
    content:'';
    position:absolute;
    left:0;
    bottom:0;
    width:0;
    height:2px;
    background:#5d4d36;
    transition:0.4s;
}

nav ul li a:hover::after{
    width:100%;
}

nav ul li a:hover{
    background:#5d4d36;
    color:white;
}

.active{
    background:#5d4d36;
    color:white !important;
}

/* ================= TITLE ================= */

.title-section{
    text-align:center;
    padding:90px 20px 50px;
    animation:fadeUp 1.2s ease;
}

.title-section h1{
    font-size:70px;
    letter-spacing:5px;
    margin-bottom:20px;
    color:#222;
}

.title-section p{
    font-size:20px;
    color:#666;
}

/* ================= ALBUM GRID ================= */

.album-container{
    width:85%;
    margin:auto;
    padding-bottom:100px;
}

.album-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

/* ================= CARD ================= */

.album-card{
    position:relative;
    overflow:hidden;
    background:white;
    transition:0.5s;
    animation:fadeZoom 1s ease;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.album-card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 40px rgba(0,0,0,0.18);
}

.album-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:0.6s;
}

.album-card:hover img{
    transform:scale(1.08);
    filter:brightness(0.35);
}

/* ================= OVERLAY ================= */

.overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    opacity:0;
    transition:0.5s;
    color:white;
    text-align:center;
    padding:20px;
    background:rgba(0,0,0,0.2);
}

.album-card:hover .overlay{
    opacity:1;
}

.overlay h2{
    font-size:38px;
    margin-bottom:10px;
    letter-spacing:2px;
    transform:translateY(20px);
    transition:0.5s;
}

.overlay p{
    margin-bottom:20px;
    font-size:16px;
    color:#ddd;
    transform:translateY(20px);
    transition:0.7s;
    line-height:1.5;
}

.album-card:hover .overlay h2,
.album-card:hover .overlay p{
    transform:translateY(0);
}

.overlay a{
    text-decoration:none;
    background:white;
    color:black;
    padding:12px 30px;
    font-size:15px;
    font-weight:bold;
    transition:0.4s;
}

.overlay a:hover{
    background:#5d4d36;
    color:white;
    transform:scale(1.08);
}

/* ================= FOOTER ================= */

footer{
    background:white;
    text-align:center;
    padding:30px;
    border-top:1px solid #ddd;
    font-size:16px;
    color:#555;
    animation:fadeIn 1.5s ease;
}

/* ================= ANIMATIONS ================= */

@keyframes fadeIn{
    from{ opacity:0; }
    to{ opacity:1; }
}

@keyframes fadeUp{
    from{ opacity:0; transform:translateY(40px); }
    to{ opacity:1; transform:translateY(0); }
}

@keyframes fadeZoom{
    from{ opacity:0; transform:scale(0.9); }
    to{ opacity:1; transform:scale(1); }
}

@keyframes slideDown{
    from{ opacity:0; transform:translateY(-40px); }
    to{ opacity:1; transform:translateY(0); }
}

/* ================= MOBILE ================= */

@media(max-width:900px){

nav{
    flex-direction:column;
    gap:20px;
}

.logo{
    font-size:36px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
}

.title-section h1{
    font-size:50px;
}

}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav>

<div class="logo">WESTLIFE</div>

<ul>
<li><a href="index.php">HOME</a></li>
<li><a href="albums.php" class="active">MUSIC</a></li>
<li><a href="members.php">MEMBERS</a></li>
<li><a href="about.php">ABOUT</a></li>
<li><a href="search.php">SEARCH</a></li>
<?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
<li><a href="admin.php">ADMIN</a></li>
<?php endif; ?>
<?php if(isset($_SESSION['username'])): ?>
<li><a href="logout.php">LOGOUT</a></li>
<?php else: ?>
<li><a href="login.php">LOGIN</a></li>
<?php endif; ?>
</ul>

</nav>

<!-- ================= TITLE ================= -->

<div class="title-section">
<h1>MUSIC</h1>
<p>Legendary albums and timeless songs from Westlife</p>
</div>

<!-- ================= ALBUMS ================= -->

<div class="album-container">
<div class="album-grid">

<?php
$result = mysqli_query($conn, "SELECT * FROM albums ORDER BY release_year DESC");
while ($a = mysqli_fetch_assoc($result)):
?>
<div class="album-card">
    <img src="<?= htmlspecialchars($a['cover_image']) ?>" alt="<?= htmlspecialchars($a['title']) ?>">
    <div class="overlay">
        <h2><?= htmlspecialchars($a['title']) ?></h2>
        <p><?= htmlspecialchars($a['descriptions']) ?></p>
        <?php if(!empty($a['spotify_link'])): ?>
        <a href="<?= htmlspecialchars($a['spotify_link']) ?>" target="_blank">LISTEN</a>
        <?php else: ?>
        <a href="#">VIEW</a>
        <?php endif; ?>
    </div>
</div>
<?php endwhile; ?>

</div>
</div>

<!-- ================= FOOTER ================= -->

<footer>
© 2026 Westlife Website
</footer>

</body>
</html>
