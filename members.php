<?php include("config.php"); session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Westlife | Members</title>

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

/* ================= ANIMATIONS ================= */

@keyframes fadeIn{
    from{
        opacity:0;
    }
    to{
        opacity:1;
    }
}

@keyframes fadeUp{
    from{
        opacity:0;
        transform:translateY(50px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

@keyframes zoomIn{
    from{
        opacity:0;
        transform:scale(0.9);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

@keyframes slideDown{
    from{
        opacity:0;
        transform:translateY(-40px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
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

/* ================= HERO ================= */

.hero{
    width:100%;
    height:85vh;

    background:
    linear-gradient(rgba(0,0,0,0.45),rgba(0,0,0,0.45)),
    url('https://cdn.platinumlist.net/upload/artist/westlife_1792-orig1692862941.jpg');

    background-size:cover;
    background-position:center;
    background-attachment:fixed;

    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;

    animation:fadeIn 1.5s ease;
}

.hero-content{
    animation:fadeUp 1.3s ease;
}

.hero-content h1{
    font-size:100px;
    letter-spacing:10px;
    margin-bottom:20px;
}

.hero-content p{
    font-size:25px;
    letter-spacing:1px;
}

/* ================= MEMBERS ================= */

.members-section{
    width:85%;
    margin:100px auto;
}

.section-title{
    text-align:center;
    font-size:70px;
    letter-spacing:5px;
    margin-bottom:20px;
    color:#222;
    animation:fadeUp 1s ease;
}

.section-subtitle{
    text-align:center;
    font-size:20px;
    color:#666;
    margin-bottom:60px;
    animation:fadeUp 1.2s ease;
}

.members-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:35px;
}

/* ================= MEMBER CARD ================= */

.member-card{
    background:white;
    overflow:hidden;
    transition:0.5s;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    animation:zoomIn 1s ease;
}

.member-card:hover{
    transform:translateY(-12px);
    box-shadow:0 20px 40px rgba(0,0,0,0.15);
}

.member-card img{
    width:100%;
    height:360px;
    object-fit:cover;
    transition:0.6s;
}

.member-card:hover img{
    transform:scale(1.08);
    filter:brightness(0.9);
}

.member-info{
    padding:30px;
    text-align:center;
}

.member-info h2{
    font-size:40px;
    margin-bottom:10px;
    color:#222;
}

.role{
    color:#5d4d36;
    font-size:18px;
    margin-bottom:20px;
    letter-spacing:1px;
    font-weight:bold;
}

.member-info p{
    font-size:17px;
    line-height:1.9;
    color:#555;
    margin-bottom:25px;
}

/* ================= BUTTON ================= */

.member-info a{
    text-decoration:none;
    background:#5d4d36;
    color:white;
    padding:12px 28px;
    display:inline-block;
    transition:0.4s;
    font-size:15px;
    font-weight:bold;
}

.member-info a:hover{
    background:black;
    transform:scale(1.08);
}

/* ================= FACTS ================= */

.facts{
    margin-top:25px;
    padding-top:20px;
    border-top:1px solid #ddd;
    text-align:left;
    color:#555;
    line-height:2;
    font-size:15px;
}

/* ================= QUOTE ================= */

.quote-section{
    width:85%;
    margin:80px auto 100px;
    background:white;
    padding:70px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    animation:fadeUp 1.2s ease;
    transition:0.4s;
}

.quote-section:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(0,0,0,0.12);
}

.quote-section h2{
    font-size:50px;
    letter-spacing:3px;
    margin-bottom:25px;
}

.quote-section p{
    font-size:24px;
    line-height:2;
    color:#555;
}

/* ================= FOOTER ================= */

footer{
    background:white;
    border-top:1px solid #ddd;
    text-align:center;
    padding:35px;
    font-size:16px;
    color:#555;
    animation:fadeIn 1.5s ease;
}

/* ================= MOBILE ================= */

@media(max-width:900px){

nav{
    flex-direction:column;
    gap:20px;
}

.logo{
    font-size:35px;
}

nav ul{
    flex-wrap:wrap;
    justify-content:center;
}

.hero-content h1{
    font-size:55px;
}

.hero-content p{
    font-size:18px;
}

.section-title{
    font-size:45px;
}

.quote-section{
    padding:40px;
}

.quote-section h2{
    font-size:35px;
}

.quote-section p{
    font-size:18px;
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
<li><a href="albums.php">MUSIC</a></li>
<li><a href="members.php" class="active">MEMBERS</a></li>
<li><a href="about.php">ABOUT</a></li>
<li><a href="search.php">SEARCH</a></li>
<li><a href="admin.php">ADMIN</a></li>

<?php if(isset($_SESSION['username'])): ?>

<li><a href="logout.php">LOGOUT</a></li>

<?php else: ?>

<li><a href="login.php">LOGIN</a></li>

<?php endif; ?>

</ul>

</nav>

<!-- ================= HERO ================= -->

<div class="hero">

<div class="hero-content">

<h1>THE MEMBERS</h1>

<p>
Meet the legendary voices behind Westlife
</p>

</div>

</div>

<!-- ================= MEMBERS ================= -->

<div class="members-section">

<h1 class="section-title">WESTLIFE</h1>

<p class="section-subtitle">
The iconic members who created timeless music and unforgettable memories
</p>

<div class="members-grid">

<!-- SHANE -->

<?php
$result = mysqli_query($conn, "SELECT * FROM members ORDER BY member_id");
while ($m = mysqli_fetch_assoc($result)):
?>
<div class="member-card">

<img src="<?= htmlspecialchars($m['image']) ?>">

<div class="member-info">

<h2><?= htmlspecialchars($m['name']) ?></h2>

<div class="role">
<?= htmlspecialchars($m['role']) ?>
</div>

<p>
<?= htmlspecialchars($m['description']) ?>
</p>

</div>

</div>
<?php endwhile; ?>
</div>

</div>

</div>

</div>

</div>

<!-- ================= QUOTE ================= -->

<div class="quote-section">

<h2>WESTLIFE LEGACY</h2>

<p>
“Westlife continues to inspire generations through timeless music,
emotional performances, and unforgettable memories.”
</p>

</div>

<!-- ================= FOOTER ================= -->

<footer>

© 2026 Westlife Website

</footer>

</body>
</html>