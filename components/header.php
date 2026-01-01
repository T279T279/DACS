<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$fullName   = $isLoggedIn ? $_SESSION['fullname'] : '';
$userAvatar = ($isLoggedIn && !empty($_SESSION['user_avatar'])) 
              ? '/DACS/uploads/' . $_SESSION['user_avatar'] 
              : 'https://ui-avatars.com/api/?name=' . urlencode($fullName) . '&background=random';
?>


<?php
$isLoggedIn = isset($_SESSION['user_id']);
$fullName   = $isLoggedIn ? $_SESSION['fullname'] : '';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>

:root{
  --green:#0d6a33;
  --green-600:#0e7a3a;
  --orange:#ea7a16;
  --text:#1e1e1e;
  --muted:#6b7280;
  --container:1200px;
}

/* Topbar */
.topbar{background:var(--green);color:#fff;font-size:14px;}
.topbar__inner{display:flex;align-items:center;justify-content:space-between;padding:6px 0;}
.topbar__social{display:flex;gap:10px;}
.topbar__links{list-style:none;display:flex;gap:16px;margin:0;padding:0;}
.topbar__links .lang a{font-size:16px;}

/* Header */
.header{background:#fff;border-bottom:1px solid #eee;}
.header__inner{display:flex;align-items:center;gap:24px;height:88px;}
.logo{font-weight:900;line-height:1;color:var(--green);text-transform:uppercase;}
.logo span{display:block;}
.nav ul{display:flex;gap:26px;list-style:none;margin:0;padding:0;align-items:center;}
.nav a{font-weight:600;}
.nav a:hover{color:var(--green);}
.caret{margin-left:6px;font-size:12px;color:var(--muted);}
.actions{margin-left:auto;display:flex;align-items:center;gap:12px;}
.btn{
  display:inline-flex;align-items:center;justify-content:center;
  padding:10px 18px;border-radius:999px;font-weight:700;
  white-space:nowrap;font-size:14px;border:none;cursor:pointer;
}
.btn-solid{background:var(--green);color:#fff;}
.btn-solid:hover{background:var(--green-600);}
.search{border:none;background:transparent;font-size:18px;cursor:pointer;}

/* Dropdown menu */
.nav ul li{position:relative;}
.has-dropdown .dropdown{
  position:absolute;top:100%;left:0;min-width:220px;background:var(--green);
  list-style:none;margin:0;padding:0;display:none;z-index:20;
}
.has-dropdown:hover .dropdown{display:block;}
.has-dropdown .dropdown li a{
  display:block;padding:10px 16px;color:#fff;font-weight:500;
  border-bottom:1px solid rgba(255,255,255,.25);white-space:nowrap;
}
.has-dropdown .dropdown li:last-child a{border-bottom:none;}
.has-dropdown .dropdown li a:hover{background:#0e7a3a;}

/* Account dropdown */
.account-menu{position:relative;}
.account-btn{cursor:pointer;}
.account-dropdown{
  position:absolute;top:110%;right:0;background:#fff;width:150px;
  border-radius:8px;list-style:none;padding:6px 0;box-shadow:0 4px 12px rgba(0,0,0,.15);
  display:none;z-index:999;
}
.account-menu.open .account-dropdown{display:block;}
.account-dropdown li a{
  display:block;padding:10px 16px;color:#333;font-size:14px;
}
.account-dropdown li a:hover{background:#f0f0f0;}
.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}
.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%; 
    object-fit: cover;  
    border: 2px solid var(--green); 
}
.user-name {
    font-weight: 600;
    color: var(--text);
    font-size: 14px;
}

@media (max-width: 640px) {
    .user-name { display: none; }
}
</style>

<!-- Top bar -->
<div class="topbar">
  <div class="container topbar__inner">
    <div class="topbar__social">
      <a href="https://x.com/"target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
      <a href="fhttps://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
      <a href="https://www.instagram.com" target="_blank"><i class="fa-brands fa-instagram-square"></i></a>
      <a href="https://www.linkedin.com" target="_blank"><i class="fa-brands fa-linkedin"></i></a>
      <a href="https://youtu.be/dQw4w9WgXcQ?si=F-h1c0J_qKSz5HvF" target="_blank"><i class="fa-brands fa-youtube"></i></a>
    </div>
  </div>
</div>

<!-- Header -->
<header class="header">
  <div class="container header__inner">

    <!-- LOGO (ĐÚNG TUYỆT ĐỐI) -->
    <a class="logo" href="/DACS/home/index.php">
      <span>KID'S<br>ANIMAL<br>ENCYCLOPEDIA</span>
    </a>

    <nav class="nav">
  <ul>
    <li><a href="/DACS/home/index.php">Về KAE</a></li>

    <li class="has-dropdown">
      <a href="/DACS/animals/group.php?id=2">Không xương sống</a><span class="caret">▾</span>
      <ul class="dropdown">
        <li><a href="/DACS/animals/category.php?id=6">Thân mềm</a></li>
        <li><a href="/DACS/animals/category.php?id=7">Chân khớp</a></li>
        <li><a href="/DACS/animals/category.php?id=8">Ruột khoang</a></li>
      </ul>
    </li>

    <li class="has-dropdown">
      <a href="/DACS/animals/group.php?id=1">Có xương sống</a><span class="caret">▾</span>
      <ul class="dropdown">
        <li><a href="/DACS/animals/category.php?id=1">Lớp Cá</a></li>
        <li><a href="/DACS/animals/category.php?id=2">Lớp Lưỡng cư</a></li>
        <li><a href="/DACS/animals/category.php?id=3">Lớp Bò sát</a></li>
        <li><a href="/DACS/animals/category.php?id=4">Lớp Chim</a></li>
        <li><a href="/DACS/animals/category.php?id=5">Lớp Thú</a></li>
      </ul>
    </li>

    <li><a href="/DACS/blog/blog.php">Blog</a></li>
    <li><a href="/DACS/redbook/redbook.php">Sách đỏ</a></li>
  </ul>
</nav>

    <div class="actions">
      <div class="account-menu">
    
    <?php if ($isLoggedIn): ?>
        <div class="user-info account-btn">
            <img src="<?php echo htmlspecialchars($userAvatar); ?>" alt="Avatar" class="user-avatar">
            </div>
    <?php else: ?>
        <button class="btn btn-solid account-btn">Tài khoản ▾</button>
    <?php endif; ?>

    <ul class="account-dropdown">
        <?php if (!$isLoggedIn): ?>
            <li><a href="/DACS/users/login.php">Đăng nhập</a></li>
            <li><a href="/DACS/users/login.php?mode=register">Đăng ký</a></li>
        <?php else: ?>
            <li><a href="/DACS/users/profile.php">Thông tin cá nhân</a></li>
            <li><a href="/DACS/users/logout.php">Đăng xuất</a></li>
        <?php endif; ?>
    </ul>
</div>

      <form action="/DACS/home/search.php" method="GET" class="search-form" style="display:flex; align-items:center;">
          <input type="text" name="q" placeholder="Tìm loài vật..." 
                 style="border:1px solid #ddd; padding:6px 12px; border-radius:20px; outline:none; font-size:14px;">
          <button type="submit" class="search" aria-label="Tìm kiếm" 
                  style="margin-left:-30px; background:none; border:none; cursor:pointer;">🔍</button>
      </form>
    </div>

  </div>
</header>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const accountMenu = document.querySelector(".account-menu");
    const accountBtn  = document.querySelector(".account-btn");

    if (accountBtn) {
        accountBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            accountMenu.classList.toggle("open");
        });
    }
    document.addEventListener("click", () => {
        accountMenu.classList.remove("open");
    });
});
</script>