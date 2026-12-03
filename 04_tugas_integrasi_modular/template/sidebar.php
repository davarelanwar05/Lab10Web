<?php $activeModule = $activeModule ?? ""; ?>
<nav>
    <a href="<?= e(url('home/index')) ?>" class="<?= $activeModule === 'home' ? 'active' : '' ?>">Home</a>
    <a href="<?= e(url('profil/index')) ?>" class="<?= $activeModule === 'profil' ? 'active' : '' ?>">Profil</a>
    <a href="<?= e(url('kontak/index')) ?>" class="<?= $activeModule === 'kontak' ? 'active' : '' ?>">Kontak</a>
    <a href="<?= e(url('artikel/index')) ?>" class="<?= $activeModule === 'artikel' ? 'active' : '' ?>">Daftar Artikel</a>
    <?php if (isLoggedIn()): ?>
        <a href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a>
    <?php endif; ?>
    <a href="<?= e(url('user/index')) ?>" class="<?= $activeModule === 'user' ? 'active' : '' ?>">Data User</a>
    <?php if (isLoggedIn()): ?>
        <a href="<?= e(url('auth/logout')) ?>">Logout (<?= e($_SESSION['user_login']) ?>)</a>
    <?php else: ?>
        <a href="<?= e(url('auth/login')) ?>" class="<?= $activeModule === 'auth' ? 'active' : '' ?>">Login</a>
    <?php endif; ?>
</nav>
