
<<?php

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$pesan = $_GET['pesan'] ?? "";

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>RestoKu - Manajemen Restoran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #252b42;
        }

        .main-title {
            color: #252b42;
            font-weight: bold;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table thead {
            background: #252b42;
            color: white;
        }

        .table th {
            padding: 15px;
        }

        .table td {
            padding: 13px;
        }

        .btn {
            border-radius: 7px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">
            RestoKu
        </a>

        <span class="text-white">
            Manajemen Menu & Stok Restoran
        </span>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="main-title">Daftar Menu Restoran</h2>
            <p class="text-muted mb-0">
                Kelola data menu dan ketersediaan stok.
            </p>
        </div>

        <a href="index.php?action=create" class="btn btn-primary">
            + Tambah Menu
        </a>

    </div>

    <?php if ($pesan == "tambah"): ?>
        <div class="alert alert-success">Menu berhasil ditambahkan!</div>
    <?php elseif ($pesan == "edit"): ?>
        <div class="alert alert-success">Menu berhasil diperbarui!</div>
    <?php elseif ($pesan == "hapus"): ?>
        <div class="alert alert-success">Menu berhasil dihapus!</div>
    <?php elseif ($pesan == "tidak_ditemukan"): ?>
        <div class="alert alert-warning">Menu tidak ditemukan.</div>
    <?php endif; ?>

    <!-- FILTER -->

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" class="d-flex gap-2 align-items-center">

                <label class="fw-bold">Kategori:</label>

                <select name="kategori" class="form-select" style="max-width:200px;">

                    <option value="">Semua Kategori</option>

                    <option value="Makanan"
                        <?= $kategori == "Makanan" ? "selected" : "" ?>>
                        Makanan
                    </option>

                    <option value="Minuman"
                        <?= $kategori == "Minuman" ? "selected" : "" ?>>
                        Minuman
                    </option>

                </select>

                <button class="btn btn-dark">Filter</button>

                <a href="index.php" class="btn btn-secondary">Reset</a>

            </form>

        </div>
    </div>

    <!-- TABEL -->

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Atur Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($menus) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($menus as $menu): ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= e($menu['nama_menu']) ?>
                                </td>

                                <td class="text-center">

                                    <span class="badge bg-info text-dark">
                                        <?= e($menu['kategori']) ?>
                                    </span>

                                </td>

                                <td>
                                    Rp <?= number_format($menu['harga'], 0, ',', '.') ?>
                                </td>

                                <td class="text-center">

                                    <?php if ($menu['stok'] == 0): ?>

                                        <span class="badge bg-danger">Habis</span>

                                    <?php else: ?>

                                        <span class="badge bg-success">
                                            <?= e($menu['stok']) ?>
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        <form method="POST" action="index.php?action=stok">

                                            <input type="hidden" name="id" value="<?= e($menu['id']) ?>">
                                            <input type="hidden" name="aksi" value="tambah">

                                            <button class="btn btn-success btn-sm">
                                                +
                                            </button>

                                        </form>

                                        <form method="POST" action="index.php?action=stok">

                                            <input type="hidden" name="id" value="<?= e($menu['id']) ?>">
                                            <input type="hidden" name="aksi" value="kurang">

                                            <button class="btn btn-danger btn-sm"
                                                <?= $menu['stok'] == 0 ? 'disabled' : '' ?>>
                                                -
                                            </button>

                                        </form>

                                    </div>

                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="index.php?action=edit&id=<?= e($menu['id']) ?>"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="index.php?action=delete"
                                              onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                            <input type="hidden" name="id" value="<?= e($menu['id']) ?>">

                                            <button class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Data menu belum tersedia.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<footer class="text-center text-muted py-4">
    &copy; 2026 RestoKu - Manajemen Restoran
</footer>

</body>
</html>