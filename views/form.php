
<?php
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$isEdit = isset($menu) && $menu;
?>

<?php include __DIR__ . "/layout_top.php"; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <h3 class="mb-4">
            <?= $isEdit ? "Edit Menu" : "Tambah Menu" ?>
        </h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nama Menu</label>
                <input
                    type="text"
                    name="nama_menu"
                    class="form-control"
                    value="<?= e($menu['nama_menu'] ?? '') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Makanan"
                        <?= ($menu['kategori'] ?? '') === 'Makanan' ? 'selected' : '' ?>>
                        Makanan
                    </option>
                    <option value="Minuman"
                        <?= ($menu['kategori'] ?? '') === 'Minuman' ? 'selected' : '' ?>>
                        Minuman
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input
                    type="number"
                    name="harga"
                    class="form-control"
                    min="0"
                    value="<?= e($menu['harga'] ?? '') ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input
                    type="number"
                    name="stok"
                    class="form-control"
                    min="0"
                    value="<?= e($menu['stok'] ?? '') ?>"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

<?php include __DIR__ . "/layout_bottom.php"; ?>