<?php
/**
 * SIMBADA - ReportController
 * Laporan: rekap aset, kategori, kondisi, mutasi, peminjaman, penghapusan
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class ReportController
{
    private Database $db;
    private ?int $opdId;

    public function __construct()
    {
        requireLogin();
        requirePermission('report.view');
        $this->db    = db();
        $this->opdId = currentUser()['opd_id'];
    }

    // ── Halaman Index Laporan ────────────────────────────────────
    public function index(): void
    {
        $pageTitle   = 'Laporan Aset';
        $breadcrumbs = [['label' => 'Laporan']];
        view('reports.index', compact('pageTitle', 'breadcrumbs'));
    }

    // ── Laporan per Kategori ─────────────────────────────────────
    public function byCategory(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT c.kode_kategori, c.nama_kategori, c.icon, c.warna,
                    p.nama_kategori AS parent_nama,
                    COUNT(a.id)                                            AS jumlah_barang,
                    SUM(a.jumlah)                                          AS total_unit,
                    SUM(a.harga_perolehan)                                 AS total_nilai,
                    SUM(a.nilai_buku)                                      AS total_nilai_buku,
                    SUM(CASE WHEN a.status_aset='aktif' THEN 1 ELSE 0 END) AS aktif,
                    SUM(CASE WHEN a.status_aset='dipinjam' THEN 1 ELSE 0 END) AS dipinjam
             FROM categories c
             LEFT JOIN categories p ON c.parent_id = p.id
             LEFT JOIN assets a ON c.id = a.category_id AND a.is_deleted = 0
                " . ($this->opdId ? "AND a.opd_id = {$this->opdId}" : "") . "
             GROUP BY c.id, c.kode_kategori, c.nama_kategori, c.icon, c.warna, p.nama_kategori
             ORDER BY total_nilai DESC"
        );

        $total = [
            'jumlah_barang'  => array_sum(array_column($rows, 'jumlah_barang')),
            'total_unit'     => array_sum(array_column($rows, 'total_unit')),
            'total_nilai'    => array_sum(array_column($rows, 'total_nilai')),
            'total_nilai_buku'=> array_sum(array_column($rows, 'total_nilai_buku')),
        ];

        if (getParam('export') === 'csv') {
            $this->exportCsv($rows, ['Kode','Kategori','Induk','Jml Barang','Total Unit','Nilai Perolehan','Nilai Buku','Aktif','Dipinjam'],
                fn($r) => [$r['kode_kategori'],$r['nama_kategori'],$r['parent_nama']??'',$r['jumlah_barang'],$r['total_unit'],$r['total_nilai'],$r['total_nilai_buku'],$r['aktif'],$r['dipinjam']],
                'Laporan_Aset_per_Kategori');
        }

        $pageTitle   = 'Laporan per Kategori';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'per Kategori']];
        view('reports.by-category', compact('rows', 'total', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan per Kondisi ──────────────────────────────────────
    public function byCondition(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT ac.kode_kondisi, ac.nama_kondisi, ac.warna_badge,
                    COUNT(a.id)            AS jumlah_barang,
                    SUM(a.harga_perolehan) AS total_nilai,
                    SUM(a.nilai_buku)      AS total_nilai_buku
             FROM asset_conditions ac
             LEFT JOIN assets a ON ac.id = a.condition_id AND a.is_deleted = 0
                " . ($this->opdId ? "AND a.opd_id = {$this->opdId}" : "") . "
             GROUP BY ac.id, ac.kode_kondisi, ac.nama_kondisi, ac.warna_badge
             ORDER BY ac.urutan"
        );

        if (getParam('export') === 'csv') {
            $this->exportCsv($rows, ['Kode','Kondisi','Jumlah Barang','Nilai Perolehan','Nilai Buku'],
                fn($r) => [$r['kode_kondisi'],$r['nama_kondisi'],$r['jumlah_barang'],$r['total_nilai'],$r['total_nilai_buku']],
                'Laporan_Kondisi_Aset');
        }

        $pageTitle   = 'Laporan Kondisi Aset';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'Kondisi']];
        view('reports.by-condition', compact('rows', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan per Ruangan ──────────────────────────────────────
    public function byRoom(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT r.kode_ruangan, r.nama_ruangan, r.lantai, l.nama_lokasi, o.singkatan AS opd,
                    COUNT(a.id) AS jumlah_barang, SUM(a.harga_perolehan) AS total_nilai
             FROM rooms r
             LEFT JOIN locations l ON r.location_id = l.id
             LEFT JOIN opd o ON l.opd_id = o.id
             LEFT JOIN assets a ON r.id = a.room_id AND a.is_deleted = 0
                " . ($this->opdId ? "AND a.opd_id = {$this->opdId}" : "") . "
             GROUP BY r.id, r.kode_ruangan, r.nama_ruangan, r.lantai, l.nama_lokasi, o.singkatan
             ORDER BY jumlah_barang DESC"
        );

        $pageTitle   = 'Laporan per Ruangan';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'per Ruangan']];
        view('reports.by-room', compact('rows', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan per Tahun Perolehan ──────────────────────────────
    public function byYear(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT a.tahun_perolehan AS tahun,
                    COUNT(a.id)            AS jumlah_barang,
                    SUM(a.harga_perolehan) AS total_nilai,
                    SUM(a.nilai_buku)      AS total_nilai_buku,
                    SUM(a.harga_perolehan - a.nilai_buku) AS total_penyusutan
             FROM assets a
             WHERE a.is_deleted = 0 " . ($this->opdId ? "AND a.opd_id = {$this->opdId}" : "") . "
             GROUP BY a.tahun_perolehan
             ORDER BY a.tahun_perolehan DESC"
        );

        $pageTitle   = 'Laporan per Tahun Perolehan';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'per Tahun']];
        view('reports.by-year', compact('rows', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan Peminjaman ───────────────────────────────────────
    public function borrowingReport(): void
    {
        $tglMulai = getParam('tgl_mulai', date('Y-m-01'));
        $tglAkhir = getParam('tgl_akhir', date('Y-m-d'));

        $rows = $this->db->fetchAll(
            "SELECT b.nomor_peminjaman, b.tanggal_pinjam, b.tanggal_rencana_kembali,
                    b.tanggal_kembali_aktual, b.status,
                    a.nama_barang, a.nomor_register,
                    u.nama AS peminjam_nama, u.jabatan,
                    ac.nama_kondisi AS kondisi_pinjam
             FROM borrowings b
             JOIN assets a ON b.asset_id = a.id
             JOIN users u ON b.peminjam_id = u.id
             LEFT JOIN asset_conditions ac ON b.kondisi_saat_dipinjam = ac.id
             WHERE b.tanggal_pinjam BETWEEN ? AND ?
                " . ($this->opdId ? "AND a.opd_id = {$this->opdId}" : "") . "
             ORDER BY b.tanggal_pinjam DESC",
            [$tglMulai, $tglAkhir]
        );

        if (getParam('export') === 'csv') {
            $this->exportCsv($rows,
                ['No.Pinjaman','Tgl Pinjam','Rencana Kembali','Tgl Kembali Aktual','Status','Nama Barang','No. Register','Peminjam','Jabatan'],
                fn($r) => [$r['nomor_peminjaman'],$r['tanggal_pinjam'],$r['tanggal_rencana_kembali'],$r['tanggal_kembali_aktual']??'',$r['status'],$r['nama_barang'],$r['nomor_register'],$r['peminjam_nama'],$r['jabatan']],
                'Laporan_Peminjaman'
            );
        }

        $pageTitle   = 'Laporan Peminjaman';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'Peminjaman']];
        view('reports.borrowing', compact('rows', 'tglMulai', 'tglAkhir', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan Mutasi ───────────────────────────────────────────
    public function mutationReport(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT m.nomor_mutasi, m.jenis_mutasi, m.tanggal_mutasi, m.status, m.alasan_mutasi,
                    a.nama_barang, a.nomor_register,
                    oa.singkatan AS opd_asal, ot.singkatan AS opd_tujuan
             FROM mutations m
             JOIN assets a ON m.asset_id = a.id
             JOIN opd oa ON m.opd_asal_id = oa.id
             JOIN opd ot ON m.opd_tujuan_id = ot.id
             " . ($this->opdId ? "WHERE (m.opd_asal_id={$this->opdId} OR m.opd_tujuan_id={$this->opdId})" : "") . "
             ORDER BY m.tanggal_mutasi DESC"
        );

        $pageTitle   = 'Laporan Mutasi Aset';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'Mutasi']];
        view('reports.mutation', compact('rows', 'pageTitle', 'breadcrumbs'));
    }

    // ── Laporan Penghapusan ──────────────────────────────────────
    public function disposalReport(): void
    {
        $rows = $this->db->fetchAll(
            "SELECT d.nomor_penghapusan, d.alasan_penghapusan, d.tanggal_sk,
                    d.nilai_sisa, d.cara_penghapusan, d.nilai_lelang, d.status,
                    a.nama_barang, a.nomor_register, a.harga_perolehan
             FROM disposals d
             JOIN assets a ON d.asset_id = a.id
             " . ($this->opdId ? "WHERE a.opd_id = {$this->opdId}" : "") . "
             ORDER BY d.created_at DESC"
        );

        $pageTitle   = 'Laporan Penghapusan';
        $breadcrumbs = [['label'=>'Laporan','url'=>BASE_URL.'reports'],['label'=>'Penghapusan']];
        view('reports.disposal', compact('rows', 'pageTitle', 'breadcrumbs'));
    }

    // ── Quick Export Rekap untuk Dashboard ──────────────────────
    public function quickExport(): void
    {
        requirePermission('report.export');
        $rows = $this->db->fetchAll(
            "SELECT * FROM v_dashboard_summary" . ($this->opdId ? " WHERE opd_id = {$this->opdId}" : "")
        );
        $this->exportCsv($rows,
            ['OPD','Total Aset','Nilai Perolehan','Nilai Buku','Baik','Rusak Ringan','Rusak Berat','Dipinjam'],
            fn($r) => [$r['nama_opd'],$r['total_aset'],$r['total_nilai_perolehan'],$r['total_nilai_buku'],
                      $r['aset_baik'],$r['aset_rusak_ringan'],$r['aset_rusak_berat'],$r['sedang_dipinjam']],
            'Rekap_Dashboard_Aset'
        );
    }

    // ── Private: Export CSV Generic ─────────────────────────────
    private function exportCsv(array $data, array $headers, callable $rowMapper, string $filename): never
    {
        requirePermission('report.export');
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '_' . date('Ymd') . '.csv"');
        header('Cache-Control: no-cache, no-store, must-revalidate');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8
        fputcsv($out, $headers, ',');
        foreach ($data as $row) {
            fputcsv($out, $rowMapper($row), ',');
        }
        fclose($out);
        logActivity('exported', 'report', "Export laporan: $filename");
        exit;
    }
}
