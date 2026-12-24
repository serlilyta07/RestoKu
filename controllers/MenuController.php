<?php

require_once __DIR__ . "/../models/MenuModel.php";

class MenuController {

    private $model;

    public function __construct($conn) {
        $this->model = new MenuModel($conn);
    }

    // Menampilkan semua menu
    public function index() {
        $kategori = $_GET['kategori'] ?? "";

        $menus = $this->model->getAllMenu($kategori);

        require __DIR__ . "/../views/index.php";
    }

    // Menambahkan menu
    public function create() {
        $error = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = trim($_POST["nama_menu"] ?? "");
            $kategori = $_POST["kategori"] ?? "";
            $harga = (int)($_POST["harga"] ?? 0);
            $stok = (int)($_POST["stok"] ?? 0);

            if (
                $nama == "" ||
                !in_array($kategori, ["Makanan", "Minuman"], true) ||
                $harga < 0 ||
                $stok < 0
            ) {
                $error = "Data menu belum lengkap atau tidak valid.";
            } else {
                $this->model->insertMenu(
                    $nama, $kategori, $harga, $stok
                );

                header("Location: index.php?pesan=tambah");
                exit;
            }
        }

        $menu = null;
        $judul = "Tambah Menu";

        require __DIR__ . "/../views/form.php";
    }

    // Mengedit menu
    public function edit() {
        $id = (int)($_GET["id"] ?? 0);
        $menu = $this->model->getMenuById($id);

        if (!$menu) {
            header("Location: index.php?pesan=tidak_ditemukan");
            exit;
        }

        $error = "";

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nama = trim($_POST["nama_menu"] ?? "");
            $kategori = $_POST["kategori"] ?? "";
            $harga = (int)($_POST["harga"] ?? 0);
            $stok = (int)($_POST["stok"] ?? 0);

            if (
                $nama == "" ||
                !in_array($kategori, ["Makanan", "Minuman"], true) ||
                $harga < 0 ||
                $stok < 0
            ) {
                $error = "Data menu belum lengkap atau tidak valid.";
            } else {
                $this->model->updateMenu(
                    $id, $nama, $kategori, $harga, $stok
                );

                header("Location: index.php?pesan=ubah");
                exit;
            }
        }

        $judul = "Edit Menu";

        require __DIR__ . "/../views/form.php";
    }

    // Menghapus menu
    public function delete() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = (int)($_POST["id"] ?? 0);
            $this->model->deleteMenu($id);
        }

        header("Location: index.php?pesan=hapus");
        exit;
    }

    // Mengubah stok
    public function stok() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = (int)($_POST["id"] ?? 0);
            $aksi = $_POST["aksi"] ?? "";

            if (in_array($aksi, ["tambah", "kurang"], true)) {
                $this->model->updateStok($id, $aksi);
            }
        }

        header("Location: index.php");
        exit;
    }
}

?>
