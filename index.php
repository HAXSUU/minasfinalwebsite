<?php include("config.php"); session_start();

// Load homepage settings from DB
$hp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM homepage WHERE id=1 LIMIT 1"));
if (!$hp) {
    $hp = [
        'hero_title'   => 'WESTLIFE',
        'hero_subtitle'=> 'Timeless music and unforgettable memories',
        'hero_image'   => 'https://lh3.googleusercontent.com/GfL1-S_nOTqa6MvQQckMlBfdL3kAcrnUeJ_POXaVVjWMzAjrar3I1B-kvFDSil5tff1bbG3DCZfUXRUj=w2880-h1200-p-l90-rj',
        'btn_text'     => 'EXPLORE MUSIC',
        'btn_link'     => 'albums.php',
        'facebook'     => 'https://www.facebook.com/westlife',
        'instagram'    => 'https://www.instagram.com/westlife/',
        'twitter'      => 'https://x.com/westlifemusic',
        'youtube'      => 'https://www.youtube.com/@westlife',
        'spotify'      => 'https://open.spotify.com/artist/5Z1CCuBsyhEHngq3U5IraY',
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife Official</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>

*{ margin:0; padding:0; box-sizing:border-box; scroll-behavior:smooth; }

body{ font-family:"Times New Roman", serif; background:#f6f6f6; color:#111; overflow-x:hidden; }

@keyframes fadeUp{ from{ opacity:0; transform:translateY(60px); } to{ opacity:1; transform:translateY(0); } }
@keyframes fadeIn{ from{ opacity:0; } to{ opacity:1; } }
@keyframes zoomIn{ from{ opacity:0; transform:scale(0.8); } to{ opacity:1; transform:scale(1); } }
@keyframes float{ 0%{ transform:translateY(0px); } 50%{ transform:translateY(-10px); } 100%{ transform:translateY(0px); } }

/* NAVBAR */
nav{ width:100%; background:white; border-top:4px solid #3a3a3a; padding:20px 60px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:1000; animation:fadeIn 1s ease; }
.logo{ font-size:46px; letter-spacing:10px; color:#4a4030; font-weight:bold; animation:fadeUp 1.2s ease; }
nav ul{ list-style:none; display:flex; align-items:center; gap:28px; }
nav ul li a{ text-decoration:none; color:black; font-size:15px; font-weight:bold; padding:12px 18px; transition:0.3s; }
nav ul li a:hover{ background:#5d4d36; color:white; transform:translateY(-3px); }
.active{ background:#5d4d36; color:white !important; }

/* HERO */
.hero{ width:100%; height:90vh; background-size:cover; background-position:center; background-attachment:fixed; display:flex; justify-content:center; align-items:center; text-align:center; color:white; animation:fadeIn 2s ease; }
.hero-content{ animation:fadeUp 1.5s ease; }
.hero-content h1{ font-size:110px; letter-spacing:12px; margin-bottom:20px; animation:zoomIn 1.4s ease; }
.hero-content p{ font-size:26px; margin-bottom:35px; animation:fadeUp 2s ease; }
.hero-buttons{ display:flex; flex-direction:column; align-items:center; gap:25px; }
.main-btn{ text-decoration:none; background:white; color:black; padding:15px 40px; font-size:18px; font-weight:bold; transition:0.4s; display:inline-block; animation:fadeUp 2.2s ease; }
.main-btn:hover{ background:#5d4d36; color:white; transform:scale(1.08); }
.social-buttons{ display:flex; gap:18px; flex-wrap:wrap; justify-content:center; animation:fadeUp 2.5s ease; }
.social-btn{ width:55px; height:55px; border-radius:50%; background:white; color:black; display:flex; justify-content:center; align-items:center; text-decoration:none; font-size:22px; transition:0.4s; box-shadow:0 8px 20px rgba(0,0,0,0.3); }
.social-btn:hover{ transform:translateY(-8px) scale(1.1); color:white; }
.facebook:hover{ background:#1877f2; }
.instagram:hover{ background:#e1306c; }
.twitter:hover{ background:black; }
.youtube:hover{ background:#ff0000; }
.spotify:hover{ background:#1db954; }

/* ABOUT */
.about-section{ width:85%; margin:100px auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(350px,1fr)); gap:60px; align-items:center; }
.about-text{ animation:fadeUp 1.5s ease; }
.about-text h2{ font-size:60px; letter-spacing:3px; margin-bottom:25px; color:#222; }
.about-text p{ font-size:20px; line-height:2; color:#555; margin-bottom:20px; }
.about-image img{ width:100%; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.15); transition:0.5s; animation:zoomIn 1.5s ease; }
.about-image img:hover{ transform:scale(1.03); }

/* MEMBERS */
.members-section{ width:85%; margin:auto; padding-bottom:100px; }
.section-title{ text-align:center; font-size:70px; letter-spacing:4px; margin-bottom:60px; color:#222; animation:fadeUp 1.2s ease; }
.members-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; }
.member-card{ background:white; overflow:hidden; transition:0.5s; box-shadow:0 10px 25px rgba(0,0,0,0.08); animation:fadeUp 1.5s ease; }
.member-card:hover{ transform:translateY(-12px); }
.member-card img{ width:100%; height:330px; object-fit:cover; transition:0.6s; }
.member-card:hover img{ transform:scale(1.08); }
.member-info{ padding:25px; text-align:center; }
.member-info h3{ font-size:35px; margin-bottom:10px; }
.member-info p{ color:#666; line-height:1.8; }

/* MUSIC */
.music-section{ background:#efefef; padding:100px 0; }
.music-container{ width:85%; margin:auto; }
.album-grid{ display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:30px; }
.album-card{ position:relative; overflow:hidden; animation:zoomIn 1.5s ease; }
.album-card img{ width:100%; display:block; transition:0.6s; }
.album-card:hover img{ transform:scale(1.08); filter:brightness(0.35); }
.overlay{ position:absolute; top:0; left:0; width:100%; height:100%; display:flex; justify-content:center; align-items:center; flex-direction:column; opacity:0; transition:0.5s; color:white; }
.album-card:hover .overlay{ opacity:1; }
.overlay h2{ font-size:40px; margin-bottom:15px; animation:float 3s infinite ease-in-out; }
.overlay a{ text-decoration:none; background:white; color:black; padding:12px 30px; font-weight:bold; transition:0.4s; }
.overlay a:hover{ background:#5d4d36; color:white; transform:scale(1.08); }

/* FOOTER */
footer{ background:white; border-top:1px solid #ddd; text-align:center; padding:35px; font-size:16px; color:#555; animation:fadeIn 2s ease; }

@media(max-width:900px){
    nav{ flex-direction:column; gap:20px; }
    .logo{ font-size:35px; }
    nav ul{ flex-wrap:wrap; justify-content:center; }
    .hero-content h1{ font-size:60px; }
    .hero-content p{ font-size:20px; }
    .section-title{ font-size:45px; }
    .about-text h2{ font-size:45px; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
<div class="logo">WESTLIFE</div>
<ul>
<li><a href="index.php" class="active">HOME</a></li>
<li><a href="albums.php">MUSIC</a></li>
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

<!-- HERO -->
<?php
$hero_img = !empty($hp['hero_image']) ? $hp['hero_image'] : 'https://lh3.googleusercontent.com/GfL1-S_nOTqa6MvQQckMlBfdL3kAcrnUeJ_POXaVVjWMzAjrar3I1B-kvFDSil5tff1bbG3DCZfUXRUj=w2880-h1200-p-l90-rj';
?>
<div class="hero" style="background: linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)), url('<?= htmlspecialchars($hero_img) ?>'); background-size:cover; background-position:center; background-attachment:fixed;">
<div class="hero-content">
<h1><?= htmlspecialchars($hp['hero_title']) ?></h1>
<p><?= htmlspecialchars($hp['hero_subtitle']) ?></p>
<div class="hero-buttons">
<a href="<?= htmlspecialchars($hp['btn_link']) ?>" class="main-btn"><?= htmlspecialchars($hp['btn_text']) ?></a>
<div class="social-buttons">
<a href="<?= htmlspecialchars($hp['facebook']) ?>" target="_blank" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
<a href="<?= htmlspecialchars($hp['instagram']) ?>" target="_blank" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
<a href="<?= htmlspecialchars($hp['twitter']) ?>" target="_blank" class="social-btn twitter"><i class="fab fa-x-twitter"></i></a>
<a href="<?= htmlspecialchars($hp['youtube']) ?>" target="_blank" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
<a href="<?= htmlspecialchars($hp['spotify']) ?>" target="_blank" class="social-btn spotify"><i class="fab fa-spotify"></i></a>
</div>
</div>
</div>
</div>

<!-- ABOUT -->
<div class="about-section">
<div class="about-text">
<h2>ABOUT WESTLIFE</h2>
<p>Westlife is one of the most iconic Irish pop groups in music history. Known for emotional ballads and powerful harmonies, the group became a worldwide sensation since their debut in 1998.</p>
<p>From "Flying Without Wings" to "You Raise Me Up," their music continues to inspire millions of fans around the globe.</p>
</div>
<div class="about-image">
<img src="https://i.scdn.co/image/ab6761610000e5eb7299fecc45211132432d7d8c">
</div>
</div>

<!-- MEMBERS -->
<div class="members-section">
<h1 class="section-title">THE MEMBERS</h1>
<div class="members-grid">
<?php
$mres = mysqli_query($conn, "SELECT * FROM members ORDER BY member_id LIMIT 4");
while($m = mysqli_fetch_assoc($mres)):
?>
<div class="member-card">
<img src="<?= htmlspecialchars($m['image']) ?>" onerror="this.src='https://via.placeholder.com/330'">
<div class="member-info">
<h3><?= htmlspecialchars($m['name']) ?></h3>
<p><?= htmlspecialchars($m['description']) ?></p>
</div>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- MUSIC -->
<div class="music-section">
<div class="music-container">
<h1 class="section-title">MUSIC</h1>
<div class="album-grid">
<?php
$ares = mysqli_query($conn, "SELECT * FROM albums ORDER BY release_year DESC LIMIT 4");
while($a = mysqli_fetch_assoc($ares)):
?>
<div class="album-card">
<img src="<?= htmlspecialchars($a['cover_image']) ?>">
<div class="overlay">
<h2><?= htmlspecialchars($a['title']) ?></h2>
<?php if(!empty($a['spotify_link'])): ?>
<a href="<?= htmlspecialchars($a['spotify_link']) ?>" target="_blank">LISTEN</a>
<?php else: ?>
<a href="albums.php">VIEW</a>
<?php endif; ?>
</div>
</div>
<?php endwhile; ?>
</div>
</div>
</div>

<!-- FOOTER -->
<footer>© 2026 Westlife Website</footer>

</body>
</html>