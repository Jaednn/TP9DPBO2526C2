<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelLowongan.php';
require_once __DIR__ . '/Lowongan.php';

// Model TabelLowongan — mengakses tabel lowongan via prepared statements
class TabelLowongan extends DB implements KontrakModelLowongan {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    // Konversi baris asosiatif menjadi objek Lowongan
    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan(
            (int)$row['id'],
            $row['judul'],
            $row['departemen'],
            $row['lokasi'],
            (int)$row['kuota'],
            $row['tanggalTutup'],
            $row['status']
        );
    }

    // Mengambil semua lowongan, diurutkan berdasarkan tanggal tutup terdekat
    public function getAllLowongan(): array {
        $query = "SELECT * FROM lowongan ORDER BY tanggalTutup ASC, id ASC";
        $this->executeQuery($query);
        $rows = $this->getAllResult();

        $list = [];
        foreach ($rows as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    // Mengambil satu lowongan berdasarkan ID
    public function getLowonganById(int $id): ?Lowongan {
        $query = "SELECT * FROM lowongan WHERE id = :id LIMIT 1";
        $this->executeQuery($query, [':id' => $id]);
        $rows = $this->getAllResult();
        if (empty($rows)) {
            return null;
        }
        return $this->mapRowToLowongan($rows[0]);
    }

    // Menambahkan lowongan baru
    public function addLowongan(string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void {
        $query = "INSERT INTO lowongan (judul, departemen, lokasi, kuota, tanggalTutup, status)
                  VALUES (:judul, :departemen, :lokasi, :kuota, :tanggalTutup, :status)";
        $this->executeQuery($query, [
            ':judul' => $judul,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':kuota' => $kuota,
            ':tanggalTutup' => $tanggalTutup,
            ':status' => $status,
        ]);
    }

    // Memperbarui data lowongan
    public function updateLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void {
        $query = "UPDATE lowongan SET judul = :judul, departemen = :departemen, lokasi = :lokasi,
                  kuota = :kuota, tanggalTutup = :tanggalTutup, status = :status WHERE id = :id";
        $this->executeQuery($query, [
            ':id' => $id,
            ':judul' => $judul,
            ':departemen' => $departemen,
            ':lokasi' => $lokasi,
            ':kuota' => $kuota,
            ':tanggalTutup' => $tanggalTutup,
            ':status' => $status,
        ]);
    }

    // Menghapus lowongan berdasarkan ID
    public function deleteLowongan(int $id): void {
        $query = "DELETE FROM lowongan WHERE id = :id";
        $this->executeQuery($query, [':id' => $id]);
    }
}
?>
