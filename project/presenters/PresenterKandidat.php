<?php
require_once __DIR__ . '/KontrakPresenter.php';
require_once __DIR__ . '/../models/KontrakModel.php';
require_once __DIR__ . '/../views/KontrakView.php';

class PresenterKandidat implements KontrakPresenter {
    private KontrakModel $model;
    private KontrakView $view;

    // Menyimpan referensi model dan view melalui interface
    public function __construct(KontrakModel $model, KontrakView $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /**
     * Helper untuk merakit 1 baris HTML tabel kandidat.
     * Panggil dari dalam tampilkanKandidat() saat melakukan foreach.
     */
    private function buildRowHtml(int $no, Kandidat $kandidat): string {
        $id = (int)$kandidat->getId();
        $nama = htmlspecialchars($kandidat->getNama());
        $posisi = htmlspecialchars($kandidat->getPosisi());
        $domisili = htmlspecialchars($kandidat->getDomisili());
        $skorTes = number_format($kandidat->getSkorTes()) . ' / 100';
        $pengalaman = number_format($kandidat->getPengalamanTahun()) . ' Tahun';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$nama}</strong></td>
            <td>{$posisi}</td>
            <td>{$domisili}</td>
            <td>{$skorTes}</td>
            <td>{$pengalaman}</td>
            <td class='col-actions'>
                <a href='index.php?screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php' style='display:inline;' onsubmit=\"return confirm('Hapus kandidat ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    // Merakit baris tabel HTML lalu menyerahkan ke View untuk ditampilkan
    public function tampilkanKandidat(): string {
        $listKandidat = $this->model->getAllKandidat();
        $totalKandidat = count($listKandidat);

        $rowsHtml = '';
        if (empty($listKandidat)) {
            $rowsHtml = '<tr><td colspan="7" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data kandidat.</td></tr>';
        } else {
            $no = 1;
            foreach ($listKandidat as $kandidat) {
                $rowsHtml .= $this->buildRowHtml($no, $kandidat);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalKandidat);
    }

    // Menyiapkan data form: mode tambah (kosong) atau mode ubah (prefill)
    public function tampilkanFormKandidat(?int $id = null): string {
        if ($id !== null) {
            $kandidat = $this->model->getKandidatById($id);
            if ($kandidat === null) {
                header("Location: index.php");
                exit();
            }

            $formData = [
                'id'              => $kandidat->getId(),
                'nama'            => $kandidat->getNama(),
                'posisi'          => $kandidat->getPosisi(),
                'domisili'        => $kandidat->getDomisili(),
                'skorTes'         => $kandidat->getSkorTes(),
                'pengalamanTahun' => $kandidat->getPengalamanTahun(),
            ];
            return $this->view->renderForm("Ubah Data Kandidat", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Kandidat Baru", "tambah", []);
    }

    // Validasi aturan domain kandidat agar data melebihi batas skema tidak masuk DB
    private function validasiInput(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): bool {
        if ($nama === '' || $posisi === '' || $domisili === '') {
            return false;
        }
        if (mb_strlen($nama, 'UTF-8') > 100 || mb_strlen($posisi, 'UTF-8') > 100 || mb_strlen($domisili, 'UTF-8') > 100) {
            return false;
        }
        if ($skorTes < 0 || $skorTes > 100 || $pengalamanTahun < 0 || $pengalamanTahun > 60) {
            return false;
        }
        return true;
    }

    // Validasi dan simpan kandidat baru ke database
    public function tambahKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);

        if (!$this->validasiInput($nama, $posisi, $domisili, $skorTes, $pengalamanTahun)) {
            return;
        }

        $this->model->addKandidat($nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    }

    // Validasi dan perbarui data kandidat yang sudah ada
    public function ubahKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $nama = trim($nama);
        $posisi = trim($posisi);
        $domisili = trim($domisili);

        if ($id <= 0 || !$this->validasiInput($nama, $posisi, $domisili, $skorTes, $pengalamanTahun)) {
            return;
        }

        $this->model->updateKandidat($id, $nama, $posisi, $domisili, $skorTes, $pengalamanTahun);
    }

    // Menghapus kandidat berdasarkan ID
    public function hapusKandidat(int $id): void {
        $this->model->deleteKandidat($id);
    }
}
?>

