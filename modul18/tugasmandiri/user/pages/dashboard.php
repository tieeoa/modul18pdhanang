<h4>Dashboard</h4>
<p>Selamat datang, <strong><?= $_SESSION['username'] ?></strong>! 
Level kamu: <span class="badge bg-primary"><?= $_SESSION['level'] ?></span></p>

<?php
$total_user   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
$total_berita = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM news"));
?>

<div class="row mt-3">
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5>Total User</h5>
                <h2><?= $total_user ?></h2>
            </div>
        </div>
    </div>
    <?php endif; ?>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5>Total Berita</h5>
                <h2><?= $total_berita ?></h2>
            </div>
        </div>
    </div>
</div>