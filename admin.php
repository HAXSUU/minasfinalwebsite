<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$_SESSION['username'] = 'admin';
$_SESSION['role']     = 'admin';

include("config.php");

// Add spotify_link column if it doesn't exist yet
mysqli_query($conn, "ALTER TABLE albums ADD COLUMN IF NOT EXISTS spotify_link VARCHAR(500) DEFAULT ''");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    $action = $_POST['action'];

    if ($action === 'get_albums') {
        $r = mysqli_query($conn, "SELECT * FROM albums ORDER BY release_year DESC");
        $data = [];
        while ($row = mysqli_fetch_assoc($r)) $data[] = $row;
        echo json_encode(['ok' => true, 'data' => $data]);
        exit;
    }
    if ($action === 'save_album') {
        $id    = intval($_POST['album_id'] ?? 0);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $year  = intval($_POST['release_year']);
        $desc  = mysqli_real_escape_string($conn, $_POST['descriptions']);
        $img   = mysqli_real_escape_string($conn, $_POST['cover_image']);
        $link  = mysqli_real_escape_string($conn, $_POST['spotify_link'] ?? '');
        if ($id > 0) {
            mysqli_query($conn, "UPDATE albums SET title='$title', release_year=$year, descriptions='$desc', cover_image='$img', spotify_link='$link' WHERE album_id=$id");
        } else {
            mysqli_query($conn, "INSERT INTO albums (title, release_year, descriptions, cover_image, spotify_link) VALUES ('$title', $year, '$desc', '$img', '$link')");
        }
        echo json_encode(['ok' => true]);
        exit;
    }
    if ($action === 'delete_album') {
        $id = intval($_POST['album_id']);
        mysqli_query($conn, "DELETE FROM albums WHERE album_id=$id");
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'get_members') {
        $r = mysqli_query($conn, "SELECT * FROM members ORDER BY member_id");
        $data = [];
        while ($row = mysqli_fetch_assoc($r)) $data[] = $row;
        echo json_encode(['ok' => true, 'data' => $data]);
        exit;
    }
    if ($action === 'save_member') {
        $id   = intval($_POST['member_id'] ?? 0);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        $desc = mysqli_real_escape_string($conn, $_POST['description']);
        $img  = mysqli_real_escape_string($conn, $_POST['image']);
        if ($id > 0) {
            mysqli_query($conn, "UPDATE members SET name='$name', role='$role', description='$desc', image='$img' WHERE member_id=$id");
        } else {
            mysqli_query($conn, "INSERT INTO members (name, role, description, image) VALUES ('$name', '$role', '$desc', '$img')");
        }
        echo json_encode(['ok' => true]);
        exit;
    }
    if ($action === 'delete_member') {
        $id = intval($_POST['member_id']);
        mysqli_query($conn, "DELETE FROM members WHERE member_id=$id");
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'get_about') {
        $r = mysqli_query($conn, "SELECT * FROM about WHERE id=1 LIMIT 1");
        $row = mysqli_fetch_assoc($r);
        echo json_encode(['ok' => true, 'data' => $row]);
        exit;
    }
    if ($action === 'save_about') {
        $hero_title    = mysqli_real_escape_string($conn, $_POST['hero_title']);
        $hero_subtitle = mysqli_real_escape_string($conn, $_POST['hero_subtitle']);
        $hero_image    = mysqli_real_escape_string($conn, $_POST['hero_image']);
        $story_title   = mysqli_real_escape_string($conn, $_POST['story_title']);
        $story_text    = mysqli_real_escape_string($conn, $_POST['story_text']);
        $story_image   = mysqli_real_escape_string($conn, $_POST['story_image']);
        $quote_title   = mysqli_real_escape_string($conn, $_POST['quote_title']);
        $quote_text    = mysqli_real_escape_string($conn, $_POST['quote_text']);
        $stat1_number  = mysqli_real_escape_string($conn, $_POST['stat1_number']);
        $stat1_label   = mysqli_real_escape_string($conn, $_POST['stat1_label']);
        $stat2_number  = mysqli_real_escape_string($conn, $_POST['stat2_number']);
        $stat2_label   = mysqli_real_escape_string($conn, $_POST['stat2_label']);
        $stat3_number  = mysqli_real_escape_string($conn, $_POST['stat3_number']);
        $stat3_label   = mysqli_real_escape_string($conn, $_POST['stat3_label']);
        $stat4_number  = mysqli_real_escape_string($conn, $_POST['stat4_number']);
        $stat4_label   = mysqli_real_escape_string($conn, $_POST['stat4_label']);
        mysqli_query($conn, "UPDATE about SET
            hero_title='$hero_title', hero_subtitle='$hero_subtitle', hero_image='$hero_image',
            story_title='$story_title', story_text='$story_text', story_image='$story_image',
            quote_title='$quote_title', quote_text='$quote_text',
            stat1_number='$stat1_number', stat1_label='$stat1_label',
            stat2_number='$stat2_number', stat2_label='$stat2_label',
            stat3_number='$stat3_number', stat3_label='$stat3_label',
            stat4_number='$stat4_number', stat4_label='$stat4_label'
            WHERE id=1");
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'get_homepage') {
        $r = mysqli_query($conn, "SELECT * FROM homepage WHERE id=1 LIMIT 1");
        $row = mysqli_fetch_assoc($r);
        echo json_encode(['ok' => true, 'data' => $row]);
        exit;
    }
    if ($action === 'save_homepage') {
        $hero_title    = mysqli_real_escape_string($conn, $_POST['hero_title']);
        $hero_subtitle = mysqli_real_escape_string($conn, $_POST['hero_subtitle']);
        $hero_image    = mysqli_real_escape_string($conn, $_POST['hero_image']);
        $btn_text      = mysqli_real_escape_string($conn, $_POST['btn_text']);
        $btn_link      = mysqli_real_escape_string($conn, $_POST['btn_link']);
        $facebook      = mysqli_real_escape_string($conn, $_POST['facebook']);
        $instagram     = mysqli_real_escape_string($conn, $_POST['instagram']);
        $twitter       = mysqli_real_escape_string($conn, $_POST['twitter']);
        $youtube       = mysqli_real_escape_string($conn, $_POST['youtube']);
        $spotify       = mysqli_real_escape_string($conn, $_POST['spotify']);
        mysqli_query($conn, "UPDATE homepage SET hero_title='$hero_title', hero_subtitle='$hero_subtitle', hero_image='$hero_image', btn_text='$btn_text', btn_link='$btn_link', facebook='$facebook', instagram='$instagram', twitter='$twitter', youtube='$youtube', spotify='$spotify' WHERE id=1");
        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'get_users') {
        $r = mysqli_query($conn, "SELECT user_id, username, role FROM users ORDER BY user_id");
        $data = [];
        while ($row = mysqli_fetch_assoc($r)) $data[] = $row;
        echo json_encode(['ok' => true, 'data' => $data]);
        exit;
    }
    if ($action === 'delete_user') {
        $id = intval($_POST['user_id']);
        $r = mysqli_query($conn, "SELECT role FROM users WHERE user_id=$id");
        $u = mysqli_fetch_assoc($r);
        if ($u && $u['role'] !== 'admin') {
            mysqli_query($conn, "DELETE FROM users WHERE user_id=$id");
        }
        echo json_encode(['ok' => true]);
        exit;
    }

    echo json_encode(['ok' => false, 'msg' => 'Unknown action']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife — Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root {
    --navy:    #0f1c2e;
    --navy-l:  #1a2f4a;
    --navy-m:  #243c5a;
    --gold:    #e8b84b;
    --gold-l:  #f5d07a;
    --gold-d:  #c49a2e;
    --cream:   #f4f7fb;
    --white:   #ffffff;
    --red:     #e05252;
    --border:  #dce4ef;
    --text:    #0d1b2e;
    --muted:   #6b7f99;
    --sidebar: 265px;
    --radius:  10px;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--cream);color:var(--text);display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{width:var(--sidebar);min-width:var(--sidebar);background:var(--navy);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;overflow-y:auto;box-shadow:4px 0 24px rgba(0,0,0,0.18);}
.sidebar-logo{padding:32px 24px 20px;border-bottom:1px solid rgba(255,255,255,0.07);}
.sidebar-logo h1{font-family:'DM Serif Display',serif;font-size:26px;color:var(--gold);letter-spacing:4px;}
.sidebar-logo p{font-size:10px;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:2.5px;margin-top:5px;}
.sidebar-badge{margin:14px 20px;background:rgba(232,184,75,0.12);border:1px solid rgba(232,184,75,0.25);border-radius:8px;padding:10px 14px;display:flex;align-items:center;gap:10px;}
.sidebar-badge i{color:var(--gold);font-size:13px;}
.sidebar-badge span{font-size:12px;color:rgba(255,255,255,0.65);}
nav.sidebar-nav{flex:1;padding:10px 0;}
.nav-section{padding:18px 24px 6px;font-size:9px;text-transform:uppercase;letter-spacing:2.5px;color:rgba(255,255,255,0.25);}
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 24px;color:rgba(255,255,255,0.5);cursor:pointer;transition:0.2s;font-size:13.5px;font-weight:500;border-left:3px solid transparent;margin:1px 0;}
.nav-item:hover{color:rgba(255,255,255,0.9);background:rgba(255,255,255,0.05);}
.nav-item.active{color:var(--gold);background:rgba(232,184,75,0.1);border-left-color:var(--gold);}
.nav-item i{width:18px;text-align:center;font-size:14px;}
.sidebar-footer{padding:18px 20px;border-top:1px solid rgba(255,255,255,0.07);}
.view-site-btn{display:flex;align-items:center;justify-content:center;gap:10px;background:linear-gradient(135deg,var(--gold),var(--gold-d));color:var(--navy);font-weight:700;font-size:13.5px;padding:13px 20px;border-radius:var(--radius);text-decoration:none;transition:0.2s;letter-spacing:0.5px;box-shadow:0 4px 14px rgba(232,184,75,0.3);}
.view-site-btn:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(232,184,75,0.4);}

/* MAIN */
.main{margin-left:var(--sidebar);flex:1;padding:36px 40px;min-height:100vh;}
.page-header{margin-bottom:32px;}
.page-header h2{font-family:'DM Serif Display',serif;font-size:34px;color:var(--navy);}
.page-header p{color:var(--muted);margin-top:4px;font-size:15px;}

/* STAT CARDS */
.stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:36px;}
.stat-card{background:white;border-radius:var(--radius);padding:22px 24px;border:1px solid var(--border);display:flex;align-items:center;gap:18px;box-shadow:0 2px 10px rgba(15,28,46,0.06);transition:0.2s;}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(15,28,46,0.1);}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.stat-icon.albums{background:rgba(232,184,75,0.12);color:var(--gold-d);}
.stat-icon.members{background:rgba(41,128,185,0.1);color:#2980b9;}
.stat-icon.users{background:rgba(39,174,96,0.1);color:#27ae60;}
.stat-icon.pages{background:rgba(231,76,60,0.1);color:#e74c3c;}
.stat-info strong{display:block;font-size:28px;font-weight:700;color:var(--navy);}
.stat-info span{font-size:13px;color:var(--muted);}

.section{display:none;}
.section.active{display:block;}

/* TOOLBAR */
.toolbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:12px;}
.toolbar h3{font-family:'DM Serif Display',serif;font-size:22px;color:var(--navy);}
.add-btn{display:flex;align-items:center;gap:8px;background:var(--navy);color:white;border:none;padding:10px 18px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;font-family:'DM Sans',sans-serif;text-decoration:none;}
.add-btn:hover{background:var(--navy-l);}

/* TABLE */
.table-wrap{background:white;border-radius:var(--radius);border:1px solid var(--border);overflow:hidden;box-shadow:0 2px 10px rgba(15,28,46,0.06);}
table{width:100%;border-collapse:collapse;}
thead th{background:var(--cream);padding:14px 18px;text-align:left;font-size:11.5px;text-transform:uppercase;letter-spacing:1.2px;color:var(--muted);font-weight:700;border-bottom:1px solid var(--border);}
tbody td{padding:14px 18px;font-size:14px;border-bottom:1px solid var(--border);vertical-align:middle;}
tbody tr:last-child td{border-bottom:none;}
tbody tr:hover td{background:#f8fafd;}
.thumb{width:52px;height:52px;object-fit:cover;border-radius:6px;border:1px solid var(--border);}
.thumb-placeholder{width:52px;height:52px;border-radius:6px;background:var(--cream);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:18px;border:1px dashed var(--border);}
.role-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;}
.role-badge.admin{background:rgba(232,184,75,0.15);color:var(--gold-d);}
.role-badge.user{background:rgba(41,128,185,0.1);color:#2980b9;}
.action-btns{display:flex;gap:8px;}
.btn-edit,.btn-delete{border:none;padding:7px 14px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;transition:0.2s;display:flex;align-items:center;gap:5px;font-family:'DM Sans',sans-serif;}
.btn-edit{background:#edf5fb;color:#2980b9;}
.btn-edit:hover{background:#d6eaf8;}
.btn-delete{background:#fdf0ef;color:var(--red);}
.btn-delete:hover{background:#fde3e1;}

.about-editor{background:white;border-radius:var(--radius);border:1px solid var(--border);padding:30px;box-shadow:0 2px 8px rgba(0,0,0,0.04);}
.about-editor label{display:block;font-weight:600;font-size:13px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:10px;}
.about-editor textarea{width:100%;height:200px;border:1px solid var(--border);border-radius:8px;padding:14px;font-family:'DM Sans',sans-serif;font-size:15px;resize:vertical;color:var(--text);line-height:1.7;transition:0.2s;}
.about-editor textarea:focus{outline:none;border-color:var(--navy-l);box-shadow:0 0 0 3px rgba(93,77,54,0.08);}
.save-about-btn{margin-top:14px;background:var(--navy);color:white;border:none;padding:12px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;transition:0.2s;font-family:'DM Sans',sans-serif;}
.save-about-btn:hover{background:var(--navy-l);}

.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.45);z-index:200;display:flex;align-items:center;justify-content:center;padding:20px;opacity:0;pointer-events:none;transition:0.25s;}
.modal-overlay.open{opacity:1;pointer-events:all;}
.modal{background:white;border-radius:14px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.2);transform:translateY(20px);transition:0.25s;}
.modal-overlay.open .modal{transform:translateY(0);}
.modal-header{display:flex;align-items:center;justify-content:space-between;padding:24px 28px 18px;border-bottom:1px solid var(--border);}
.modal-header h3{font-family:'DM Serif Display',serif;font-size:20px;color:var(--navy);}
.modal-close{background:none;border:none;font-size:20px;color:var(--muted);cursor:pointer;transition:0.2s;}
.modal-close:hover{color:var(--red);}
.modal-body{padding:24px 28px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-size:13px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.8px;margin-bottom:7px;}
.form-group input,.form-group textarea,.form-group select{width:100%;padding:11px 14px;border:1px solid var(--border);border-radius:8px;font-family:'DM Sans',sans-serif;font-size:14px;color:var(--text);transition:0.2s;background:white;}
.form-group input:focus,.form-group textarea:focus{outline:none;border-color:var(--navy-l);box-shadow:0 0 0 3px rgba(93,77,54,0.08);}
.form-group textarea{height:90px;resize:vertical;}
.img-preview-wrap{margin-top:10px;display:flex;align-items:center;gap:14px;}
.img-preview{width:72px;height:72px;object-fit:cover;border-radius:8px;border:1px solid var(--border);}
.img-preview-placeholder{width:72px;height:72px;border-radius:8px;background:var(--cream);display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px dashed var(--border);}
.modal-footer{padding:18px 28px 24px;display:flex;justify-content:flex-end;gap:10px;}
.btn-cancel{background:var(--cream);color:var(--muted);border:1px solid var(--border);padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;}
.btn-save{background:var(--navy);color:white;border:none;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:0.2s;}
.btn-save:hover{background:var(--navy-l);}

.toast{position:fixed;bottom:28px;right:28px;background:var(--navy);color:white;padding:13px 22px;border-radius:10px;font-size:14px;font-weight:500;z-index:999;opacity:0;transform:translateY(12px);transition:0.3s;display:flex;align-items:center;gap:10px;box-shadow:0 6px 24px rgba(0,0,0,0.25);}
.toast.show{opacity:1;transform:translateY(0);}
.toast.success{background:#1e6b3c;}
.toast.error{background:#8b1a1a;}

.loading{text-align:center;padding:40px;color:var(--muted);}
.loading i{font-size:28px;margin-bottom:10px;display:block;animation:spin 1s linear infinite;}
@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}

.confirm-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:300;display:flex;align-items:center;justify-content:center;opacity:0;pointer-events:none;transition:0.2s;}
.confirm-overlay.open{opacity:1;pointer-events:all;}
.confirm-box{background:white;border-radius:12px;padding:32px;width:100%;max-width:380px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.2);}
.confirm-box i{font-size:42px;color:var(--red);margin-bottom:16px;}
.confirm-box h4{font-size:18px;font-weight:700;color:var(--text);margin-bottom:10px;}
.confirm-box p{font-size:14px;color:var(--muted);margin-bottom:24px;line-height:1.6;}
.confirm-btns{display:flex;gap:10px;justify-content:center;}
.btn-confirm-cancel{background:var(--cream);border:1px solid var(--border);color:var(--muted);padding:10px 22px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;}
.btn-confirm-ok{background:var(--red);color:white;border:none;padding:10px 22px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'DM Sans',sans-serif;transition:0.2s;}
.btn-confirm-ok:hover{background:#a93226;}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <h1>WESTLIFE</h1>
        <p>Admin Dashboard</p>
    </div>
    <div class="sidebar-badge">
        <i class="fas fa-shield-halved"></i>
        <span>Logged in as <strong>Admin</strong></span>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <div class="nav-item active" data-section="dashboard" onclick="showSection('dashboard',this)">
            <i class="fas fa-gauge-high"></i> Dashboard
        </div>
        <div class="nav-section">Content</div>
        <div class="nav-item" data-section="albums" onclick="showSection('albums',this)">
            <i class="fas fa-compact-disc"></i> Albums
        </div>
        <div class="nav-item" data-section="members" onclick="showSection('members',this)">
            <i class="fas fa-users"></i> Members
        </div>
        <div class="nav-item" data-section="about" onclick="showSection('about',this)">
            <i class="fas fa-circle-info"></i> About Page
        </div>
        <div class="nav-item" data-section="homepage" onclick="showSection('homepage',this)">
            <i class="fas fa-house"></i> Homepage
        </div>
        <div class="nav-section">Site</div>
        <div class="nav-item" data-section="users" onclick="showSection('users',this)">
            <i class="fas fa-user-gear"></i> Users
        </div>
    </nav>
    <div class="sidebar-footer">
        <a href="index.php" class="view-site-btn" onclick="openPreview(event)">
            <i class="fas fa-eye"></i> View Website
        </a>
    </div>
</aside>

<main class="main">

    <!-- DASHBOARD -->
    <div id="sec-dashboard" class="section active">

        <!-- HEADER BANNER -->
        <div style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy) 100%);border-radius:14px;padding:32px 36px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:20px;">
            <div>
                <div style="font-size:13px;text-transform:uppercase;letter-spacing:2px;color:rgba(255,255,255,0.5);margin-bottom:8px;">Admin Dashboard</div>
                <h2 style="font-family:'DM Serif Display',serif;font-size:32px;color:white;margin-bottom:6px;">Welcome back, Admin 👋</h2>
                <p style="color:rgba(255,255,255,0.55);font-size:14px;">Manage your Westlife website from one place.</p>
            </div>
            <a href="index.php" onclick="openPreview(event)" style="display:flex;align-items:center;gap:10px;background:var(--gold);color:var(--navy);font-weight:700;font-size:14px;padding:14px 24px;border-radius:10px;text-decoration:none;transition:0.2s;letter-spacing:0.5px;">
                <i class="fas fa-eye"></i> View Website
            </a>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-row" style="margin-bottom:28px;">
            <div class="stat-card" style="cursor:pointer" onclick="showSection('albums',document.querySelector('[data-section=albums]'))">
                <div class="stat-icon albums"><i class="fas fa-compact-disc"></i></div>
                <div class="stat-info"><strong id="count-albums">—</strong><span>Albums</span></div>
                <i class="fas fa-chevron-right" style="margin-left:auto;color:var(--border);font-size:13px;"></i>
            </div>
            <div class="stat-card" style="cursor:pointer" onclick="showSection('members',document.querySelector('[data-section=members]'))">
                <div class="stat-icon members"><i class="fas fa-users"></i></div>
                <div class="stat-info"><strong id="count-members">—</strong><span>Members</span></div>
                <i class="fas fa-chevron-right" style="margin-left:auto;color:var(--border);font-size:13px;"></i>
            </div>
            <div class="stat-card" style="cursor:pointer" onclick="showSection('users',document.querySelector('[data-section=users]'))">
                <div class="stat-icon users"><i class="fas fa-user"></i></div>
                <div class="stat-info"><strong id="count-users">—</strong><span>Users</span></div>
                <i class="fas fa-chevron-right" style="margin-left:auto;color:var(--border);font-size:13px;"></i>
            </div>
            <div class="stat-card">
                <div class="stat-icon pages"><i class="fas fa-file"></i></div>
                <div class="stat-info"><strong>5</strong><span>Pages</span></div>
            </div>
        </div>

        <!-- TWO COLUMN ROW -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-bottom:22px;">

            <!-- QUICK ACTIONS -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:26px 28px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                    <div style="width:36px;height:36px;background:#fdf2e3;border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:15px;"><i class="fas fa-bolt"></i></div>
                    <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);">Quick Actions</h3>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    <button onclick="showSection('albums',document.querySelector('[data-section=albums]'));openAlbumModal()" style="display:flex;align-items:center;gap:12px;background:var(--cream);border:1px solid var(--border);border-radius:8px;padding:12px 16px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:600;color:var(--text);transition:0.2s;text-align:left;" onmouseover="this.style.background='#f0ece4'" onmouseout="this.style.background='var(--cream)'">
                        <i class="fas fa-plus" style="color:var(--gold);width:16px;text-align:center;"></i> Add New Album
                    </button>
                    <button onclick="showSection('members',document.querySelector('[data-section=members]'));openMemberModal()" style="display:flex;align-items:center;gap:12px;background:var(--cream);border:1px solid var(--border);border-radius:8px;padding:12px 16px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:600;color:var(--text);transition:0.2s;text-align:left;" onmouseover="this.style.background='#f0ece4'" onmouseout="this.style.background='var(--cream)'">
                        <i class="fas fa-plus" style="color:#2980b9;width:16px;text-align:center;"></i> Add New Member
                    </button>
                    <button onclick="showSection('homepage',document.querySelector('[data-section=homepage]'))" style="display:flex;align-items:center;gap:12px;background:var(--cream);border:1px solid var(--border);border-radius:8px;padding:12px 16px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:600;color:var(--text);transition:0.2s;text-align:left;" onmouseover="this.style.background='#f0ece4'" onmouseout="this.style.background='var(--cream)'">
                        <i class="fas fa-house" style="color:#27ae60;width:16px;text-align:center;"></i> Edit Homepage
                    </button>
                    <button onclick="showSection('about',document.querySelector('[data-section=about]'))" style="display:flex;align-items:center;gap:12px;background:var(--cream);border:1px solid var(--border);border-radius:8px;padding:12px 16px;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:14px;font-weight:600;color:var(--text);transition:0.2s;text-align:left;" onmouseover="this.style.background='#f0ece4'" onmouseout="this.style.background='var(--cream)'">
                        <i class="fas fa-pencil" style="color:#8e44ad;width:16px;text-align:center;"></i> Edit About Page
                    </button>
                </div>
            </div>

            <!-- PAGES OVERVIEW -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:26px 28px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;">
                    <div style="width:36px;height:36px;background:#fce8e8;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#e74c3c;font-size:15px;"><i class="fas fa-globe"></i></div>
                    <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);">Website Pages</h3>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <?php
                    $pages = [
                        ['name'=>'Home','file'=>'index.php','icon'=>'fa-house','color'=>'var(--gold)'],
                        ['name'=>'Music','file'=>'albums.php','icon'=>'fa-compact-disc','color'=>'#2980b9'],
                        ['name'=>'Members','file'=>'members.php','icon'=>'fa-users','color'=>'#27ae60'],
                        ['name'=>'About','file'=>'about.php','icon'=>'fa-circle-info','color'=>'#8e44ad'],
                        ['name'=>'Search','file'=>'search.php','icon'=>'fa-search','color'=>'#e67e22'],
                    ];
                    foreach($pages as $pg): ?>
                    <a href="<?= $pg['file'] ?>" target="westlife-preview" style="display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:8px;background:var(--cream);border:1px solid var(--border);text-decoration:none;color:var(--text);font-size:14px;font-weight:500;transition:0.2s;" onmouseover="this.style.background='#f0ece4'" onmouseout="this.style.background='var(--cream)'">
                        <i class="fas <?= $pg['icon'] ?>" style="color:<?= $pg['color'] ?>;width:16px;text-align:center;"></i>
                        <span><?= $pg['name'] ?></span>
                        <i class="fas fa-arrow-up-right-from-square" style="margin-left:auto;color:var(--muted);font-size:11px;"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- ALBUMS -->
    <div id="sec-albums" class="section">
        <div class="page-header">
            <h2>Albums</h2>
            <p>Manage album covers, titles, descriptions and listen links.</p>
        </div>
        <div class="toolbar">
            <h3>All Albums</h3>
            <button class="add-btn" onclick="openAlbumModal()"><i class="fas fa-plus"></i> Add Album</button>
        </div>
        <div class="table-wrap">
            <div id="albums-table-body" class="loading"><i class="fas fa-spinner"></i> Loading albums…</div>
        </div>
    </div>

    <!-- MEMBERS -->
    <div id="sec-members" class="section">
        <div class="page-header">
            <h2>Members</h2>
            <p>Edit member photos, names, roles, and descriptions.</p>
        </div>
        <div class="toolbar">
            <h3>All Members</h3>
            <button class="add-btn" onclick="openMemberModal()"><i class="fas fa-plus"></i> Add Member</button>
        </div>
        <div class="table-wrap">
            <div id="members-table-body" class="loading"><i class="fas fa-spinner"></i> Loading members…</div>
        </div>
    </div>

    <!-- ABOUT -->
    <div id="sec-about" class="section">
        <div class="page-header">
            <h2>About Page</h2>
            <p>Edit everything on the About page — hero, story, quote and achievements.</p>
        </div>
        <div id="about-loading" class="loading" style="background:white;border-radius:var(--radius);border:1px solid var(--border);"><i class="fas fa-spinner"></i> Loading…</div>
        <div id="about-form" style="display:none;">

            <!-- HERO -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-image" style="margin-right:8px;color:var(--gold)"></i>Hero Section</h3>
                <div class="form-group"><label>Hero Title</label><input type="text" id="ab-hero-title" placeholder="e.g. ABOUT WESTLIFE"></div>
                <div class="form-group"><label>Hero Subtitle</label><input type="text" id="ab-hero-subtitle" placeholder="e.g. The legendary Irish pop group…"></div>
                <div class="form-group">
                    <label>Hero Background Image URL</label>
                    <input type="url" id="ab-hero-image" placeholder="https://…" oninput="previewImg('ab-hero-image','ab-hero-preview')">
                    <div class="img-preview-wrap" style="margin-top:10px;">
                        <img id="ab-hero-preview" style="width:160px;height:80px;object-fit:cover;border-radius:6px;border:1px solid var(--border);display:none;" onerror="this.style.display='none'">
                        <span style="font-size:12px;color:var(--muted)">Paste an image URL to preview</span>
                    </div>
                </div>
            </div>

            <!-- STORY -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-book-open" style="margin-right:8px;color:var(--gold)"></i>The Story</h3>
                <div class="form-group"><label>Section Title</label><input type="text" id="ab-story-title" placeholder="e.g. The Story"></div>
                <div class="form-group"><label>Story Text</label><textarea id="ab-story-text" style="height:160px;" placeholder="Write the story here…"></textarea></div>
                <div class="form-group">
                    <label>Story Image URL</label>
                    <input type="url" id="ab-story-image" placeholder="https://…" oninput="previewImg('ab-story-image','ab-story-preview')">
                    <div class="img-preview-wrap" style="margin-top:10px;">
                        <img id="ab-story-preview" style="width:100px;height:80px;object-fit:cover;border-radius:6px;border:1px solid var(--border);display:none;" onerror="this.style.display='none'">
                        <span style="font-size:12px;color:var(--muted)">Paste an image URL to preview</span>
                    </div>
                </div>
            </div>

            <!-- QUOTE -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-quote-left" style="margin-right:8px;color:var(--gold)"></i>Quote Section</h3>
                <div class="form-group"><label>Quote Title</label><input type="text" id="ab-quote-title" placeholder="e.g. Westlife Legacy"></div>
                <div class="form-group"><label>Quote Text</label><textarea id="ab-quote-text" style="height:100px;" placeholder="Enter the quote…"></textarea></div>
            </div>

            <!-- ACHIEVEMENTS -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-trophy" style="margin-right:8px;color:var(--gold)"></i>Achievements</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="form-group"><label>Stat 1 Number</label><input type="text" id="ab-stat1-number" placeholder="e.g. 55M+"></div>
                    <div class="form-group"><label>Stat 1 Label</label><input type="text" id="ab-stat1-label" placeholder="e.g. Records sold worldwide"></div>
                    <div class="form-group"><label>Stat 2 Number</label><input type="text" id="ab-stat2-number" placeholder="e.g. 14"></div>
                    <div class="form-group"><label>Stat 2 Label</label><input type="text" id="ab-stat2-label" placeholder="e.g. UK number one singles"></div>
                    <div class="form-group"><label>Stat 3 Number</label><input type="text" id="ab-stat3-number" placeholder="e.g. 20+"></div>
                    <div class="form-group"><label>Stat 3 Label</label><input type="text" id="ab-stat3-label" placeholder="e.g. Years of timeless music"></div>
                    <div class="form-group"><label>Stat 4 Number</label><input type="text" id="ab-stat4-number" placeholder="e.g. Global"></div>
                    <div class="form-group"><label>Stat 4 Label</label><input type="text" id="ab-stat4-label" placeholder="e.g. Millions of loyal fans"></div>
                </div>
            </div>

            <button class="save-about-btn" onclick="saveAbout()"><i class="fas fa-save"></i> Save About Page</button>
        </div>
    </div>

    <!-- HOMEPAGE -->
    <div id="sec-homepage" class="section">
        <div class="page-header">
            <h2>Homepage</h2>
            <p>Edit the hero title, subtitle, background image, button, and social links.</p>
        </div>
        <div id="homepage-loading" class="loading" style="background:white;border-radius:var(--radius);border:1px solid var(--border);"><i class="fas fa-spinner"></i> Loading…</div>
        <div id="homepage-form" style="display:none;">

            <!-- HERO -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-image" style="margin-right:8px;color:var(--gold)"></i>Hero Section</h3>
                <div class="form-group">
                    <label>Hero Title</label>
                    <input type="text" id="hp-hero-title" placeholder="e.g. WESTLIFE">
                </div>
                <div class="form-group">
                    <label>Hero Subtitle</label>
                    <input type="text" id="hp-hero-subtitle" placeholder="e.g. Timeless music and unforgettable memories">
                </div>
                <div class="form-group">
                    <label>Background Image URL</label>
                    <input type="url" id="hp-hero-image" placeholder="https://…" oninput="previewImg('hp-hero-image','hp-hero-preview')">
                    <div class="img-preview-wrap" style="margin-top:10px;">
                        <img id="hp-hero-preview" style="width:160px;height:80px;object-fit:cover;border-radius:6px;border:1px solid var(--border);display:none;" onerror="this.style.display='none'">
                        <span style="font-size:12px;color:var(--muted)">Paste an image URL to preview</span>
                    </div>
                </div>
            </div>

            <!-- BUTTON -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-hand-pointer" style="margin-right:8px;color:var(--gold)"></i>Explore Button</h3>
                <div class="form-group">
                    <label>Button Text</label>
                    <input type="text" id="hp-btn-text" placeholder="e.g. EXPLORE MUSIC">
                </div>
                <div class="form-group">
                    <label>Button Link</label>
                    <input type="text" id="hp-btn-link" placeholder="e.g. albums.php">
                </div>
            </div>

            <!-- SOCIAL -->
            <div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:28px 30px;margin-bottom:22px;box-shadow:0 2px 8px rgba(0,0,0,0.04);">
                <h3 style="font-family:'DM Serif Display',serif;font-size:18px;color:var(--navy);margin-bottom:20px;"><i class="fas fa-share-nodes" style="margin-right:8px;color:var(--gold)"></i>Social Media Links</h3>
                <div class="form-group">
                    <label><i class="fab fa-facebook-f" style="color:#1877f2;margin-right:6px"></i>Facebook URL</label>
                    <input type="url" id="hp-facebook" placeholder="https://www.facebook.com/…">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-instagram" style="color:#e1306c;margin-right:6px"></i>Instagram URL</label>
                    <input type="url" id="hp-instagram" placeholder="https://www.instagram.com/…">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-x-twitter" style="color:#000;margin-right:6px"></i>X / Twitter URL</label>
                    <input type="url" id="hp-twitter" placeholder="https://x.com/…">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-youtube" style="color:#ff0000;margin-right:6px"></i>YouTube URL</label>
                    <input type="url" id="hp-youtube" placeholder="https://www.youtube.com/…">
                </div>
                <div class="form-group">
                    <label><i class="fab fa-spotify" style="color:#1db954;margin-right:6px"></i>Spotify URL</label>
                    <input type="url" id="hp-spotify" placeholder="https://open.spotify.com/…">
                </div>
            </div>

            <button class="save-about-btn" onclick="saveHomepage()"><i class="fas fa-save"></i> Save Homepage</button>
        </div>
    </div>

    <!-- USERS -->
    <div id="sec-users" class="section">
        <div class="page-header">
            <h2>Users</h2>
            <p>View and manage registered accounts.</p>
        </div>
        <div class="toolbar">
            <h3>All Users</h3>
        </div>
        <div class="table-wrap">
            <div id="users-table-body" class="loading"><i class="fas fa-spinner"></i> Loading users…</div>
        </div>
    </div>

</main>

<!-- ALBUM MODAL -->
<div class="modal-overlay" id="album-modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 id="album-modal-title">Add Album</h3>
            <button class="modal-close" onclick="closeAlbumModal()"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="album-id">
            <div class="form-group">
                <label>Album Title</label>
                <input type="text" id="album-title" placeholder="e.g. Wild Dreams">
            </div>
            <div class="form-group">
                <label>Release Year</label>
                <input type="number" id="album-year" placeholder="e.g. 2021" min="1990" max="2099">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea id="album-desc" placeholder="Brief description of the album…"></textarea>
            </div>
            <div class="form-group">
                <label>Cover Image URL</label>
                <input type="url" id="album-img" placeholder="https://…" oninput="previewImg('album-img','album-img-preview')">
                <div class="img-preview-wrap">
                    <img id="album-img-preview" class="img-preview" src="" style="display:none" onerror="this.style.display='none'">
                    <div class="img-preview-placeholder"><i class="fas fa-image"></i></div>
                    <span style="font-size:12px;color:var(--muted)">Paste an image URL to preview</span>
                </div>
            </div>
            <div class="form-group">
                <label>Listen / Spotify Link</label>
                <input type="url" id="album-link" placeholder="https://open.spotify.com/…">
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeAlbumModal()">Cancel</button>
            <button class="btn-save" onclick="saveAlbum()"><i class="fas fa-save"></i> Save Album</button>
        </div>
    </div>
</div>

<!-- MEMBER MODAL -->
<div class="modal-overlay" id="member-modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <h3 id="member-modal-title">Add Member</h3>
            <button class="modal-close" onclick="closeMemberModal()"><i class="fas fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="member-id">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" id="member-name" placeholder="e.g. Shane Filan">
            </div>
            <div class="form-group">
                <label>Role</label>
                <input type="text" id="member-role" placeholder="e.g. Lead Vocalist">
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea id="member-desc" placeholder="Short bio or description…"></textarea>
            </div>
            <div class="form-group">
                <label>Photo URL</label>
                <input type="url" id="member-img" placeholder="https://…" oninput="previewImg('member-img','member-img-preview')">
                <div class="img-preview-wrap">
                    <img id="member-img-preview" class="img-preview" src="" style="display:none" onerror="this.style.display='none'">
                    <div class="img-preview-placeholder"><i class="fas fa-user"></i></div>
                    <span style="font-size:12px;color:var(--muted)">Paste a photo URL to preview</span>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-cancel" onclick="closeMemberModal()">Cancel</button>
            <button class="btn-save" onclick="saveMember()"><i class="fas fa-save"></i> Save Member</button>
        </div>
    </div>
</div>

<!-- CONFIRM DIALOG -->
<div class="confirm-overlay" id="confirm-overlay">
    <div class="confirm-box">
        <i class="fas fa-triangle-exclamation"></i>
        <h4 id="confirm-title">Are you sure?</h4>
        <p id="confirm-msg">This action cannot be undone.</p>
        <div class="confirm-btns">
            <button class="btn-confirm-cancel" onclick="closeConfirm()">Cancel</button>
            <button class="btn-confirm-ok" id="confirm-ok-btn">Delete</button>
        </div>
    </div>
</div>

<!-- TOAST -->
<div class="toast" id="toast"><i class="fas fa-circle-check"></i> <span id="toast-msg">Saved!</span></div>

<script>
var previewTab = null;

function openPreview(e) {
    e.preventDefault();
    if (previewTab && !previewTab.closed) {
        previewTab.location.href = 'index.php';
        previewTab.focus();
    } else {
        previewTab = window.open('index.php', 'westlife-preview');
    }
}

function showSection(name, el) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('sec-' + name).classList.add('active');
    el.classList.add('active');
    if (name === 'albums')    loadAlbums();
    if (name === 'members')   loadMembers();
    if (name === 'about')     loadAbout();
    if (name === 'homepage')  loadHomepage();
    if (name === 'users')     loadUsers();
    if (name === 'dashboard') loadDashboardStats();
}

function toast(msg, type='success') {
    const t = document.getElementById('toast');
    t.className = 'toast ' + type;
    t.querySelector('#toast-msg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 3000);
}

function confirmDialog(title, msg, cb) {
    document.getElementById('confirm-title').textContent = title;
    document.getElementById('confirm-msg').textContent   = msg;
    document.getElementById('confirm-overlay').classList.add('open');
    document.getElementById('confirm-ok-btn').onclick = () => { closeConfirm(); cb(); };
}
function closeConfirm() { document.getElementById('confirm-overlay').classList.remove('open'); }

async function api(data) {
    const fd = new FormData();
    for (const k in data) fd.append(k, data[k]);
    const r = await fetch('admin.php', { method:'POST', body: fd });
    return await r.json();
}

function previewImg(inputId, previewId) {
    const url = document.getElementById(inputId).value;
    const img = document.getElementById(previewId);
    if (url) { img.src = url; img.style.display = 'block'; }
    else { img.style.display = 'none'; }
}

async function loadDashboardStats() {
    const [a, m, u] = await Promise.all([
        api({action:'get_albums'}),
        api({action:'get_members'}),
        api({action:'get_users'})
    ]);
    document.getElementById('count-albums').textContent  = a.ok ? a.data.length : '?';
    document.getElementById('count-members').textContent = m.ok ? m.data.length : '?';
    document.getElementById('count-users').textContent   = u.ok ? u.data.length : '?';
}

// ====== ALBUMS ======
async function loadAlbums() {
    document.getElementById('albums-table-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i> Loading albums…</div>';
    const res = await api({action:'get_albums'});
    if (!res.ok || !res.data.length) {
        document.getElementById('albums-table-body').innerHTML = '<div class="loading">No albums found.</div>';
        return;
    }
    let html = `<table><thead><tr>
        <th>Cover</th><th>Title</th><th>Year</th><th>Description</th><th>Listen Link</th><th>Actions</th>
    </tr></thead><tbody>`;
    res.data.forEach(a => {
        const img = a.cover_image
            ? `<img class="thumb" src="${esc(a.cover_image)}" onerror="this.style.display='none'">`
            : `<div class="thumb-placeholder"><i class="fas fa-image"></i></div>`;
        const link = a.spotify_link
            ? `<a href="${esc(a.spotify_link)}" target="_blank" style="color:#2980b9;font-size:12px;">Open Link</a>`
            : `<span style="color:var(--muted);font-size:12px;">None</span>`;
        html += `<tr>
            <td>${img}</td>
            <td><strong>${esc(a.title)}</strong></td>
            <td>${esc(a.release_year)}</td>
            <td style="max-width:200px;color:var(--muted);font-size:13px">${esc(a.descriptions)}</td>
            <td>${link}</td>
            <td><div class="action-btns">
                <button class="btn-edit" onclick='openAlbumModal(${JSON.stringify(a)})'><i class="fas fa-pencil"></i> Edit</button>
                <button class="btn-delete" onclick='deleteAlbum(${a.album_id},"${esc(a.title)}")'><i class="fas fa-trash"></i> Delete</button>
            </div></td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('albums-table-body').innerHTML = html;
}

function openAlbumModal(a) {
    document.getElementById('album-modal-title').textContent = a ? 'Edit Album' : 'Add Album';
    document.getElementById('album-id').value    = a ? a.album_id : '';
    document.getElementById('album-title').value = a ? a.title : '';
    document.getElementById('album-year').value  = a ? a.release_year : '';
    document.getElementById('album-desc').value  = a ? a.descriptions : '';
    document.getElementById('album-img').value   = a ? a.cover_image : '';
    document.getElementById('album-link').value  = a ? (a.spotify_link || '') : '';
    const prev = document.getElementById('album-img-preview');
    if (a && a.cover_image) { prev.src = a.cover_image; prev.style.display = 'block'; }
    else { prev.style.display = 'none'; }
    document.getElementById('album-modal-overlay').classList.add('open');
}
function closeAlbumModal() { document.getElementById('album-modal-overlay').classList.remove('open'); }

async function saveAlbum() {
    const res = await api({
        action: 'save_album',
        album_id:     document.getElementById('album-id').value,
        title:        document.getElementById('album-title').value,
        release_year: document.getElementById('album-year').value,
        descriptions: document.getElementById('album-desc').value,
        cover_image:  document.getElementById('album-img').value,
        spotify_link: document.getElementById('album-link').value,
    });
    if (res.ok) { closeAlbumModal(); loadAlbums(); loadDashboardStats(); toast('Album saved!'); }
    else toast('Error saving album.', 'error');
}

function deleteAlbum(id, title) {
    confirmDialog('Delete Album?', `"${title}" will be permanently removed.`, async () => {
        const res = await api({action:'delete_album', album_id: id});
        if (res.ok) { loadAlbums(); loadDashboardStats(); toast('Album deleted.'); }
        else toast('Error deleting album.', 'error');
    });
}

// ====== MEMBERS ======
async function loadMembers() {
    document.getElementById('members-table-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i> Loading members…</div>';
    const res = await api({action:'get_members'});
    if (!res.ok || !res.data.length) {
        document.getElementById('members-table-body').innerHTML = '<div class="loading">No members found.</div>';
        return;
    }
    let html = `<table><thead><tr>
        <th>Photo</th><th>Name</th><th>Role</th><th>Description</th><th>Actions</th>
    </tr></thead><tbody>`;
    res.data.forEach(m => {
        const img = m.image
            ? `<img class="thumb" src="${esc(m.image)}" onerror="this.style.display='none'">`
            : `<div class="thumb-placeholder"><i class="fas fa-user"></i></div>`;
        html += `<tr>
            <td>${img}</td>
            <td><strong>${esc(m.name)}</strong></td>
            <td>${esc(m.role)}</td>
            <td style="max-width:260px;color:var(--muted);font-size:13px">${esc(m.description)}</td>
            <td><div class="action-btns">
                <button class="btn-edit" onclick='openMemberModal(${JSON.stringify(m)})'><i class="fas fa-pencil"></i> Edit</button>
                <button class="btn-delete" onclick='deleteMember(${m.member_id},"${esc(m.name)}")'><i class="fas fa-trash"></i> Delete</button>
            </div></td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('members-table-body').innerHTML = html;
}

function openMemberModal(m) {
    document.getElementById('member-modal-title').textContent = m ? 'Edit Member' : 'Add Member';
    document.getElementById('member-id').value   = m ? m.member_id : '';
    document.getElementById('member-name').value = m ? m.name : '';
    document.getElementById('member-role').value = m ? m.role : '';
    document.getElementById('member-desc').value = m ? m.description : '';
    document.getElementById('member-img').value  = m ? m.image : '';
    const prev = document.getElementById('member-img-preview');
    if (m && m.image) { prev.src = m.image; prev.style.display = 'block'; }
    else { prev.style.display = 'none'; }
    document.getElementById('member-modal-overlay').classList.add('open');
}
function closeMemberModal() { document.getElementById('member-modal-overlay').classList.remove('open'); }

async function saveMember() {
    const res = await api({
        action: 'save_member',
        member_id:   document.getElementById('member-id').value,
        name:        document.getElementById('member-name').value,
        role:        document.getElementById('member-role').value,
        description: document.getElementById('member-desc').value,
        image:       document.getElementById('member-img').value,
    });
    if (res.ok) { closeMemberModal(); loadMembers(); loadDashboardStats(); toast('Member saved!'); }
    else toast('Error saving member.', 'error');
}

function deleteMember(id, name) {
    confirmDialog('Delete Member?', `"${name}" will be permanently removed.`, async () => {
        const res = await api({action:'delete_member', member_id: id});
        if (res.ok) { loadMembers(); loadDashboardStats(); toast('Member deleted.'); }
        else toast('Error deleting member.', 'error');
    });
}

// ====== ABOUT ======
async function loadAbout() {
    document.getElementById('about-loading').style.display = 'block';
    document.getElementById('about-form').style.display = 'none';
    const res = await api({action:'get_about'});
    document.getElementById('about-loading').style.display = 'none';
    document.getElementById('about-form').style.display = 'block';
    if (res.ok && res.data) {
        const d = res.data;
        document.getElementById('ab-hero-title').value    = d.hero_title    || '';
        document.getElementById('ab-hero-subtitle').value = d.hero_subtitle || '';
        document.getElementById('ab-hero-image').value    = d.hero_image    || '';
        document.getElementById('ab-story-title').value   = d.story_title   || '';
        document.getElementById('ab-story-text').value    = d.story_text    || '';
        document.getElementById('ab-story-image').value   = d.story_image   || '';
        document.getElementById('ab-quote-title').value   = d.quote_title   || '';
        document.getElementById('ab-quote-text').value    = d.quote_text    || '';
        document.getElementById('ab-stat1-number').value  = d.stat1_number  || '';
        document.getElementById('ab-stat1-label').value   = d.stat1_label   || '';
        document.getElementById('ab-stat2-number').value  = d.stat2_number  || '';
        document.getElementById('ab-stat2-label').value   = d.stat2_label   || '';
        document.getElementById('ab-stat3-number').value  = d.stat3_number  || '';
        document.getElementById('ab-stat3-label').value   = d.stat3_label   || '';
        document.getElementById('ab-stat4-number').value  = d.stat4_number  || '';
        document.getElementById('ab-stat4-label').value   = d.stat4_label   || '';
        const hp = document.getElementById('ab-hero-preview');
        if (d.hero_image) { hp.src = d.hero_image; hp.style.display = 'block'; }
        const sp = document.getElementById('ab-story-preview');
        if (d.story_image) { sp.src = d.story_image; sp.style.display = 'block'; }
    }
}
async function saveAbout() {
    const res = await api({
        action:        'save_about',
        hero_title:    document.getElementById('ab-hero-title').value,
        hero_subtitle: document.getElementById('ab-hero-subtitle').value,
        hero_image:    document.getElementById('ab-hero-image').value,
        story_title:   document.getElementById('ab-story-title').value,
        story_text:    document.getElementById('ab-story-text').value,
        story_image:   document.getElementById('ab-story-image').value,
        quote_title:   document.getElementById('ab-quote-title').value,
        quote_text:    document.getElementById('ab-quote-text').value,
        stat1_number:  document.getElementById('ab-stat1-number').value,
        stat1_label:   document.getElementById('ab-stat1-label').value,
        stat2_number:  document.getElementById('ab-stat2-number').value,
        stat2_label:   document.getElementById('ab-stat2-label').value,
        stat3_number:  document.getElementById('ab-stat3-number').value,
        stat3_label:   document.getElementById('ab-stat3-label').value,
        stat4_number:  document.getElementById('ab-stat4-number').value,
        stat4_label:   document.getElementById('ab-stat4-label').value,
    });
    if (res.ok) toast('About page saved!');
    else toast('Error saving.', 'error');
}

// ====== HOMEPAGE ======
async function loadHomepage() {
    document.getElementById('homepage-loading').style.display = 'block';
    document.getElementById('homepage-form').style.display = 'none';
    const res = await api({action:'get_homepage'});
    document.getElementById('homepage-loading').style.display = 'none';
    document.getElementById('homepage-form').style.display = 'block';
    if (res.ok && res.data) {
        const d = res.data;
        document.getElementById('hp-hero-title').value    = d.hero_title    || '';
        document.getElementById('hp-hero-subtitle').value = d.hero_subtitle || '';
        document.getElementById('hp-hero-image').value    = d.hero_image    || '';
        document.getElementById('hp-btn-text').value      = d.btn_text      || '';
        document.getElementById('hp-btn-link').value      = d.btn_link      || '';
        document.getElementById('hp-facebook').value      = d.facebook      || '';
        document.getElementById('hp-instagram').value     = d.instagram     || '';
        document.getElementById('hp-twitter').value       = d.twitter       || '';
        document.getElementById('hp-youtube').value       = d.youtube       || '';
        document.getElementById('hp-spotify').value       = d.spotify       || '';
        const prev = document.getElementById('hp-hero-preview');
        if (d.hero_image) { prev.src = d.hero_image; prev.style.display = 'block'; }
    }
}
async function saveHomepage() {
    const res = await api({
        action:        'save_homepage',
        hero_title:    document.getElementById('hp-hero-title').value,
        hero_subtitle: document.getElementById('hp-hero-subtitle').value,
        hero_image:    document.getElementById('hp-hero-image').value,
        btn_text:      document.getElementById('hp-btn-text').value,
        btn_link:      document.getElementById('hp-btn-link').value,
        facebook:      document.getElementById('hp-facebook').value,
        instagram:     document.getElementById('hp-instagram').value,
        twitter:       document.getElementById('hp-twitter').value,
        youtube:       document.getElementById('hp-youtube').value,
        spotify:       document.getElementById('hp-spotify').value,
    });
    if (res.ok) toast('Homepage saved!');
    else toast('Error saving homepage.', 'error');
}

// ====== USERS ======
async function loadUsers() {
    document.getElementById('users-table-body').innerHTML = '<div class="loading"><i class="fas fa-spinner"></i> Loading users…</div>';
    const res = await api({action:'get_users'});
    if (!res.ok || !res.data.length) {
        document.getElementById('users-table-body').innerHTML = '<div class="loading">No users found.</div>';
        return;
    }
    let html = `<table><thead><tr>
        <th>#</th><th>Username</th><th>Role</th><th>Actions</th>
    </tr></thead><tbody>`;
    res.data.forEach(u => {
        const badge = `<span class="role-badge ${u.role}">${esc(u.role)}</span>`;
        const del = u.role === 'admin'
            ? `<span style="font-size:12px;color:var(--muted)">Protected</span>`
            : `<button class="btn-delete" onclick='deleteUser(${u.user_id},"${esc(u.username)}")'><i class="fas fa-trash"></i> Delete</button>`;
        html += `<tr>
            <td style="color:var(--muted)">${u.user_id}</td>
            <td><strong>${esc(u.username)}</strong></td>
            <td>${badge}</td>
            <td>${del}</td>
        </tr>`;
    });
    html += '</tbody></table>';
    document.getElementById('users-table-body').innerHTML = html;
}

function deleteUser(id, name) {
    confirmDialog('Delete User?', `"${name}" will be removed from the system.`, async () => {
        const res = await api({action:'delete_user', user_id: id});
        if (res.ok) { loadUsers(); loadDashboardStats(); toast('User deleted.'); }
        else toast('Error deleting user.', 'error');
    });
}

function esc(str) {
    if (str === null || str === undefined) return '';
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

loadDashboardStats();
</script>
</body>
</html>