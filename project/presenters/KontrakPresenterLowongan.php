<?php
// Kontrak Presenter untuk modul Lowongan — mendefinisikan method tampil dan CRUD
interface KontrakPresenterLowongan {
    public function tampilkanLowongan(): string;
    public function tampilkanFormLowongan(?int $id = null): string;
    public function tambahLowongan(string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void;
    public function ubahLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void;
    public function hapusLowongan(int $id): void;
}
?>
