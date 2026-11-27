<?php
require_once __DIR__ . '/KontrakPresenterLowongan.php';
require_once __DIR__ . '/../models/KontrakModelLowongan.php';
require_once __DIR__ . '/../views/KontrakViewLowongan.php';

// Presenter Lowongan — menghubungkan Model dan View, menangani validasi dan rakitan HTML
class PresenterLowongan implements KontrakPresenterLowongan {
    private KontrakModelLowongan $model;
    private KontrakViewLowongan $view;

    // Menerima dependensi melalui interface agar tidak terikat implementasi konkret
    public function __construct(KontrakModelLowongan $model, KontrakViewLowongan $view) {
        $this->model = $model;
        $this->view = $view;
    }

    /**
     * Merakit satu baris HTML tabel lowongan.
     * Escape dilakukan di sini agar View tetap pasif.
     */
    private function buildRowHtml(int $no, Lowongan $lowongan): string {
        $id = (int)$lowongan->getId();
        $judul = htmlspecialchars($lowongan->getJudul());
        $departemen = htmlspecialchars($lowongan->getDepartemen());
        $lokasi = htmlspecialchars($lowongan->getLokasi());
        $kuota = number_format($lowongan->getKuota());
        $tanggalTutup = htmlspecialchars($lowongan->getTanggalTutup());
        $status = htmlspecialchars($lowongan->getStatus());

        // Warna badge berbeda tergantung status
        $badgeColor = ($lowongan->getStatus() === 'Dibuka') ? '#16a34a' : '#dc2626';

        return "<tr>
            <td class='col-id'>{$no}</td>
            <td><strong>{$judul}</strong></td>
            <td>{$departemen}</td>
            <td>{$lokasi}</td>
            <td>{$kuota}</td>
            <td>{$tanggalTutup}</td>
            <td><span style='color:{$badgeColor};font-weight:600;'>{$status}</span></td>
            <td class='col-actions'>
                <a href='index.php?modul=lowongan&screen=edit&id={$id}' class='btn btn-edit'>Edit</a>
                <form method='post' action='index.php?modul=lowongan' style='display:inline;' onsubmit=\"return confirm('Hapus lowongan ini?')\">
                    <input type='hidden' name='action' value='hapus'>
                    <input type='hidden' name='id' value='{$id}'>
                    <button type='submit' class='btn btn-delete'>Hapus</button>
                </form>
            </td>
        </tr>";
    }

    // Merakit seluruh baris tabel lalu menyerahkan ke View
    public function tampilkanLowongan(): string {
        $listLowongan = $this->model->getAllLowongan();
        $totalLowongan = count($listLowongan);

        $rowsHtml = '';
        if (empty($listLowongan)) {
            $rowsHtml = '<tr><td colspan="8" style="text-align:center;color:#6b7280;padding:24px;">Belum ada data lowongan.</td></tr>';
        } else {
            $no = 1;
            foreach ($listLowongan as $lowongan) {
                $rowsHtml .= $this->buildRowHtml($no, $lowongan);
                $no++;
            }
        }

        return $this->view->renderDaftar($rowsHtml, $totalLowongan);
    }

    // Menyiapkan form: mode tambah (kosong) atau ubah (prefill)
    public function tampilkanFormLowongan(?int $id = null): string {
        if ($id !== null) {
            $lowongan = $this->model->getLowonganById($id);
            if ($lowongan === null) {
                header("Location: index.php?modul=lowongan");
                exit();
            }

            $formData = [
                'id'            => $lowongan->getId(),
                'judul'         => $lowongan->getJudul(),
                'departemen'    => $lowongan->getDepartemen(),
                'lokasi'        => $lowongan->getLokasi(),
                'kuota'         => $lowongan->getKuota(),
                'tanggalTutup'  => $lowongan->getTanggalTutup(),
                'status'        => $lowongan->getStatus(),
            ];
            return $this->view->renderForm("Ubah Data Lowongan", "ubah", $formData);
        }

        return $this->view->renderForm("Tambah Lowongan Baru", "tambah", []);
    }

    // Validasi aturan domain lowongan agar data melebihi batas skema tidak masuk DB
    private function validasiInput(string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): bool {
        if ($judul === '' || $departemen === '' || $lokasi === '' || $tanggalTutup === '') {
            return false;
        }
        if (mb_strlen($judul, 'UTF-8') > 100 || mb_strlen($departemen, 'UTF-8') > 100 || mb_strlen($lokasi, 'UTF-8') > 100) {
            return false;
        }
        if ($kuota < 1 || $kuota > 1000) {
            return false;
        }
        $dt = \DateTime::createFromFormat('Y-m-d', $tanggalTutup);
        if (!$dt || $dt->format('Y-m-d') !== $tanggalTutup) {
            return false;
        }
        if (!in_array($status, ['Dibuka', 'Ditutup'], true)) {
            return false;
        }
        return true;
    }

    // Validasi input dan simpan lowongan baru
    public function tambahLowongan(string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void {
        $judul = trim($judul);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $tanggalTutup = trim($tanggalTutup);

        if (!$this->validasiInput($judul, $departemen, $lokasi, $kuota, $tanggalTutup, $status)) {
            return;
        }

        $this->model->addLowongan($judul, $departemen, $lokasi, $kuota, $tanggalTutup, $status);
    }

    // Validasi input dan perbarui lowongan
    public function ubahLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota, string $tanggalTutup, string $status): void {
        $judul = trim($judul);
        $departemen = trim($departemen);
        $lokasi = trim($lokasi);
        $tanggalTutup = trim($tanggalTutup);

        if ($id <= 0 || !$this->validasiInput($judul, $departemen, $lokasi, $kuota, $tanggalTutup, $status)) {
            return;
        }

        $this->model->updateLowongan($id, $judul, $departemen, $lokasi, $kuota, $tanggalTutup, $status);
    }

    // Menghapus lowongan berdasarkan ID
    public function hapusLowongan(int $id): void {
        $this->model->deleteLowongan($id);
    }
}
?>
