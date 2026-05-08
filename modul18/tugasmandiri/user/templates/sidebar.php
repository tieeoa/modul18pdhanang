<div class="sidebar">
    <h4>Admin Panel</h4>
    <a href="index.php?page=dashboard" class="<?= $page=='dashboard' ? 'active' : '' ?>">Dashboard</a>
    <?php if ($_SESSION['level'] == 'admin'): ?>
        <a href="index.php?page=user" class="<?= $page=='user' ? 'active' : '' ?>">User</a>
    <?php endif; ?>
    <a href="index.php?page=berita" class="<?= $page=='berita' ? 'active' : '' ?>">Berita</a>
    <hr style="border-color:#3d5166">
    <a href="logout.php">Logout</a>
</div>