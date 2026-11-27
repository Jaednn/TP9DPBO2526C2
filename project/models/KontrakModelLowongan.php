<?php
// Kontrak Model untuk modul Lowongan — mendefinisikan operasi CRUD yang wajib tersedia
interface KontrakModelLowongan {
    public function getAllLowongan(): array;
    public function getLowonganById(int $id): ?Lowongan;
    public function addLowongan(string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void;
    public function updateLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void;
    public function deleteLowongan(int $id): void;
}
?>
