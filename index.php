<?php session_start();
  require_once("configs/db_config.php");
  require_once("configs/app_config.php");

  if(isset($_POST["btnSignIn"])){

     $username = trim($_POST["txtUsername"]);
     $password = trim($_POST["txtPassword"]);

     $username_safe = $db->real_escape_string($username);

     $result = $db->query("
        SELECT
            u.id,
            u.full_name,
            u.password,
            u.email,
            u.photo,
            u.mobilenumber,
            u.role_id,
            r.name AS role
        FROM user u
        INNER JOIN roles r ON r.id = u.role_id
        WHERE u.name = '$username_safe'
        AND u.inactive = 0
     ");

     $user = $result ? $result->fetch_object() : null;

     $authenticated = false;

     if ($user) {

        $stored_password = (string) $user->password;
        $is_hashed = (strlen($stored_password) >= 60 && preg_match('/^\$2[ayb]\$/', $stored_password));

        if ($is_hashed) {

            $authenticated = password_verify($password, $stored_password);

        } else {

            // Legacy plain-text password support: verify, then upgrade to a proper hash
            $authenticated = hash_equals($stored_password, $password);

            if ($authenticated) {
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $db->query("UPDATE user SET password = '" . $db->real_escape_string($new_hash) . "' WHERE id = " . (int) $user->id);
            }
        }
     }

     if ($authenticated) {

        $_SESSION["uid"] = $user->id;
        $_SESSION["uname"] = $user->full_name;
        $_SESSION["uphoto"] = $user->photo;
        $_SESSION["email"] = $user->email;
        $_SESSION["mobile"] = $user->mobilenumber;
        $_SESSION["role_id"] = $user->role_id;
        $_SESSION["urole"] = $user->role;

        // Role-based landing page
        $role_routes = [
            "admin"   => "home",
            "maneger" => "Manager",
            "manager" => "Manager",
            "supplier" => "home",
        ];

        $role_key = strtolower($user->role);
        $landing = $role_routes[$role_key] ?? "home";

        header("location:$base_url/$landing");
        exit;

     } else {
        $error = "Incorrect username or password";
     }

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>NS Sports International | Sign In</title>

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="asset/plugins/fontawesome-free/css/all.min.css">

  <style>
    :root{
      --ns-primary:#0b3d91;
      --ns-primary-dark:#082a66;
      --ns-accent:#e63946;
      --ns-text:#1f2937;
      --ns-text-muted:#6b7280;
      --ns-border:#e5e7eb;
      --ns-bg:#f4f6fa;
    }
    *{box-sizing:border-box;}
    html,body{height:100%;}
    body{
      margin:0;
      font-family:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;
      background:var(--ns-bg);
      color:var(--ns-text);
    }
    .auth-shell{
      min-height:100vh;
      display:flex;
    }

    /* Left brand panel */
    .auth-brand{
      position:relative;
      flex:1 1 50%;
      display:flex;
      flex-direction:column;
      justify-content:space-between;
      padding:56px 56px;
      color:#fff;
      background:linear-gradient(160deg, var(--ns-primary) 0%, var(--ns-primary-dark) 65%, #061b40 100%);
      overflow:hidden;
    }
    .auth-brand::before{
      content:"";
      position:absolute;
      inset:0;
      background:
        radial-gradient(circle at 15% 20%, rgba(230,57,70,0.28) 0, transparent 45%),
        radial-gradient(circle at 85% 85%, rgba(255,255,255,0.08) 0, transparent 40%);
      pointer-events:none;
    }
    .auth-brand-top, .auth-brand-bottom{ position:relative; z-index:1; }
    .auth-brand-logo{
      display:flex;
      align-items:center;
      gap:12px;
      font-weight:800;
      font-size:20px;
      letter-spacing:.3px;
    }
    .auth-brand-logo img{
      width:42px;
      height:42px;
      border-radius:10px;
      background:#fff;
      padding:5px;
      object-fit:contain;
    }
    .auth-brand-headline{
      margin-top:64px;
      max-width:420px;
    }
    .auth-brand-headline h1{
      font-size:34px;
      line-height:1.25;
      font-weight:800;
      margin:0 0 16px;
    }
    .auth-brand-headline p{
      font-size:15px;
      line-height:1.6;
      color:rgba(255,255,255,0.78);
      margin:0;
    }
    .auth-brand-stats{
      display:flex;
      gap:32px;
      margin-top:40px;
    }
    .auth-brand-stats div b{
      display:block;
      font-size:22px;
      font-weight:800;
    }
    .auth-brand-stats div span{
      font-size:13px;
      color:rgba(255,255,255,0.65);
    }
    .auth-brand-bottom{
      font-size:13px;
      color:rgba(255,255,255,0.55);
    }

    /* Right form panel */
    .auth-form-panel{
      flex:1 1 50%;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      background:#fff;
    }
    .auth-card{
      width:100%;
      max-width:380px;
    }
    .auth-card h2{
      font-size:24px;
      font-weight:800;
      margin:0 0 6px;
      color:var(--ns-text);
    }
    .auth-card .auth-subtitle{
      font-size:14px;
      color:var(--ns-text-muted);
      margin:0 0 28px;
    }
    .auth-error{
      display:<?php echo isset($error) && $error ? 'flex' : 'none'; ?>;
      align-items:center;
      gap:10px;
      background:#fef2f2;
      border:1px solid #fecaca;
      color:#b91c1c;
      font-size:13.5px;
      font-weight:600;
      padding:11px 14px;
      border-radius:8px;
      margin-bottom:20px;
    }
    .auth-field{ margin-bottom:18px; }
    .auth-field label{
      display:block;
      font-size:13px;
      font-weight:600;
      color:var(--ns-text);
      margin-bottom:6px;
    }
    .auth-input-wrap{
      position:relative;
      display:flex;
      align-items:center;
    }
    .auth-input-wrap i{
      position:absolute;
      left:14px;
      color:var(--ns-text-muted);
      font-size:14px;
    }
    .auth-input-wrap input{
      width:100%;
      padding:12px 14px 12px 40px;
      font-size:14.5px;
      border:1.5px solid var(--ns-border);
      border-radius:9px;
      outline:none;
      transition:border-color .15s ease, box-shadow .15s ease;
      font-family:inherit;
      color:var(--ns-text);
    }
    .auth-input-wrap input:focus{
      border-color:var(--ns-primary);
      box-shadow:0 0 0 3px rgba(11,61,145,0.12);
    }
    .auth-input-wrap .toggle-pass{
      position:absolute;
      right:14px;
      left:auto;
      cursor:pointer;
      color:var(--ns-text-muted);
      background:none;
      border:none;
      padding:0;
      font-size:14px;
    }
    .auth-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:24px;
      font-size:13.5px;
    }
    .auth-remember{
      display:flex;
      align-items:center;
      gap:8px;
      color:var(--ns-text-muted);
      cursor:pointer;
      user-select:none;
    }
    .auth-remember input{ accent-color:var(--ns-primary); width:15px; height:15px; cursor:pointer; }
    .auth-row a{
      color:var(--ns-primary);
      text-decoration:none;
      font-weight:600;
    }
    .auth-row a:hover{ text-decoration:underline; }
    .auth-submit{
      width:100%;
      padding:12.5px 14px;
      background:var(--ns-primary);
      color:#fff;
      border:none;
      border-radius:9px;
      font-size:15px;
      font-weight:700;
      cursor:pointer;
      transition:background .15s ease, transform .05s ease;
    }
    .auth-submit:hover{ background:var(--ns-primary-dark); }
    .auth-submit:active{ transform:translateY(1px); }

    @media (max-width: 900px){
      .auth-brand{ display:none; }
      .auth-form-panel{ flex:1 1 100%; }
    }
  </style>
</head>
<body class="auth-page">
<div class="auth-shell">

  <!-- Brand panel -->
  <div class="auth-brand">
    <div class="auth-brand-top">
      <div class="auth-brand-logo">
        <img src="assets/images/icon/logo.png" alt="NS Sports International">
        <span>NS SPORTS INTERNATIONAL
        
        
        </span>
      </div>
      <div class="auth-brand-headline">
        <h1>NS SPORTS INTERNATIONAL.</h1>
        <p>Orders, inventory, customers and suppliers &mdash; the NS Sports International admin dashboard keeps everything organized and under control.</p>
      </div>
      <div class="auth-brand-stats">
        <div><b>360°</b><span>Business visibility</span></div>
        <div><b>Real-time</b><span>Order tracking</span></div>
        <div><b>Secure</b><span>Role-based access</span></div>
      </div>
    </div>
    <div class="auth-brand-bottom">
      &copy; <?php echo date("Y"); ?> NS Sports International. All rights reserved.
    </div>
  </div>

  <!-- Form panel -->
  <div class="auth-form-panel">
    <div class="auth-card">
      <h2>Welcome back</h2>
      <p class="auth-subtitle">Sign in to access your admin dashboard.</p>

      <div class="auth-error">
        <i class="fas fa-circle-exclamation"></i>
        <span><?php echo isset($error) ? htmlspecialchars($error) : ""; ?></span>
      </div>

      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" autocomplete="off">
        <div class="auth-field">
          <label for="txtUsername">Username</label>
          <div class="auth-input-wrap">
            <i class="fas fa-user"></i>
            <input type="text" name="txtUsername" id="txtUsername" placeholder="nahid" required>
          </div>
        </div>

        <div class="auth-field">
          <label for="txtPassword">Password</label>
          <div class="auth-input-wrap">
            <i class="fas fa-lock"></i>
            <input type="password" name="txtPassword" id="txtPassword" placeholder="The password is 123456" required>
            <button type="button" class="toggle-pass" id="togglePass" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="auth-row">
          <label class="auth-remember">
            <input type="checkbox" id="chkRemember">
            Remember me
          </label>
          <a href="forgot-password.html">Forgot password?</a>
        </div>

        <button type="submit" name="btnSignIn" class="auth-submit">Sign In</button>
      </form>
    </div>
  </div>

</div>

<script>
(function () {
  var userInput = document.getElementById('txtUsername');
  var passInput = document.getElementById('txtPassword');
  var chkRemember = document.getElementById('chkRemember');
  var togglePass = document.getElementById('togglePass');

  function remember() {
    if (chkRemember.checked) {
      localStorage.username = userInput.value.trim();
      localStorage.pass = passInput.value.trim();
      localStorage.chkbox = '1';
    } else {
      localStorage.username = '';
      localStorage.pass = '';
      localStorage.chkbox = '';
    }
  }

  function rememberStatus() {
    if (localStorage.chkbox && localStorage.chkbox !== '') {
      chkRemember.checked = true;
      userInput.value = localStorage.username || '';
      passInput.value = localStorage.pass || '';
    } else {
      chkRemember.checked = false;
      userInput.value = '';
      passInput.value = '';
    }
  }

  userInput.addEventListener('input', remember);
  passInput.addEventListener('input', remember);
  chkRemember.addEventListener('click', remember);

  togglePass.addEventListener('click', function () {
    var isPassword = passInput.type === 'password';
    passInput.type = isPassword ? 'text' : 'password';
    togglePass.innerHTML = isPassword
      ? '<i class="fas fa-eye-slash"></i>'
      : '<i class="fas fa-eye"></i>';
  });

  rememberStatus();
})();
</script>
</body>
</html>
