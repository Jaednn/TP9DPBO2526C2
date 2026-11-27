<?php
/**
 * Kontrak View untuk modul Lowongan (Strict Passive View)
 * View hanya mengganti placeholder template, tanpa loop atau akses Model.
 */
interface KontrakViewLowongan {
    public function renderDaftar(string $tableRowsHtml, int $totalData): string;
    public function renderForm(string $title, string $action, array $formData = []): string;
}
?>
