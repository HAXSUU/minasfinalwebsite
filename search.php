
<?php
include("config.php");
session_start();

$search = "";
$searched = false;
$results = [];

if(isset($_GET['search']) && trim($_GET['search']) !== '') {
    $searched = true;
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    $query = "SELECT * FROM albums WHERE title LIKE '%$search%' OR descriptions LIKE '%$search%' ORDER BY release_year DESC";
    $result = mysqli_query($conn, $query);
    while($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife | Search</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>

:root {
    --brown:   #5d4d36;
    --brown-l: #7a6248;
    --brown-d: #3a2f20;
    --cream:   #faf7f2;
    --gold:    #c9a96e;
    --border:  #e8e0d4;
    --text:    #1a1410;
    --muted:   #8a7a66;
}

* { margin:0; padding:0; box-sizing:border-box; }

html { scroll-behavior:smooth; }

body {
    font-family:'Lato', sans-serif;
    background:var(--cream);
    color:var(--text);
    min-height:100vh;
}

/* ===== NAVBAR ===== */
nav {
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
    box-shadow:0 2px 20px rgba(0,0,0,0.06);
    animation:slideDown 0.8s ease;
}

.logo {
    font-family:'Playfair Display', serif;
    font-size:42px;
    letter-spacing:10px;
    color:#4a4030;
    font-weight:900;
}

nav ul {
    list-style:none;
    display:flex;
    align-items:center;
    gap:28px;
}

nav ul li a {
    text-decoration:none;
    color:black;
    font-size:14px;
    font-weight:700;
    letter-spacing:1px;
    padding:12px 18px;
    transition:0.3s;
}

nav ul li a:hover,
nav ul li a.active {
    background:var(--brown);
    color:white;
}

/* ===== HERO SEARCH ===== */
.search-hero {
    background:
        linear-gradient(rgba(30,20,10,0.72), rgba(30,20,10,0.72)),
        url('https://lh3.googleusercontent.com/GfL1-S_nOTqa6MvQQckMlBfdL3kAcrnUeJ_POXaVVjWMzAjrar3I1B-kvFDSil5tff1bbG3DCZfUXRUj=w2880-h1200-p-l90-rj');
    background-size:cover;
    background-position:center top;
    background-attachment:fixed;
    padding:100px 20px 80px;
    text-align:center;
    animation:fadeIn 1s ease;
}

.search-hero h1 {
    font-family:'Playfair Display', serif;
    font-size:72px;
    letter-spacing:6px;
    color:white;
    margin-bottom:14px;
    animation:fadeUp 1s ease;
}

.search-hero p {
    font-size:18px;
    color:rgba(255,255,255,0.65);
    margin-bottom:50px;
    letter-spacing:1px;
    animation:fadeUp 1.2s ease;
}

/* ===== SEARCH BOX ===== */
.search-box {
    display:flex;
    justify-content:center;
    gap:0;
    max-width:600px;
    margin:0 auto;
    animation:fadeUp 1.4s ease;
    box-shadow:0 12px 40px rgba(0,0,0,0.35);
}

.search-box input {
    flex:1;
    padding:18px 24px;
    font-size:16px;
    font-family:'Lato', sans-serif;
    border:none;
    outline:none;
    background:white;
    color:var(--text);
    letter-spacing:0.5px;
}

.search-box input::placeholder {
    color:#bbb;
}

.search-box button {
    padding:18px 30px;
    background:var(--gold);
    color:var(--brown-d);
    border:none;
    cursor:pointer;
    font-size:18px;
    font-weight:700;
    transition:0.3s;
    font-family:'Lato', sans-serif;
    letter-spacing:1px;
    display:flex;
    align-items:center;
    gap:8px;
}

.search-box button:hover {
    background:#e0bc80;
}

/* ===== RESULTS AREA ===== */
.results-area {
    width:88%;
    max-width:1100px;
    margin:60px auto 100px;
}

.results-header {
    display:flex;
    align-items:baseline;
    gap:14px;
    margin-bottom:36px;
    padding-bottom:18px;
    border-bottom:2px solid var(--border);
}

.results-header h2 {
    font-family:'Playfair Display', serif;
    font-size:28px;
    color:var(--brown-d);
}

.result-count {
    font-size:14px;
    color:var(--muted);
    background:var(--border);
    padding:4px 12px;
    border-radius:20px;
    font-weight:700;
}

/* ===== RESULT CARDS ===== */
.results-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(300px, 1fr));
    gap:28px;
}

.result-card {
    background:white;
    border-radius:4px;
    overflow:hidden;
    box-shadow:0 4px 20px rgba(0,0,0,0.07);
    border:1px solid var(--border);
    transition:0.4s;
    animation:fadeUp 0.6s ease both;
    display:flex;
    flex-direction:column;
}

.result-card:hover {
    transform:translateY(-8px);
    box-shadow:0 16px 40px rgba(0,0,0,0.14);
}

.result-card-img {
    position:relative;
    overflow:hidden;
    height:220px;
    background:#ddd;
    flex-shrink:0;
}

.result-card-img img {
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.5s;
}

.result-card:hover .result-card-img img {
    transform:scale(1.06);
}

.year-badge {
    position:absolute;
    top:14px;
    right:14px;
    background:var(--gold);
    color:var(--brown-d);
    font-size:12px;
    font-weight:700;
    padding:5px 12px;
    letter-spacing:1px;
}

.result-card-body {
    padding:24px 26px;
    flex:1;
    display:flex;
    flex-direction:column;
}

.result-card-body h2 {
    font-family:'Playfair Display', serif;
    font-size:22px;
    color:var(--brown-d);
    margin-bottom:10px;
    line-height:1.3;
}

.result-card-body p {
    font-size:14px;
    color:var(--muted);
    line-height:1.75;
    flex:1;
}

.result-card-footer {
    padding:16px 26px 22px;
    display:flex;
    gap:10px;
}

.btn-listen {
    display:inline-flex;
    align-items:center;
    gap:7px;
    text-decoration:none;
    background:var(--brown);
    color:white;
    padding:10px 20px;
    font-size:13px;
    font-weight:700;
    letter-spacing:0.5px;
    transition:0.3s;
    border:none;
    cursor:pointer;
    font-family:'Lato', sans-serif;
    border-radius:2px;
}

.btn-listen:hover {
    background:var(--brown-l);
    transform:translateY(-2px);
}

.btn-listen.outline {
    background:transparent;
    border:2px solid var(--border);
    color:var(--muted);
}

.btn-listen.outline:hover {
    border-color:var(--brown);
    color:var(--brown);
    background:transparent;
}

/* ===== EMPTY / INITIAL STATES ===== */
.state-box {
    text-align:center;
    padding:80px 20px;
}

.state-box .state-icon {
    font-size:64px;
    margin-bottom:24px;
    display:block;
    opacity:0.25;
}

.state-box h3 {
    font-family:'Playfair Display', serif;
    font-size:28px;
    color:var(--brown-d);
    margin-bottom:12px;
}

.state-box p {
    font-size:16px;
    color:var(--muted);
    line-height:1.7;
}

/* ===== FOOTER ===== */
footer {
    background:white;
    border-top:1px solid var(--border);
    text-align:center;
    padding:32px;
    font-size:15px;
    color:var(--muted);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeIn { from{opacity:0} to{opacity:1} }
@keyframes fadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
@keyframes slideDown { from{opacity:0;transform:translateY(-30px)} to{opacity:1;transform:translateY(0)} }

.result-card:nth-child(1){animation-delay:0.05s}
.result-card:nth-child(2){animation-delay:0.10s}
.result-card:nth-child(3){animation-delay:0.15s}
.result-card:nth-child(4){animation-delay:0.20s}
.result-card:nth-child(5){animation-delay:0.25s}
.result-card:nth-child(6){animation-delay:0.30s}

/* ===== MOBILE ===== */
@media(max-width:768px){
    nav { flex-direction:column; gap:16px; padding:16px 20px; }
    .logo { font-size:32px; }
    nav ul { flex-wrap:wrap; justify-content:center; gap:8px; }
    .search-hero h1 { font-size:44px; }
    .search-box { flex-direction:column; }
    .search-box input, .search-box button { width:100%; }
    .results-grid { grid-template-columns:1fr; }
}

</style>
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav>
    <div class="logo">WESTLIFE</div>
    <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="albums.php">MUSIC</a></li>
        <li><a href="members.php">MEMBERS</a></li>
        <li><a href="about.php">ABOUT</a></li>
        <li><a href="search.php" class="active">SEARCH</a></li>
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

<!-- ===== HERO SEARCH ===== -->
<div class="search-hero">
    <h1>SEARCH</h1>
    <p>Find albums and music from Westlife's legendary discography</p>
    <div class="search-box">
        <form method="GET" style="display:contents">
            <input
                type="text"
                name="search"
                placeholder="Search album title or description…"
                value="<?= htmlspecialchars($search) ?>"
                autocomplete="off">
            <button type="submit">
                <i class="fas fa-search"></i> SEARCH
            </button>
        </form>
    </div>
</div>

<!-- ===== RESULTS ===== -->
<div class="results-area">

<?php if($searched): ?>

    <div class="results-header">
        <h2>
            Results for &ldquo;<?= htmlspecialchars($search) ?>&rdquo;
        </h2>
        <span class="result-count"><?= count($results) ?> found</span>
    </div>

    <?php if(count($results) > 0): ?>

    <div class="results-grid">
    <?php foreach($results as $row): ?>

        <div class="result-card">
            <div class="result-card-img">
                <?php if(!empty($row['cover_image'])): ?>
                <img src="<?= htmlspecialchars($row['cover_image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
                <?php else: ?>
                <div style="width:100%;height:100%;background:#e8e0d4;display:flex;align-items:center;justify-content:center;font-size:48px;color:#c9a96e;">
                    <i class="fas fa-compact-disc"></i>
                </div>
                <?php endif; ?>
                <span class="year-badge"><?= htmlspecialchars($row['release_year']) ?></span>
            </div>
            <div class="result-card-body">
                <h2><?= htmlspecialchars($row['title']) ?></h2>
                <p><?= htmlspecialchars($row['descriptions']) ?></p>
            </div>
            <div class="result-card-footer">
                <?php if(!empty($row['spotify_link'])): ?>
                <a class="btn-listen" href="<?= htmlspecialchars($row['spotify_link']) ?>" target="_blank">
                    <i class="fas fa-play"></i> LISTEN
                </a>
                <?php endif; ?>
                <a class="btn-listen outline" href="albums.php">
                    <i class="fas fa-music"></i> ALL ALBUMS
                </a>
            </div>
        </div>

    <?php endforeach; ?>
    </div>

    <?php else: ?>

    <div class="state-box">
        <span class="state-icon"><i class="fas fa-compact-disc"></i></span>
        <h3>No albums found</h3>
        <p>No results matched &ldquo;<?= htmlspecialchars($search) ?>&rdquo;.<br>Try a different keyword like "Wild Dreams" or "Spectrum".</p>
    </div>

    <?php endif; ?>

<?php else: ?>

    <div class="state-box">
        <span class="state-icon"><i class="fas fa-search"></i></span>
        <h3>Start searching</h3>
        <p>Type an album name or keyword above<br>to search through Westlife's discography.</p>
    </div>

<?php endif; ?>

</div>

<!-- ===== FOOTER ===== -->
<footer>
    © 2026 Westlife Website
</footer>

</body>
</html>
