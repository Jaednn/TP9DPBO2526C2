<?php
require_once __DIR__ . '/KontrakViewLowongan.php';

// View Lowongan — membaca template HTML dan mengganti placeholder dengan data siap tampil
class ViewLowongan implements KontrakViewLowongan {
    private string $skinPath;
    private string $formPath;

    public function __construct(string $skinPath = '', string $formPath = '') {
        $this->skinPath = $skinPath ?: __DIR__ . '/../template/skin_lowongan.html';
        $this->formPath = $formPath ?: __DIR__ . '/../template/form_lowongan.html';
    }

    // Menampilkan halaman daftar lowongan
    public function renderDaftar(string $tableRowsHtml, int $totalData): string {
        $template = file_get_contents($this->skinPath);

        $tokens = [
            '{{TABLE_ROWS}}' => $tableRowsHtml,
            '{{TOTAL_DATA}}' => (string)$totalData,
        ];

        // Substitusi satu lintasan agar token di dalam nilai tidak ikut terganti
        return strtr($template, $tokens);
    }

    // Menampilkan form tambah/ubah lowongan
    public function renderForm(string $title, string $action, array $formData = []): string {
        $template = file_get_contents($this->formPath);

        // Menentukan opsi selected untuk dropdown status
        $statusDibuka = '';
        $statusDitutup = '';
        $currentStatus = $formData['status'] ?? 'Dibuka';
        if ($currentStatus === 'Ditutup') {
            $statusDitutup = ' selected';
        } else {
            $statusDibuka = ' selected';
        }

        $tokens = [
            '{{FORM_TITLE}}'       => htmlspecialchars($title),
            '{{ACTION}}'           => htmlspecialchars($action),
            '{{ID}}'               => htmlspecialchars((string)($formData['id'] ?? '')),
            '{{JUDUL}}'            => htmlspecialchars($formData['judul'] ?? ''),
            '{{DEPARTEMEN}}'       => htmlspecialchars($formData['departemen'] ?? ''),
            '{{LOKASI}}'           => htmlspecialchars($formData['lokasi'] ?? ''),
            '{{KUOTA}}'            => htmlspecialchars((string)($formData['kuota'] ?? 1)),
            '{{TANGGAL_TUTUP}}'    => htmlspecialchars($formData['tanggalTutup'] ?? ''),
            '{{STATUS_DIBUKA}}'    => $statusDibuka,
            '{{STATUS_DITUTUP}}'   => $statusDitutup,
        ];

        // Substitusi satu lintasan agar token antar-field tidak saling menimpa
        return strtr($template, $tokens);
    }
}
?>
