<?php
/**
 * SIMBADA - DashboardController
 * Menyediakan data statistik untuk dashboard utama
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class DashboardController
{
    private Database $db;

    public function __construct()
    {
        $this->db = db();
    }

    public function index(): void
    {
        requireLogin();
        requirePermission('dashboard.view');

        $user  = currentUser();
        $opdId = $user['opd_id'];

        // Kondisi filter OPD (Super Admin lihat semua, lainnya hanya OPD sendiri)
        $opdWhere  = $opdId ? ' AND a.opd_id = ?' : '';
        $opdParams = $opdId ? [$opdId] : [];

        // ── Statistik Utama ──────────────────────────────────────────────────
        $totalAset = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets a WHERE a.is_deleted = 0 $opdWhere",
            $opdParams
        );
        $totalNilai = (float) $this->db->fetchColumn(
            "SELECT COALESCE(SUM(a.harga_perolehan), 0) FROM assets a WHERE a.is_deleted = 0 $opdWhere",
            $opdParams
        );
        $totalNilaiBuku = (float) $this->db->fetchColumn(
            "SELECT COALESCE(SUM(a.nilai_buku), 0) FROM assets a WHERE a.is_deleted = 0 $opdWhere",
            $opdParams
        );
        $totalDipinjam = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets a WHERE a.status_aset = 'dipinjam' AND a.is_deleted = 0 $opdWhere",
            $opdParams
        );
        $totalRusak = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets a
             JOIN asset_conditions ac ON a.condition_id = ac.id
             WHERE ac.kode_kondisi IN ('RR','RB') AND a.is_deleted = 0 $opdWhere",
            $opdParams
        );
        $totalTahunIni = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets a
             WHERE a.tahun_perolehan = YEAR(CURDATE()) AND a.is_deleted = 0 $opdWhere",
            $opdParams
        );

        // ── Distribusi per Kategori (Chart Pie) ──────────────────────────────
        $byCategory = $this->db->fetchAll(
            "SELECT c.nama_kategori, c.warna, COUNT(a.id) AS jumlah,
                    SUM(a.harga_perolehan) AS total_nilai
             FROM categories c
             LEFT JOIN assets a ON c.id = a.category_id AND a.is_deleted = 0 $opdWhere
             WHERE c.parent_id IS NULL
             GROUP BY c.id, c.nama_kategori, c.warna
             ORDER BY jumlah DESC",
            $opdParams
        );

        // ── Distribusi per Kondisi (Chart Doughnut) ───────────────────────────
        $byCondition = $this->db->fetchAll(
            "SELECT ac.nama_kondisi, ac.kode_kondisi, ac.warna_badge, COUNT(a.id) AS jumlah
             FROM asset_conditions ac
             LEFT JOIN assets a ON ac.id = a.condition_id AND a.is_deleted = 0 $opdWhere
             GROUP BY ac.id, ac.nama_kondisi, ac.kode_kondisi, ac.warna_badge
             ORDER BY ac.urutan",
            $opdParams
        );

        // ── Trend Pengadaan 5 Tahun Terakhir (Chart Bar) ─────────────────────
        $trendPerolehan = $this->db->fetchAll(
            "SELECT a.tahun_perolehan AS tahun,
                    COUNT(a.id) AS jumlah_aset,
                    SUM(a.harga_perolehan) AS total_nilai
             FROM assets a
             WHERE a.is_deleted = 0 AND a.tahun_perolehan >= YEAR(CURDATE()) - 4
             $opdWhere
             GROUP BY a.tahun_perolehan
             ORDER BY a.tahun_perolehan ASC",
            $opdParams
        );

        // ── Peminjaman Aktif & Terlambat ──────────────────────────────────────
        $peminjaman = [
            'aktif'    => (int) $this->db->fetchColumn(
                "SELECT COUNT(*) FROM borrowings WHERE status = 'dipinjam'" .
                ($opdId ? " AND asset_id IN (SELECT id FROM assets WHERE opd_id = ?)" : ""),
                $opdId ? [$opdId] : []
            ),
            'terlambat'=> (int) $this->db->fetchColumn(
                "SELECT COUNT(*) FROM borrowings WHERE status = 'terlambat'" .
                ($opdId ? " AND asset_id IN (SELECT id FROM assets WHERE opd_id = ?)" : ""),
                $opdId ? [$opdId] : []
            ),
            'pending'  => (int) $this->db->fetchColumn(
                "SELECT COUNT(*) FROM borrowings WHERE status = 'pending'" .
                ($opdId ? " AND asset_id IN (SELECT id FROM assets WHERE opd_id = ?)" : ""),
                $opdId ? [$opdId] : []
            ),
        ];

        // ── Mutasi Pending ────────────────────────────────────────────────────
        $mutasiPending = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM mutations WHERE status = 'pending'" .
            ($opdId ? " AND (opd_asal_id = ? OR opd_tujuan_id = ?)" : ""),
            $opdId ? [$opdId, $opdId] : []
        );

        // ── Aset Terbaru ──────────────────────────────────────────────────────
        $asetTerbaru = $this->db->fetchAll(
            "SELECT a.id, a.nomor_register, a.nama_barang, a.harga_perolehan,
                    a.status_aset, a.foto_utama, a.created_at,
                    c.nama_kategori, ac.nama_kondisi, ac.kode_kondisi, ac.warna_badge,
                    r.nama_ruangan, l.nama_lokasi, o.nama_opd
             FROM assets a
             LEFT JOIN categories c ON a.category_id = c.id
             LEFT JOIN asset_conditions ac ON a.condition_id = ac.id
             LEFT JOIN rooms r ON a.room_id = r.id
             LEFT JOIN locations l ON r.location_id = l.id
             LEFT JOIN opd o ON a.opd_id = o.id
             WHERE a.is_deleted = 0 $opdWhere
             ORDER BY a.created_at DESC LIMIT 8",
            $opdParams
        );

        // ── Aktivitas Terbaru ─────────────────────────────────────────────────
        $aktivitasTerbaru = $this->db->fetchAll(
            "SELECT al.aksi, al.modul, al.deskripsi, al.created_at,
                    u.nama AS user_nama, u.foto AS user_foto
             FROM activity_logs al
             LEFT JOIN users u ON al.user_id = u.id
             " . ($opdId ? "WHERE al.opd_id = ?" : "") . "
             ORDER BY al.created_at DESC LIMIT 10",
            $opdId ? [$opdId] : []
        );

        // ── Notifikasi Belum Dibaca ───────────────────────────────────────────
        $notifikasi = $this->db->fetchAll(
            "SELECT * FROM notifications
             WHERE (user_id = ? OR user_id IS NULL)
               AND is_read = 0
               AND (expires_at IS NULL OR expires_at > NOW())
             ORDER BY created_at DESC LIMIT 5",
            [$user['id']]
        );
        $notifCount = count($notifikasi);

        // ── Top 5 OPD per Nilai Aset (Super Admin) ────────────────────────────
        $topOpd = [];
        if (!$opdId) {
            $topOpd = $this->db->fetchAll(
                "SELECT o.nama_opd, o.singkatan,
                        COUNT(a.id) AS jumlah_aset,
                        SUM(a.harga_perolehan) AS total_nilai
                 FROM opd o
                 LEFT JOIN assets a ON o.id = a.opd_id AND a.is_deleted = 0
                 GROUP BY o.id, o.nama_opd, o.singkatan
                 ORDER BY total_nilai DESC LIMIT 5"
            );
        }

        view('dashboard.index', compact(
            'user', 'totalAset', 'totalNilai', 'totalNilaiBuku',
            'totalDipinjam', 'totalRusak', 'totalTahunIni',
            'byCategory', 'byCondition', 'trendPerolehan',
            'peminjaman', 'mutasiPending',
            'asetTerbaru', 'aktivitasTerbaru',
            'notifikasi', 'notifCount', 'topOpd'
        ));
    }

    /**
     * Endpoint AJAX: refresh statistik dashboard (untuk auto-refresh)
     */
    public function stats(): void
    {
        requireLogin();
        requirePermission('dashboard.view');

        $user  = currentUser();
        $opdId = $user['opd_id'];
        $cond  = $opdId ? ' AND opd_id = ?' : '';
        $params = $opdId ? [$opdId] : [];

        jsonResponse(true, 'OK', [
            'total_aset'   => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM assets WHERE is_deleted=0 $cond", $params),
            'total_nilai'  => (float)$this->db->fetchColumn("SELECT COALESCE(SUM(harga_perolehan),0) FROM assets WHERE is_deleted=0 $cond", $params),
            'dipinjam'     => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM borrowings WHERE status='dipinjam'"),
            'notif_count'  => (int)$this->db->fetchColumn("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0", [$user['id']]),
        ]);
    }
}
