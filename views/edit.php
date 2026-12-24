<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Menu - RestoKu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow border-0 mx-auto" style="max-width:600px;">

        <div class="card-header bg-warning p-3">
            <h4 class="mb-0">Edit Data Menu</h4>
        </div>

        <div class="card-body p-4">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Menu</label>

                    <input type="text" name="nama_menu"
                           class="form-control" maxlength="100"
                           required
                           value="<?= htmlspecialchars($_POST['nama_menu'] ?? $menu['nama_menu'], ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <?php $kategoriForm = $_POST['kategori'] ?? $menu['kategori']; ?>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori" class="form-select" required>

                        <option value="Makanan"
                            <?= $kategoriForm == 'Makanan' ? 'selected' : '' ?>>
                            Makanan
                        </option>

                        <option value="Minuman"
                            <?= $kategoriForm == 'Minuman' ? 'selected' : '' ?>>
                            Minuman
                        </option>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>

                    <input type="number" name="harga"
                           class="form-control" min="0" required
                           value="<?= htmlspecialchars((string)($_POST['harga'] ?? $menu['harga']), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="mb-4">
                    <label class="form-label">Jumlah Stok</label>

                    <input type="number" name="stok"
                           class="form-control" min="0" required
                           value="<?= htmlspecialchars((string)($_POST['stok'] ?? $menu['stok']), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <button class="btn btn-warning">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>