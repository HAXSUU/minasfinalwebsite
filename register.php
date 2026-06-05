<?php
include("config.php");

$success = '';
$error   = '';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    if (strlen($username) < 3) {
        $error = "Username must be at least 3 characters.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if username already exists
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = "That username is already taken. Please choose another.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $role = "user";
            $ins = mysqli_prepare($conn, "INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, "sss", $username, $password_hash, $role);
            if (mysqli_stmt_execute($ins)) {
                $success = "Account created! You can now log in.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Westlife — Register</title>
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

/* LEFT PANEL */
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

.gold-line{
    width:60px; height:2px;
    background:linear-gradient(to right, #e8b84b, #f5d07a);
    margin:20px auto;
    animation:fadeUp 1.2s ease;
}

.brand-tagline{
    font-size:15px;
    color:rgba(255,255,255,0.5);
    letter-spacing:3px;
    text-transform:uppercase;
    animation:fadeUp 1.4s ease;
}

.brand-quote{
    font-size:17px;
    color:rgba(255,255,255,0.4);
    font-style:italic;
    line-height:1.9;
    max-width:380px;
    margin-top:24px;
    animation:fadeUp 1.6s ease;
}

/* RIGHT PANEL */
.right-panel{
    width:480px;
    min-width:480px;
    background:#0f1c2e;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:60px 48px;
    position:relative;
    overflow-y:auto;
}

.register-header{
    margin-bottom:36px;
}

.register-header h2{
    font-family:'DM Serif Display', serif;
    font-size:34px;
    color:white;
    margin-bottom:8px;
}

.register-header p{
    font-size:14px;
    color:rgba(255,255,255,0.4);
}

/* FORM */
.form-group{ margin-bottom:18px; }

.form-group label{
    display:block;
    font-size:11.5px;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:1.2px;
    color:rgba(255,255,255,0.45);
    margin-bottom:8px;
}

.input-wrap{
    position:relative;
    display:flex;
    align-items:center;
}

.input-wrap i.icon{
    position:absolute;
    left:16px;
    color:rgba(255,255,255,0.22);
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

.input-wrap input::placeholder{ color:rgba(255,255,255,0.2); }

.input-wrap input:focus{
    border-color:rgba(232,184,75,0.6);
    background:rgba(232,184,75,0.05);
    box-shadow:0 0 0 3px rgba(232,184,75,0.1);
}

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

/* PASSWORD STRENGTH */
.strength-bar{
    display:flex;
    gap:4px;
    margin-top:8px;
}
.strength-bar span{
    flex:1;
    height:3px;
    border-radius:2px;
    background:rgba(255,255,255,0.08);
    transition:0.3s;
}
.strength-label{
    font-size:11px;
    color:rgba(255,255,255,0.3);
    margin-top:5px;
    transition:0.3s;
}

/* ALERTS */
.alert{
    display:flex;
    align-items:center;
    gap:10px;
    border-radius:8px;
    padding:12px 16px;
    margin-bottom:22px;
    font-size:13px;
}
.alert.error{
    background:rgba(224,82,82,0.12);
    border:1px solid rgba(224,82,82,0.3);
    color:#ff9090;
}
.alert.success{
    background:rgba(39,174,96,0.12);
    border:1px solid rgba(39,174,96,0.3);
    color:#6ee09a;
}

/* BUTTON */
.register-btn{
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
    margin-top:6px;
    box-shadow:0 4px 20px rgba(232,184,75,0.3);
}
.register-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 28px rgba(232,184,75,0.45);
}
.register-btn:active{ transform:translateY(0); }

/* DIVIDER */
.divider{
    display:flex;
    align-items:center;
    gap:14px;
    margin:26px 0 20px;
}
.divider span{ font-size:12px; color:rgba(255,255,255,0.2); white-space:nowrap; }
.divider::before,.divider::after{ content:''; flex:1; height:1px; background:rgba(255,255,255,0.08); }

/* LOGIN LINK */
.login-link{
    display:block;
    text-align:center;
    font-size:14px;
    color:rgba(255,255,255,0.35);
    text-decoration:none;
    transition:0.2s;
}
.login-link span{ color:#e8b84b; font-weight:600; }
.login-link:hover span{ text-decoration:underline; }

.panel-footer{
    position:absolute;
    bottom:24px;
    left:48px; right:48px;
    text-align:center;
    font-size:12px;
    color:rgba(255,255,255,0.12);
}

/* ANIMATIONS */
@keyframes fadeUp{
    from{ opacity:0; transform:translateY(30px); }
    to{   opacity:1; transform:translateY(0); }
}

.right-panel > *{ animation:fadeUp 0.7s ease both; }
.register-header{ animation-delay:0.1s; }
.form-group:nth-child(1){ animation-delay:0.15s; }
.form-group:nth-child(2){ animation-delay:0.2s; }
.form-group:nth-child(3){ animation-delay:0.25s; }
.register-btn{ animation-delay:0.3s; }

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
    <div class="brand-quote">"Join millions of fans and be part of the Westlife family."</div>
</div>

<!-- RIGHT PANEL -->
<div class="right-panel">

    <div class="register-header">
        <h2>Create account</h2>
        <p>Join the Westlife fan community</p>
    </div>

    <?php if($error): ?>
    <div class="alert error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if($success): ?>
    <div class="alert success"><i class="fas fa-circle-check"></i> <?= htmlspecialchars($success) ?>
        <a href="login.php" style="color:#6ee09a;font-weight:700;margin-left:6px;">Login →</a>
    </div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fas fa-user icon"></i>
                <input
                    type="text"
                    name="username"
                    placeholder="Choose a username"
                    value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                    required autocomplete="username"
                    minlength="3">
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock icon"></i>
                <input
                    type="password"
                    name="password"
                    id="pw1"
                    placeholder="Create a password"
                    required
                    minlength="6"
                    oninput="checkStrength(this.value)">
                <button type="button" class="toggle-pw" onclick="togglePw('pw1','icon1')">
                    <i class="fas fa-eye" id="icon1"></i>
                </button>
            </div>
            <div class="strength-bar">
                <span id="s1"></span><span id="s2"></span><span id="s3"></span><span id="s4"></span>
            </div>
            <div class="strength-label" id="strength-label"></div>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock icon"></i>
                <input
                    type="password"
                    name="confirm"
                    id="pw2"
                    placeholder="Repeat your password"
                    required>
                <button type="button" class="toggle-pw" onclick="togglePw('pw2','icon2')">
                    <i class="fas fa-eye" id="icon2"></i>
                </button>
            </div>
        </div>

        <button type="submit" name="register" class="register-btn">
            <i class="fas fa-user-plus" style="margin-right:8px;"></i> Create Account
        </button>

    </form>

    <div class="divider"><span>or</span></div>

    <a href="login.php" class="login-link">Already have an account? <span>Sign in</span></a>

    <div class="panel-footer">© 2026 Westlife Website</div>

</div>

<script>
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}

function checkStrength(pw) {
    const bars   = [document.getElementById('s1'),document.getElementById('s2'),document.getElementById('s3'),document.getElementById('s4')];
    const label  = document.getElementById('strength-label');
    const colors = ['#e05252','#e8a74b','#e8d44b','#4be87a'];
    const labels = ['Weak','Fair','Good','Strong'];

    let score = 0;
    if (pw.length >= 6)  score++;
    if (pw.length >= 10) score++;
    if (/[A-Z]/.test(pw) && /[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;

    bars.forEach((b,i) => {
        b.style.background = i < score ? colors[score-1] : 'rgba(255,255,255,0.08)';
    });
    label.textContent  = pw.length ? labels[score-1] || '' : '';
    label.style.color  = pw.length ? colors[score-1] : 'rgba(255,255,255,0.3)';
}
</script>

</body>
</html>