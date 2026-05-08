<?php
// TAMBAH BERITA
if (isset($_POST['tambah'])) {
    $title   = $_POST['title'];
    $content = $_POST['content'];
    $author  = $_SESSION['username'];
    $date    = date('Y-m-d');

    // upload gambar
    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        
        // dari modul18/pages ke modul17/upload
        $upload_dir = dirname(__DIR__, 2) . '/modul17/upload/'; // Naik 2 level ke modul18, lalu ke modul17/upload
        
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO news (title, content, author, image, date) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssss", $title, $content, $author, $image, $date);
    mysqli_stmt_execute($stmt);
    
    header("Location: index.php?page=berita");
    exit;
}

// EDIT BERITA
if (isset($_POST['edit'])) {
    $id      = $_POST['id'];
    $title   = $_POST['title'];
    $content = $_POST['content'];

    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        $upload_dir = dirname(__DIR__, 2) . '/modul17/upload/';
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
        
        $stmt = mysqli_prepare($conn, "UPDATE news SET title=?, content=?, image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $title, $content, $image, $id);
        mysqli_stmt_execute($stmt);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE news SET title=?, content=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $title, $content, $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: index.php?page=berita");
    exit;
}

// HAPUS BERITA
if (isset($_GET['delete_berita']) && $_SESSION['level'] == 'admin') {
    $id = $_GET['delete_berita'];
    $stmt = mysqli_prepare($conn, "DELETE FROM news WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?page=berita");
    exit;
}

$berita = mysqli_query($conn, "SELECT * FROM news ORDER BY date DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Manajemen Berita</h4>
    <?php if ($_SESSION['level'] == 'admin'): ?>
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Tambah Berita</button>
    <?php endif; ?>
</div>

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Author</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($berita)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <?php if ($row['image'] && file_exists(dirname(__DIR__, 2) . '/modul17/upload/' . $row['image'])): ?>
                    <img src="../../../modul17/upload/<?= $row['image'] ?>" width="80" class="rounded border">
                <?php else: ?>
                    <img src="../../../modul17/upload/default.jpg" width="80" class="rounded border" alt="No Image">
                <?php endif; ?>
             </td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td><?= $row['date'] ?></td>
            <td>
                <button class="btn btn-info btn-sm text-white" data-bs-toggle="modal"
                    data-bs-target="#modalDetail"
                    data-title="<?= htmlspecialchars($row['title']) ?>"
                    data-content="<?= htmlspecialchars($row['content']) ?>"
                    data-author="<?= htmlspecialchars($row['author']) ?>"
                    data-date="<?= $row['date'] ?>"
                    data-image="<?= $row['image'] ?>">Detail</button>

                <?php if ($_SESSION['level'] == 'admin'): ?>
                <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEdit"
                    data-id="<?= $row['id'] ?>"
                    data-title="<?= htmlspecialchars($row['title']) ?>"
                    data-content="<?= htmlspecialchars($row['content']) ?>">Edit</button>
                <a href="index.php?page=berita&delete_berita=<?= $row['id'] ?>"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus berita ini?')">Hapus</a>
                <?php endif; ?>
             </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <img id="detailImage" src="" width="100%" class="rounded mb-3" onerror="this.src='../../../modul17/upload/default.jpg'">
                <p id="detailContent"></p>
                <small class="text-muted">By <span id="detailAuthor"></span> | <span id="detailDate"></span></small>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Konten</label>
                        <textarea name="content" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="tambah" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="title" id="editTitle" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Konten</label>
                        <textarea name="content" id="editContent" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar Baru <small>(kosongkan jika tidak diubah)</small></label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('modalDetail').addEventListener('show.bs.modal', function(e) {
    let btn = e.relatedTarget;
    document.getElementById('detailTitle').innerText   = btn.getAttribute('data-title');
    document.getElementById('detailContent').innerText = btn.getAttribute('data-content');
    document.getElementById('detailAuthor').innerText  = btn.getAttribute('data-author');
    document.getElementById('detailDate').innerText    = btn.getAttribute('data-date');
    
    let imageName = btn.getAttribute('data-image');
    let imagePath = '../../../modul17/upload/' + imageName;
    document.getElementById('detailImage').src = imagePath;
});

document.getElementById('modalEdit').addEventListener('show.bs.modal', function(e) {
    let btn = e.relatedTarget;
    document.getElementById('editId').value      = btn.getAttribute('data-id');
    document.getElementById('editTitle').value   = btn.getAttribute('data-title');
    document.getElementById('editContent').value = btn.getAttribute('data-content');
});
</script>