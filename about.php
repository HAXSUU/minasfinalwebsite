<?php include("config.php"); session_start();

$ab = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM about WHERE id=1 LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife | About</title>
<style>
*{ margin:0; padding:0; box-sizing:border-box; }
html{ scroll-behavior:smooth; }
body{ font-family:"Times New Roman", serif; background:#f5f5f5; color:#111; overflow-x:hidden; }

@keyframes fadeUp{ from{ opacity:0; transform:translateY(60px); } to{ opacity:1; transform:translateY(0); } }
@keyframes fadeLeft{ from{ opacity:0; transform:translateX(-60px); } to{ opacity:1; transform:translateX(0); } }
@keyframes fadeRight{ from{ opacity:0; transform:translateX(60px); } to{ opacity:1; transform:translateX(0); } }
@keyframes zoomIn{ from{ opacity:0; transform:scale(0.8); } to{ opacity:1; transform:scale(1); } }
@keyframes float{ 0%{ transform:translateY(0px); } 50%{ transform:translateY(-10px); } 100%{ transform:translateY(0px); } }

nav{ width:100%; background:white; border-bottom:1px solid #ddd; padding:22px 70px; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:1000; animation:fadeUp 1s ease; }
.logo{ font-size:42px; letter-spacing:10px; color:#4b3f2f; font-weight:bold; }
nav ul{ display:flex; list-style:none; gap:30px; align-items:center; }
nav ul li a{ text-decoration:none; color:black; font-size:15px; font-weight:bold; transition:0.3s; display:inline-block; padding:14px 22px; }
nav ul li a:hover{ color:#7a6248; }
.active{ background:#7b6a4d; color:white !important; border-radius:2px; }

.hero{ height:900px; background-size:cover; background-position:center; display:flex; justify-content:center; align-items:center; text-align:center; color:white; }
.hero-content{ animation:zoomIn 1.5s ease; }
.hero-content h1{ font-size:90px; letter-spacing:5px; margin-bottom:20px; animation:fadeUp 1.5s ease; }
.hero-content p{ font-size:26px; animation:fadeUp 2s ease; }

.about-section{ width:85%; margin:auto; padding:100px 0; }
.about-grid{ display:grid; grid-template-columns:1fr 1fr; gap:70px; align-items:center; }
.about-text{ animation:fadeLeft 1.5s ease; }
.about-text h2{ font-size:55px; margin-bottom:30px; color:#4b3f2f; }
.about-text p{ font-size:20px; line-height:2; margin-bottom:25px; color:#333; }
.about-image{ animation:fadeRight 1.5s ease; }
.about-image img{ width:100%; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,0.15); transition:0.5s; animation:float 5s infinite ease-in-out; }
.about-image img:hover{ transform:scale(1.03); }

.quote-section{ width:85%; margin:0 auto 100px; background:white; padding:70px; text-align:center; border:1px solid #ddd; animation:fadeUp 1.5s ease; transition:0.4s; }
.quote-section:hover{ transform:translateY(-10px); box-shadow:0 15px 40px rgba(0,0,0,0.15); }
.quote-section h2{ font-size:50px; margin-bottom:25px; color:#4b3f2f; }
.quote-section p{ font-size:28px; line-height:1.8; color:#444; font-style:italic; }

.achievement-title{ text-align:center; font-size:60px; margin-bottom:70px; color:#4b3f2f; animation:fadeUp 1.5s ease; }
.achievement-grid{ width:85%; margin:auto; display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:35px; padding-bottom:100px; }
.achievement-card{ background:white; padding:50px 30px; text-align:center; border:1px solid #ddd; transition:0.4s; animation:fadeUp 1.5s ease; }
.achievement-card:hover{ transform:translateY(-15px) scale(1.03); box-shadow:0 15px 40px rgba(0,0,0,0.15); }
.achievement-card h2{ font-size:50px; color:#6d5a42; margin-bottom:20px; }
.achievement-card p{ font-size:18px; line-height:1.8; color:#444; }

footer{ background:white; border-top:1px solid #ddd; text-align:center; padding:40px; font-size:18px; color:#555; }

@media(max-width:900px){
    .about-grid{ grid-template-columns:1fr; }
    .hero-content h1{ font-size:55px; }
    .hero-content p{ font-size:20px; }
    nav{ padding:20px; flex-direction:column; gap:20px; }
    nav ul{ gap:10px; flex-wrap:wrap; justify-content:center; }
    .logo{ font-size:32px; }
}
</style>
</head>
<body>

<nav>
<div class="logo">WESTLIFE</div>
<ul>
<li><a href="index.php">HOME</a></li>
<li><a href="albums.php">MUSIC</a></li>
<li><a href="members.php">MEMBERS</a></li>
<li><a href="about.php" class="active">ABOUT</a></li>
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
<?php $hero_img = !empty($ab['hero_image']) ? $ab['hero_image'] : 'https://1cms-img.imgix.net/Westlife.jpg?auto=compress'; ?>
<div class="hero" style="background: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)), url('<?= htmlspecialchars($hero_img) ?>'); background-size:cover; background-position:center;">
<div class="hero-content">
<h1><?= htmlspecialchars($ab['hero_title']) ?></h1>
<p><?= htmlspecialchars($ab['hero_subtitle']) ?></p>
</div>
</div>

<!-- STORY -->
<div class="about-section">
<div class="about-grid">
<div class="about-text">
<h2><?= htmlspecialchars($ab['story_title']) ?></h2>
<?php foreach(explode("\n", $ab['story_text']) as $para): $para = trim($para); if($para): ?>
<p><?= htmlspecialchars($para) ?></p>
<?php endif; endforeach; ?>
</div>
<div class="about-image">
<img src="<?= htmlspecialchars($ab['story_image']) ?>" onerror="this.style.display='none'">
</div>
</div>
</div>

<!-- QUOTE -->
<div class="quote-section">
<h2><?= htmlspecialchars($ab['quote_title']) ?></h2>
<p>"<?= htmlspecialchars($ab['quote_text']) ?>"</p>
</div>

<!-- ACHIEVEMENTS -->
<h1 class="achievement-title">Achievements</h1>
<div class="achievement-grid">
<div class="achievement-card"><h2><?= htmlspecialchars($ab['stat1_number']) ?></h2><p><?= htmlspecialchars($ab['stat1_label']) ?></p></div>
<div class="achievement-card"><h2><?= htmlspecialchars($ab['stat2_number']) ?></h2><p><?= htmlspecialchars($ab['stat2_label']) ?></p></div>
<div class="achievement-card"><h2><?= htmlspecialchars($ab['stat3_number']) ?></h2><p><?= htmlspecialchars($ab['stat3_label']) ?></p></div>
<div class="achievement-card"><h2><?= htmlspecialchars($ab['stat4_number']) ?></h2><p><?= htmlspecialchars($ab['stat4_label']) ?></p></div>
</div>

<footer>© 2026 Westlife Website</footer>

</body>
</html>