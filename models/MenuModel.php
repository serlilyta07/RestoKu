<?php

class MenuModel {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getAllMenu($kategori = "") {
        if ($kategori != "") {
            $stmt = $this->conn->prepare(
                "SELECT * FROM menu WHERE kategori = ? ORDER BY id DESC"
            );
            $stmt->bind_param("s", $kategori);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        $result = $this->conn->query(
            "SELECT * FROM menu ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getMenuById($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM menu WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function insertMenu($nama, $kategori, $harga, $stok) {
        $stmt = $this->conn->prepare(
            "INSERT INTO menu (nama_menu, kategori, harga, stok)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssii",
            $nama,
            $kategori,
            $harga,
            $stok
        );

        return $stmt->execute();
    }

    public function updateMenu($id, $nama, $kategori, $harga, $stok) {
        $stmt = $this->conn->prepare(
            "UPDATE menu
             SET nama_menu = ?, kategori = ?, harga = ?, stok = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssiii",
            $nama,
            $kategori,
            $harga,
            $stok,
            $id
        );

        return $stmt->execute();
    }

    public function deleteMenu($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM menu WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function updateStok($id, $aksi) {
        if ($aksi == "tambah") {
            $sql = "UPDATE menu SET stok = stok + 1 WHERE id = ?";
        } else {
            $sql = "UPDATE menu SET stok = stok - 1 WHERE id = ? AND stok > 0";
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}

?>
