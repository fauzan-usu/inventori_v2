<?php
/**
 * SIMBADA - CategoryController
 * CRUD Kategori Barang (mendukung hierarki parent-child)
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class CategoryController
{
    private Database $db;

    public function __construct()
    {
        requireLogin();
        requirePermission('category.manage');
        $this->db = db();
    }

    // ── Daftar Kategori ──────────────────────────────────────────
    public function index(): void
    {
        $categories = $this->db->fetchAll(
            "SELECT c.*, p.nama_kategori AS parent_nama,
                    (SELECT COUNT(*) FROM categories sub WHERE sub.parent_id = c.id) AS jumlah_sub,
                    (SELECT COUNT(*) FROM assets a WHERE a.category_id = c.id AND a.is_deleted = 0) AS jumlah_aset
             FROM categories c
             LEFT JOIN categories p ON c.parent_id = p.id
             ORDER BY c.parent_id IS NULL DESC, c.parent_id, c.urutan, c.nama_kategori"
        );

        $pageTitle   = 'Kategori Barang';
        $breadcrumbs = [['label' => 'Kategori'], ['label' => 'Daftar']];
        view('categories.index', compact('categories', 'pageTitle', 'breadcrumbs'));
    }

    // ── AJAX: Simpan (Create / Update) ───────────────────────────
    public function save(): void
    {
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $id          = sanitizeInt(postParam('id'));
        $kode        = strtoupper(sanitize(postParam('kode_kategori', '')));
        $nama        = sanitize(postParam('nama_kategori', ''));
        $parentId    = postParam('parent_id') ?: null;
        $icon        = sanitize(postParam('icon', 'fas fa-box'));
        $warna       = sanitize(postParam('warna', '#3B82F6'));
        $urutan      = sanitizeInt(postParam('urutan', 0));
        $isActive    = (int)!empty($_POST['is_active']);

        if (empty($kode) || empty($nama)) {
            jsonResponse(false, 'Kode dan nama kategori wajib diisi.', null, 422);
        }

        // Cek duplikat kode
        $existing = $this->db->fetchOne(
            "SELECT id FROM categories WHERE kode_kategori = ? AND id != ?",
            [$kode, $id]
        );
        if ($existing) {
            jsonResponse(false, 'Kode kategori sudah digunakan.', null, 422);
        }

        $data = compact('kode', 'nama', 'parentId', 'icon', 'warna', 'urutan', 'isActive');
        $mapped = [
            'kode_kategori'  => $kode,
            'nama_kategori'  => $nama,
            'parent_id'      => $parentId,
            'icon'           => $icon,
            'warna'          => $warna,
            'urutan'         => $urutan,
            'is_active'      => $isActive,
        ];

        if ($id) {
            $this->db->update('categories', $mapped, 'id = ?', [$id]);
            logActivity('updated', 'category', "Kategori diperbarui: $nama");
            jsonResponse(true, 'Kategori berhasil diperbarui.', ['id' => $id]);
        } else {
            $newId = $this->db->insert('categories', $mapped);
            logActivity('created', 'category', "Kategori baru: $nama");
            jsonResponse(true, 'Kategori berhasil disimpan.', ['id' => $newId]);
        }
    }

    // ── AJAX: Hapus Kategori ─────────────────────────────────────
    public function delete(int $id): void
    {
        if (!isMethod('POST')) jsonResponse(false, 'Metode tidak valid.', null, 405);
        verifyCsrf();

        $cat = $this->db->fetchOne("SELECT * FROM categories WHERE id = ?", [$id]);
        if (!$cat) jsonResponse(false, 'Kategori tidak ditemukan.', null, 404);

        // Cek apakah kategori dipakai di aset
        $jumlahAset = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assets WHERE category_id = ? AND is_deleted = 0", [$id]
        );
        if ($jumlahAset > 0) {
            jsonResponse(false, "Kategori tidak dapat dihapus karena masih digunakan oleh $jumlahAset aset.", null, 422);
        }

        // Cek sub-kategori
        $jumlahSub = (int) $this->db->fetchColumn(
            "SELECT COUNT(*) FROM categories WHERE parent_id = ?", [$id]
        );
        if ($jumlahSub > 0) {
            jsonResponse(false, "Hapus $jumlahSub sub-kategori terlebih dahulu.", null, 422);
        }

        $this->db->delete('categories', 'id = ?', [$id]);
        logActivity('deleted', 'category', "Kategori dihapus: " . $cat['nama_kategori']);
        jsonResponse(true, 'Kategori berhasil dihapus.');
    }

    // ── AJAX: Toggle Status Aktif ────────────────────────────────
    public function toggleStatus(int $id): void
    {
        verifyCsrf();
        $cat = $this->db->fetchOne("SELECT id, is_active FROM categories WHERE id = ?", [$id]);
        if (!$cat) jsonResponse(false, 'Tidak ditemukan.', null, 404);

        $newStatus = (int)!$cat['is_active'];
        $this->db->update('categories', ['is_active' => $newStatus], 'id = ?', [$id]);
        jsonResponse(true, 'Status berhasil diubah.', ['is_active' => $newStatus]);
    }
}
