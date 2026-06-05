<?php
session_start();
include("config.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];
            if ($user['role'] === 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife — Login</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{ margin:0; padding:0; box-sizing:border-box; }

body{
    font-family:'DM Sans', sans-serif;
    min-height:100vh;
    display:flex;
    background:#0a1628;
    overflow:hidden;
}

/* ===== LEFT PANEL ===== */
.left-panel{
    flex:1;
    background:
        linear-gradient(rgba(10,22,40,0.65), rgba(10,22,40,0.65)),
        url('https://lh3.googleusercontent.com/GfL1-S_nOTqa6MvQQckMlBfdL3kAcrnUeJ_POXaVVjWMzAjrar3I1B-kvFDSil5tff1bbG3DCZfUXRUj=w2880-h1200-p-l90-rj');
    background-size:cover;
    background-position:center;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:60px 40px;
    position:relative;
}

.left-panel::after{
    content:'';
    position:absolute;
    right:0; top:0; bottom:0;
    width:1px;
    background:linear-gradient(to bottom, transparent, rgba(232,184,75,0.4), transparent);
}

.brand-logo{
    font-family:'DM Serif Display', serif;
    font-size:60px;
    letter-spacing:12px;
    color:white;
    margin-bottom:16px;
    animation:fadeUp 1s ease;
}

.brand-tagline{
    font-size:16px;
    color:rgba(255,255,255,0.55);
    letter-spacing:3px;
    text-transform:uppercase;
    animation:fadeUp 1.2s ease;
}

.gold-line{
    width:60px;
    height:2px;
    background:linear-gradient(to right, #e8b84b, #f5d07a);
    margin:24px auto;
    animation:fadeUp 1.4s ease;
}

.brand-quote{
    font-size:18px;
    color:rgba(255,255,255,0.45);
    font-style:italic;
    line-height:1.8;
    max-width:380px;
    animation:fadeUp 1.6s ease;
}

/* ===== RIGHT PANEL ===== */
.right-panel{
    width:480px;
    min-width:480px;
    background:#0f1c2e;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px 48px;
    position:relative;
}

.login-header{
    margin-bottom:40px;
}

.login-header h2{
    font-family:'DM Serif Display', serif;
    font-size:34px;
    color:white;
    margin-bottom:8px;
}

.login-header p{
    font-size:14px;
    color:rgba(255,255,255,0.4);
}

/* ===== FORM ===== */
.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:1.2px;
    color:rgba(255,255,255,0.5);
    margin-bottom:8px;
}

.input-wrap{
    position:relative;
    display:flex;
    align-items:center;
}

.input-wrap i{
    position:absolute;
    left:16px;
    color:rgba(255,255,255,0.25);
    font-size:14px;
    pointer-events:none;
}

.input-wrap input{
    width:100%;
    padding:14px 16px 14px 44px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.1);
    border-radius:10px;
    font-family:'DM Sans', sans-serif;
    font-size:14px;
    color:white;
    transition:0.3s;
    outline:none;
}

.input-wrap input::placeholder{
    color:rgba(255,255,255,0.2);
}

.input-wrap input:focus{
    border-color:rgba(232,184,75,0.6);
    background:rgba(232,184,75,0.05);
    box-shadow:0 0 0 3px rgba(232,184,75,0.1);
}

/* toggle password */
.toggle-pw{
    position:absolute;
    right:14px;
    background:none;
    border:none;
    color:rgba(255,255,255,0.25);
    cursor:pointer;
    font-size:14px;
    transition:0.2s;
    padding:4px;
}
.toggle-pw:hover{ color:rgba(255,255,255,0.6); }

/* ===== ERROR ===== */
.error-box{
    display:flex;
    align-items:center;
    gap:10px;
    background:rgba(224,82,82,0.12);
    border:1px solid rgba(224,82,82,0.3);
    border-radius:8px;
    padding:12px 16px;
    margin-bottom:22px;
    font-size:13px;
    color:#ff9090;
}

/* ===== BUTTON ===== */
.login-btn{
    width:100%;
    padding:15px;
    background:linear-gradient(135deg, #e8b84b, #c49a2e);
    color:#0a1628;
    border:none;
    border-radius:10px;
    font-family:'DM Sans', sans-serif;
    font-size:15px;
    font-weight:700;
    letter-spacing:0.5px;
    cursor:pointer;
    transition:0.3s;
    margin-top:8px;
    box-shadow:0 4px 20px rgba(232,184,75,0.3);
}

.login-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 28px rgba(232,184,75,0.45);
}

.login-btn:active{ transform:translateY(0); }

/* ===== DIVIDER ===== */
.divider{
    display:flex;
    align-items:center;
    gap:14px;
    margin:28px 0 22px;
}

.divider span{
    font-size:12px;
    color:rgba(255,255,255,0.2);
    white-space:nowrap;
}

.divider::before,.divider::after{
    content:'';
    flex:1;
    height:1px;
    background:rgba(255,255,255,0.08);
}

/* ===== REGISTER LINK ===== */
.register-link{
    display:block;
    text-align:center;
    font-size:14px;
    color:rgba(255,255,255,0.35);
    text-decoration:none;
    transition:0.2s;
}

.register-link span{
    color:#e8b84b;
    font-weight:600;
}

.register-link:hover span{ text-decoration:underline; }

/* ===== FOOTER ===== */
.panel-footer{
    position:absolute;
    bottom:28px;
    left:48px;
    right:48px;
    text-align:center;
    font-size:12px;
    color:rgba(255,255,255,0.15);
}

/* ===== ANIMATIONS ===== */
@keyframes fadeUp{
    from{ opacity:0; transform:translateY(30px); }
    to{   opacity:1; transform:translateY(0); }
}

.right-panel > *{ animation:fadeUp 0.7s ease both; }
.login-header{ animation-delay:0.1s; }
.error-box{ animation-delay:0.15s; }
.form-group:nth-child(1){ animation-delay:0.2s; }
.form-group:nth-child(2){ animation-delay:0.25s; }
.login-btn{ animation-delay:0.3s; }
.divider{ animation-delay:0.35s; }
.register-link{ animation-delay:0.4s; }

/* ===== MOBILE ===== */
@media(max-width:768px){
    .left-panel{ display:none; }
    .right-panel{ width:100%; min-width:unset; padding:40px 28px; }
}
</style>
</head>
<body>

<!-- LEFT PANEL -->
<div class="left-panel">
    <div class="brand-logo">WESTLIFE</div>
    <div class="gold-line"></div>
    <div class="brand-tagline">Official Fan Website</div>
    <div class="brand-quote">"Music has the power to connect generations and inspire millions of fans worldwide."</div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">

    <div class="login-header">
        <h2>Welcome back</h2>
        <p>Sign in to your Westlife account</p>
    </div>

    <?php if(isset($error)): ?>
    <div class="error-box">
        <i class="fas fa-circle-exclamation"></i>
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fas fa-user"></i>
                <input
                    type="text"
                    name="username"
                    placeholder="Enter your username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                    required
                    autocomplete="username">
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input
                    type="password"
                    name="password"
                    id="password-input"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password">
                <button type="button" class="toggle-pw" onclick="togglePassword()" id="toggle-btn">
                    <i class="fas fa-eye" id="toggle-icon"></i>
                </button>
            </div>
        </div>

        <button type="submit" name="login" class="login-btn">
            <i class="fas fa-arrow-right-to-bracket" style="margin-right:8px;"></i> Sign In
        </button>

    </form>

    <div class="divider"><span>or</span></div>

    <a href="register.php" class="register-link">
        Don't have an account? <span>Create one</span>
    </a>

    <div class="panel-footer">© 2026 Westlife Website</div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('password-input');
    const icon  = document.getElementById('toggle-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>

</body>
</html>