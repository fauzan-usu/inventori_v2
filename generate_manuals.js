const {
  Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell,
  Header, Footer, AlignmentType, HeadingLevel, BorderStyle, WidthType,
  ShadingType, VerticalAlign, PageNumber, PageBreak, LevelFormat,
  TabStopType, TabStopPosition, UnderlineType
} = require('docx');
const fs = require('fs');

// ── Warna Brand ──────────────────────────────────────────────────
const C = {
  navy:    '0A2463',
  blue:    '1E5FA8',
  teal:    '0E8A7C',
  amber:   'E8A020',
  gray:    '475569',
  lgray:   '94A3B8',
  white:   'FFFFFF',
  offwht:  'F4F6FB',
  success: '15803D',
  warning: 'B45309',
  danger:  'B91C1C',
};

// ── Helpers ──────────────────────────────────────────────────────
const cell = (text, opts = {}) => new TableCell({
  borders: {
    top:    { style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
    bottom: { style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
    left:   { style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
    right:  { style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
  },
  shading: opts.bg ? { fill: opts.bg, type: ShadingType.CLEAR } : undefined,
  width:   { size: opts.w || 4680, type: WidthType.DXA },
  margins: { top: 80, bottom: 80, left: 140, right: 140 },
  verticalAlign: VerticalAlign.CENTER,
  children: [new Paragraph({
    alignment: opts.center ? AlignmentType.CENTER : AlignmentType.LEFT,
    children: [new TextRun({
      text, font: 'Arial', size: opts.size || 20,
      bold: opts.bold || false, color: opts.color || '000000'
    })]
  })]
});

const p = (text, opts = {}) => new Paragraph({
  alignment: opts.center ? AlignmentType.CENTER : AlignmentType.JUSTIFIED,
  spacing: { before: opts.before || 0, after: opts.after || 120, line: opts.line || 276 },
  indent: opts.indent ? { left: 720 } : undefined,
  children: [new TextRun({
    text, font: 'Arial', size: opts.size || 22,
    bold: opts.bold || false, color: opts.color || '000000',
    italics: opts.italic || false,
  })]
});

const h1 = (text) => new Paragraph({
  heading: HeadingLevel.HEADING_1,
  spacing: { before: 480, after: 200 },
  children: [new TextRun({ text, font: 'Arial', size: 36, bold: true, color: C.navy })]
});

const h2 = (text) => new Paragraph({
  heading: HeadingLevel.HEADING_2,
  spacing: { before: 320, after: 160 },
  children: [new TextRun({ text, font: 'Arial', size: 28, bold: true, color: C.blue })]
});

const h3 = (text) => new Paragraph({
  heading: HeadingLevel.HEADING_3,
  spacing: { before: 240, after: 120 },
  children: [new TextRun({ text, font: 'Arial', size: 24, bold: true, color: C.gray })]
});

const br = () => new Paragraph({ children: [new TextRun({ text: '', size: 22 })], spacing: { after: 0 } });
const pb = () => new Paragraph({ children: [new PageBreak()] });

const infoBox = (title, text) => new Table({
  width: { size: 9026, type: WidthType.DXA },
  columnWidths: [9026],
  rows: [new TableRow({ children: [new TableCell({
    borders: {
      top:   { style: BorderStyle.THICK, size: 6, color: C.navy },
      left:  { style: BorderStyle.THICK, size: 6, color: C.navy },
      right: { style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
      bottom:{ style: BorderStyle.SINGLE, size: 1, color: 'CCCCCC' },
    },
    shading: { fill: 'EEF2F7', type: ShadingType.CLEAR },
    width: { size: 9026, type: WidthType.DXA },
    margins: { top: 160, bottom: 160, left: 240, right: 240 },
    children: [
      new Paragraph({ spacing:{after:60}, children:[new TextRun({ text: '  ' + title, font:'Arial', size:22, bold:true, color:C.navy })] }),
      new Paragraph({ spacing:{after:0},  children:[new TextRun({ text, font:'Arial', size:20, color:'334155' })] }),
    ]
  })]})],
});

const stepTable = (steps) => new Table({
  width: { size: 9026, type: WidthType.DXA },
  columnWidths: [800, 8226],
  rows: steps.map(([no, text]) => new TableRow({ children: [
    new TableCell({
      width: { size: 800, type: WidthType.DXA },
      shading: { fill: C.navy, type: ShadingType.CLEAR },
      borders: { top:{style:BorderStyle.SINGLE,size:1,color:'FFFFFF'}, bottom:{style:BorderStyle.SINGLE,size:1,color:'FFFFFF'}, left:{style:BorderStyle.NONE}, right:{style:BorderStyle.NONE} },
      margins: { top: 100, bottom: 100, left: 120, right: 120 },
      verticalAlign: VerticalAlign.CENTER,
      children: [new Paragraph({ alignment: AlignmentType.CENTER, children: [new TextRun({ text: String(no), font:'Arial', size:24, bold:true, color:C.white })] })]
    }),
    new TableCell({
      width: { size: 8226, type: WidthType.DXA },
      shading: { fill: 'F8FAFC', type: ShadingType.CLEAR },
      borders: { top:{style:BorderStyle.SINGLE,size:1,color:'E2E8F0'}, bottom:{style:BorderStyle.SINGLE,size:1,color:'E2E8F0'}, left:{style:BorderStyle.NONE}, right:{style:BorderStyle.NONE} },
      margins: { top: 100, bottom: 100, left: 200, right: 120 },
      children: [new Paragraph({ children: [new TextRun({ text, font:'Arial', size:20, color:'1E293B' })] })]
    }),
  ]})),
});

const featureTable = (rows) => new Table({
  width: { size: 9026, type: WidthType.DXA },
  columnWidths: [2500, 4026, 2500],
  rows: [
    new TableRow({ children: [
      cell('Fitur', { w:2500, bg:C.navy, bold:true, color:C.white, center:true }),
      cell('Deskripsi', { w:4026, bg:C.navy, bold:true, color:C.white }),
      cell('Role yang Dapat Akses', { w:2500, bg:C.navy, bold:true, color:C.white, center:true }),
    ]}),
    ...rows.map(([f,d,r], i) => new TableRow({ children: [
      cell(f, { w:2500, bg: i%2===0?'F8FAFC':C.white, bold:true, color:C.navy }),
      cell(d, { w:4026, bg: i%2===0?'F8FAFC':C.white }),
      cell(r, { w:2500, bg: i%2===0?'F8FAFC':C.white, center:true, color:C.gray }),
    ]})),
  ],
});

// ── Isi Konten per Bab ───────────────────────────────────────────

const coverPage = (roleTitle, roleColor) => [
  br(), br(), br(), br(),
  new Paragraph({
    alignment: AlignmentType.CENTER,
    spacing: { after: 0 },
    children: [new TextRun({ text: 'PANDUAN PENGGUNA', font:'Arial', size:28, bold:true, color:'475569' })]
  }),
  br(),
  new Paragraph({
    alignment: AlignmentType.CENTER,
    spacing: { after: 0 },
    children: [new TextRun({ text: 'SIMBADA', font:'Arial', size:80, bold:true, color:C.navy })]
  }),
  new Paragraph({
    alignment: AlignmentType.CENTER,
    spacing: { after: 0 },
    children: [new TextRun({ text: 'Sistem Informasi Manajemen Barang Daerah', font:'Arial', size:28, color:'64748B' })]
  }),
  br(), br(),
  new Paragraph({
    alignment: AlignmentType.CENTER,
    spacing: { after: 0 },
    border: { top:{ style:BorderStyle.SINGLE, size:4, color:C.amber }, bottom:{ style:BorderStyle.SINGLE, size:4, color:C.amber } },
    children: [new TextRun({ text: `  Panduan untuk ${roleTitle}  `, font:'Arial', size:36, bold:true, color:roleColor })]
  }),
  br(), br(), br(),
  new Table({
    width: { size: 9026, type: WidthType.DXA },
    columnWidths: [4513, 4513],
    rows: [new TableRow({ children: [
      cell('Versi Sistem', { w:4513, bg:'F8FAFC', bold:true, color:C.navy }),
      cell('1.0.0', { w:4513, bg:'F8FAFC' }),
    ]}), new TableRow({ children: [
      cell('Terakhir Diperbarui', { w:4513, bg:C.white, bold:true, color:C.navy }),
      cell('Juni 2026', { w:4513 }),
    ]}), new TableRow({ children: [
      cell('Penerbit', { w:4513, bg:'F8FAFC', bold:true, color:C.navy }),
      cell('Tim Pengembang SIMBADA', { w:4513, bg:'F8FAFC' }),
    ]}), new TableRow({ children: [
      cell('Klasifikasi', { w:4513, bg:C.white, bold:true, color:C.navy }),
      cell('INTERNAL — Untuk Pegawai Instansi', { w:4513 }),
    ]}), new TableRow({ children: [
      cell('Kontak Dukungan', { w:4513, bg:'F8FAFC', bold:true, color:C.navy }),
      cell('admin@simbada.go.id | Ext. 115', { w:4513, bg:'F8FAFC' }),
    ]})],
  }),
  pb(),
];

const katapengantar = (roleTitle) => [
  h1('KATA PENGANTAR'),
  p(`Puji syukur kami panjatkan ke hadirat Tuhan Yang Maha Esa atas selesainya penyusunan Panduan Pengguna Sistem Informasi Manajemen Barang Daerah (SIMBADA) untuk ${roleTitle}.`, {after:180}),
  p('Buku panduan ini disusun sebagai acuan teknis dan operasional bagi pengguna dalam mengoperasikan SIMBADA secara efektif dan efisien. Sistem ini dirancang untuk mendukung tata kelola barang milik daerah yang transparan, akuntabel, dan sesuai dengan ketentuan peraturan perundang-undangan yang berlaku, khususnya Permendagri Nomor 108 Tahun 2016 tentang Penggolongan dan Kodefikasi Barang Milik Daerah.', {after:180}),
  p('Panduan ini mencakup seluruh aspek penggunaan sistem, mulai dari proses instalasi dan konfigurasi awal, panduan operasional harian, pengelolaan data aset, hingga pembuatan laporan. Setiap langkah dijelaskan secara sistematis disertai ilustrasi yang memudahkan pemahaman.', {after:180}),
  p('Kami menyadari bahwa panduan ini masih dapat disempurnakan. Masukan dan saran yang membangun sangat kami harapkan untuk perbaikan di masa mendatang. Semoga panduan ini bermanfaat dalam mendukung pengelolaan aset daerah yang lebih baik dan optimal.', {after:180}),
  br(),
  p('Hormat kami,', {after:120}),
  br(),
  p('Tim Pengembang SIMBADA', {bold:true, after:40}),
  p('Direktorat Sistem Informasi Pemerintahan', {after:40, color:C.gray}),
  p('Juni 2026', {after:0, color:C.lgray, italic:true}),
  pb(),
];

const bab1 = () => [
  h1('BAB 1 — PENDAHULUAN'),
  h2('1.1 Latar Belakang'),
  p('Pengelolaan Barang Milik Daerah (BMD) merupakan salah satu aspek kritis dalam tata kelola pemerintahan daerah yang baik (good governance). Inventarisasi aset yang akurat, terkini, dan mudah diakses menjadi prasyarat bagi perencanaan anggaran yang tepat sasaran, pengambilan keputusan pengadaan yang efisien, serta akuntabilitas pertanggungjawaban keuangan daerah kepada publik.'),
  p('SIMBADA (Sistem Informasi Manajemen Barang Daerah) hadir sebagai solusi digital terintegrasi yang dirancang khusus untuk memenuhi kebutuhan tersebut. Sistem ini mengimplementasikan seluruh siklus hidup aset pemerintah, mulai dari perencanaan pengadaan, pencatatan perolehan, monitoring kondisi dan lokasi, pengelolaan mutasi dan peminjaman, hingga proses penghapusan yang sesuai regulasi.', {after:180}),
  h2('1.2 Tujuan Sistem'),
  p('SIMBADA dikembangkan dengan tujuan utama sebagai berikut:'),
  new Paragraph({ numbering:{reference:'numbers',level:0}, children:[new TextRun({text:'Mewujudkan tertib administrasi Barang Milik Daerah melalui sistem pencatatan digital yang akurat dan terpadu.',font:'Arial',size:22})], spacing:{after:80} }),
  new Paragraph({ numbering:{reference:'numbers',level:0}, children:[new TextRun({text:'Menyediakan informasi aset yang real-time kepada seluruh pemangku kepentingan terkait, mulai dari operator barang, pimpinan OPD, hingga auditor.',font:'Arial',size:22})], spacing:{after:80} }),
  new Paragraph({ numbering:{reference:'numbers',level:0}, children:[new TextRun({text:'Mengoptimalkan proses bisnis pengelolaan aset melalui otomasi alur persetujuan (approval workflow) yang terstruktur.',font:'Arial',size:22})], spacing:{after:80} }),
  new Paragraph({ numbering:{reference:'numbers',level:0}, children:[new TextRun({text:'Mendukung penyusunan laporan aset yang akurat dan dapat diekspor untuk keperluan audit, rekonsiliasi, dan pelaporan kepada pemerintah pusat.',font:'Arial',size:22})], spacing:{after:180} }),
  h2('1.3 Ruang Lingkup'),
  p('SIMBADA dirancang untuk digunakan oleh seluruh Organisasi Perangkat Daerah (OPD) di lingkungan pemerintah daerah, termasuk namun tidak terbatas pada dinas, badan, kecamatan, kelurahan, serta unit pelaksana teknis. Sistem juga dapat diadaptasi untuk digunakan di instansi pemerintah lain seperti kampus negeri dan rumah sakit pemerintah.'),
  br(),
  featureTable([
    ['Dashboard & Statistik',   'Ringkasan real-time kondisi aset, trend pengadaan, dan notifikasi sistem',   'Semua Role'],
    ['Pendataan Aset',          'Input dan pengelolaan data aset lengkap dengan foto dan dokumen pendukung',    'Operator, Admin OPD'],
    ['Peminjaman Aset',         'Pengajuan, persetujuan, dan pengembalian aset dengan audit trail',            'Semua Role'],
    ['Mutasi Aset',             'Perpindahan aset antar ruangan, gedung, dan OPD',                            'Operator, Admin OPD, Pimpinan'],
    ['Penghapusan Aset',        'Penghapusan resmi aset dengan SK dan proses multi-approval',                 'Admin OPD, Pimpinan'],
    ['Laporan & Ekspor',        'Delapan jenis laporan yang dapat diekspor ke Excel dan dicetak',             'Semua Role (terbatas)'],
    ['Audit Trail',             'Log seluruh aktivitas pengguna dan perubahan data aset',                     'Auditor, Super Admin'],
    ['Manajemen Pengguna',      'CRUD pengguna, role assignment, dan pengaturan hak akses',                   'Super Admin, Admin OPD'],
  ]),
  pb(),
];

const bab2 = () => [
  h1('BAB 2 — INSTALASI DAN KONFIGURASI'),
  h2('2.1 Persyaratan Sistem'),
  p('Sebelum melakukan instalasi, pastikan komputer Anda memenuhi persyaratan teknis minimum berikut:'),
  br(),
  new Table({
    width:{ size:9026, type:WidthType.DXA },
    columnWidths:[2500,3026,3500],
    rows:[
      new TableRow({children:[cell('Komponen',{w:2500,bg:C.navy,bold:true,color:C.white}), cell('Minimum',{w:3026,bg:C.navy,bold:true,color:C.white}), cell('Direkomendasikan',{w:3500,bg:C.navy,bold:true,color:C.white})]}),
      new TableRow({children:[cell('Sistem Operasi',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('Windows 10 / Ubuntu 20.04',{w:3026,bg:'F8FAFC'}), cell('Windows 11 / Ubuntu 22.04',{w:3500,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Web Server',{w:2500,bold:true,color:C.navy}), cell('Apache 2.4 via XAMPP',{w:3026}), cell('Apache 2.4 terbaru',{w:3500})]}),
      new TableRow({children:[cell('PHP',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('PHP 8.1',{w:3026,bg:'F8FAFC'}), cell('PHP 8.3',{w:3500,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Database',{w:2500,bold:true,color:C.navy}), cell('MySQL 8.0',{w:3026}), cell('MySQL 8.0+',{w:3500})]}),
      new TableRow({children:[cell('RAM',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('4 GB',{w:3026,bg:'F8FAFC'}), cell('8 GB atau lebih',{w:3500,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Browser',{w:2500,bold:true,color:C.navy}), cell('Chrome 90+ / Firefox 88+',{w:3026}), cell('Chrome / Edge versi terbaru',{w:3500})]}),
    ],
  }),
  br(),
  h2('2.2 Instalasi di XAMPP (Windows)'),
  p('Ikuti langkah-langkah berikut secara berurutan untuk menginstal SIMBADA di lingkungan pengembangan lokal menggunakan XAMPP:'),
  br(),
  stepTable([
    [1, 'Unduh XAMPP versi terbaru dari situs resmi https://www.apachefriends.org dan jalankan installer. Pilih komponen Apache dan MySQL saat proses instalasi, kemudian klik Install.'],
    [2, 'Buka XAMPP Control Panel dari Start Menu. Klik tombol Start pada baris Apache dan MySQL. Pastikan keduanya berstatus hijau (Running) sebelum melanjutkan.'],
    [3, 'Salin folder simbada ke direktori C:\\xampp\\htdocs\\. Struktur akhir yang benar adalah C:\\xampp\\htdocs\\simbada\\.'],
    [4, 'Buka file C:\\xampp\\apache\\conf\\httpd.conf menggunakan Notepad atau text editor. Cari baris "#LoadModule rewrite_module" dan hapus tanda "#". Cari juga "AllowOverride None" dalam blok htdocs dan ubah menjadi "AllowOverride All". Simpan file.'],
    [5, 'Buka browser dan akses http://localhost/phpmyadmin. Klik tab Import, pilih file database/simbada_complete.sql dari folder proyek, lalu klik Go untuk mengimport database.'],
    [6, 'Salin file .env.example menjadi .env di folder root proyek. Buka file .env dan pastikan nilai DB_HOST=localhost, DB_NAME=simbada_db, DB_USER=root, DB_PASS=(kosongkan).'],
    [7, 'Buka browser dan akses http://localhost/simbada. Jika muncul halaman login SIMBADA, instalasi berhasil.'],
  ]),
  br(),
  infoBox('Catatan Penting', 'Jika terjadi error 404 setelah instalasi, pastikan mod_rewrite Apache sudah diaktifkan (langkah 4) dan file .htaccess ada di folder root proyek simbada.'),
  pb(),
];

const bab3 = (roleTitle) => [
  h1('BAB 3 — LOGIN DAN AUTENTIKASI'),
  h2('3.1 Mengakses Sistem'),
  p(`Untuk mengakses SIMBADA sebagai ${roleTitle}, buka browser web yang terpasang di komputer Anda dan ketikkan alamat URL sistem sesuai konfigurasi yang diberikan oleh administrator. Pada lingkungan pengembangan, URL defaultnya adalah http://localhost/simbada.`),
  br(),
  h2('3.2 Proses Login'),
  p('Halaman login SIMBADA menampilkan form autentikasi di sisi kanan layar. Lakukan langkah-langkah berikut untuk masuk ke sistem:'),
  br(),
  stepTable([
    [1, 'Pada kolom "Username / Email", masukkan username atau alamat email yang terdaftar pada akun Anda.'],
    [2, 'Pada kolom "Password", masukkan kata sandi akun Anda. Klik ikon mata di sebelah kanan kolom password untuk menampilkan atau menyembunyikan karakter kata sandi.'],
    [3, 'Centang kotak "Ingat saya" jika Anda ingin sesi login dipertahankan selama 120 menit tanpa perlu login ulang.'],
    [4, 'Klik tombol "Masuk ke Sistem" untuk memproses autentikasi.'],
    [5, 'Jika berhasil, Anda akan diarahkan ke halaman Dashboard utama. Jika gagal, sistem akan menampilkan pesan kesalahan yang menjelaskan alasan kegagalan.'],
  ]),
  br(),
  infoBox('Keamanan Akun', 'Akun akan dikunci otomatis selama 30 menit setelah 5 kali percobaan login yang gagal. Hubungi administrator sistem untuk membuka kunci lebih awal. Jangan bagikan password Anda kepada siapapun, termasuk sesama pegawai.'),
  br(),
  h2('3.3 Lupa Password'),
  p('Jika Anda lupa kata sandi, klik tautan "Lupa password?" yang terdapat di bawah kolom password pada halaman login. Masukkan alamat email yang terdaftar, kemudian sistem akan mengirimkan instruksi reset password ke email tersebut. Periksa folder Spam/Junk jika email tidak ditemukan di kotak masuk.'),
  pb(),
];

const bab4 = (roleTitle) => [
  h1('BAB 4 — PENGGUNAAN DASHBOARD'),
  h2('4.1 Tampilan Dashboard'),
  p(`Setelah login berhasil, ${roleTitle} akan melihat halaman Dashboard yang merupakan pusat informasi ringkasan sistem. Dashboard dirancang untuk memberikan gambaran menyeluruh tentang kondisi aset secara real-time.`),
  br(),
  h2('4.2 Panel Statistik'),
  p('Bagian atas dashboard menampilkan enam kartu statistik yang masing-masing menunjukkan angka penting:'),
  br(),
  new Table({
    width:{ size:9026, type:WidthType.DXA },
    columnWidths:[2500,6526],
    rows:[
      new TableRow({children:[cell('Kartu Statistik',{w:2500,bg:C.navy,bold:true,color:C.white}), cell('Informasi yang Ditampilkan',{w:6526,bg:C.navy,bold:true,color:C.white})]}),
      new TableRow({children:[cell('Total Aset',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('Jumlah seluruh aset yang terdaftar dalam sistem, tidak termasuk aset yang sudah dihapus.',{w:6526,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Nilai Perolehan',{w:2500,bold:true,color:C.navy}), cell('Total akumulasi nilai perolehan (harga beli) seluruh aset dalam satuan miliar rupiah.',{w:6526})]}),
      new TableRow({children:[cell('Sedang Dipinjam',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('Jumlah aset yang saat ini sedang dalam status dipinjam, disertai indikator keterlambatan jika ada.',{w:6526,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Perlu Perbaikan',{w:2500,bold:true,color:C.navy}), cell('Jumlah aset dengan kondisi Rusak Ringan atau Rusak Berat yang memerlukan tindakan perawatan.',{w:6526})]}),
      new TableRow({children:[cell('Pengadaan Tahun Ini',{w:2500,bg:'F8FAFC',bold:true,color:C.navy}), cell('Jumlah aset yang diperoleh pada tahun anggaran berjalan.',{w:6526,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Mutasi Pending',{w:2500,bold:true,color:C.navy}), cell('Jumlah pengajuan mutasi aset yang sedang menunggu persetujuan.',{w:6526})]}),
    ],
  }),
  br(),
  h2('4.3 Grafik dan Visualisasi'),
  p('Dashboard menampilkan dua grafik interaktif yang memudahkan analisis visual:'),
  p('Grafik Trend Pengadaan (batang + garis) menampilkan jumlah aset yang diadakan per tahun selama 5 tahun terakhir, disertai kurva nilai perolehan. Arahkan kursor ke batang grafik untuk melihat detail angka per tahun.', {indent:true, after:120}),
  p('Grafik Kondisi Aset (donat) menampilkan distribusi persentase aset berdasarkan kondisi fisiknya: Baik, Rusak Ringan, Rusak Berat, dan lainnya. Klik legenda untuk menyembunyikan atau menampilkan kategori tertentu.', {indent:true, after:180}),
  h2('4.4 Memperbarui Data Dashboard'),
  p('Klik tombol "Refresh" di sudut kanan atas halaman untuk memperbarui data dashboard secara manual. Dashboard juga akan memperbarui statistik utama secara otomatis setiap 5 menit.'),
  pb(),
];

const bab5_operator = () => [
  h1('BAB 5 — PENGELOLAAN DATA ASET'),
  h2('5.1 Menambah Aset Baru'),
  p('Penambahan aset baru dilakukan melalui menu Daftar Aset pada sidebar navigasi. Klik tombol "Tambah Aset" di sudut kanan atas halaman untuk membuka formulir pendataan aset.'),
  br(),
  h3('5.1.1 Mengisi Identitas Barang'),
  stepTable([
    [1, 'Isi "Nama Barang" dengan nama lengkap barang sesuai dokumen pengadaan (BAST/Faktur). Contoh: "Laptop Dell Latitude 5420 Intel i5".'],
    [2, 'Pilih "Kategori" yang sesuai dari dropdown. Kategori mengikuti kodefikasi Permendagri 108/2016. Contoh: Komputer, Kendaraan, Meja Kerja.'],
    [3, 'Isi "Merk", "Tipe", dan "Nomor Seri" sesuai label atau dokumen barang.'],
    [4, 'Isi "Kode Barang" sesuai kode BMD nasional (format: X.XX.XX.XX.XXX).'],
    [5, 'Pilih "Satuan" yang sesuai: Unit, Buah, Set, dan sebagainya.'],
    [6, 'Isi kolom "Spesifikasi Teknis" untuk barang elektronik atau kendaraan dengan detail teknis lengkap.'],
  ]),
  br(),
  h3('5.1.2 Mengisi Data Perolehan'),
  stepTable([
    [1, 'Isi "Tahun Perolehan" (4 digit tahun, contoh: 2024) dan "Tanggal Perolehan" (tanggal BAST).'],
    [2, 'Isi "Harga Perolehan" dengan angka tanpa titik atau koma. Sistem akan otomatis memformat angka.'],
    [3, 'Pilih "Sumber Dana" (APBD, APBN, Hibah, dll.).'],
    [4, 'Pilih "Vendor/Pemasok" dari daftar yang tersedia.'],
    [5, 'Isi "Nomor Dokumen" dengan nomor SPK, BAST, atau faktur.'],
  ]),
  br(),
  h3('5.1.3 Mengisi Lokasi dan Kondisi'),
  stepTable([
    [1, 'Pilih "Ruangan" tempat aset ditempatkan dari dropdown. Dropdown dikelompokkan berdasarkan lokasi/gedung.'],
    [2, 'Pilih "Kondisi Barang" yang sesuai dengan kondisi fisik saat ini: Baik, Rusak Ringan, atau Rusak Berat.'],
    [3, 'Upload foto barang dengan mengklik area pratinjau foto atau tombol "Pilih Foto". Format yang diterima: JPG, PNG, WebP.'],
    [4, 'Upload dokumen pendukung (BAST/Faktur/SK) melalui kolom dokumen di bagian bawah formulir.'],
    [5, 'Klik "Simpan Aset" untuk menyimpan data. Sistem akan otomatis menghasilkan Nomor Register unik.'],
  ]),
  br(),
  infoBox('Nomor Register Otomatis', 'SIMBADA akan menghasilkan Nomor Register secara otomatis menggunakan format: KODE_OPD-KODE_KATEGORI-TAHUN-URUTAN. Nomor ini bersifat unik dan tidak dapat diubah setelah aset disimpan. Contoh: BKAD-1302-2024-00023.'),
  br(),
  h2('5.2 Mengedit Data Aset'),
  p('Untuk mengedit data aset yang sudah tersimpan, akses daftar aset kemudian klik ikon pensil (edit) pada baris aset yang ingin diubah. Lakukan perubahan yang diperlukan, kemudian klik "Simpan Perubahan". Setiap perubahan akan otomatis dicatat dalam riwayat aset.'),
  br(),
  h2('5.3 Mengelola Peminjaman'),
  p('Pengajuan peminjaman dapat dilakukan dari dua titik: melalui menu Peminjaman → Ajukan Peminjaman, atau langsung dari halaman detail aset. Isi formulir dengan data peminjam, keperluan, tanggal pinjam, dan tanggal rencana kembali.'),
  p('Peminjaman yang telah diajukan akan berstatus "Pending" dan menunggu persetujuan dari Admin OPD atau Pimpinan. Setelah disetujui, status aset akan berubah otomatis menjadi "Dipinjam". Saat aset dikembalikan, operator barang memproses pengembalian melalui tombol undo (pengembalian) pada daftar peminjaman.', {after:180}),
  h2('5.4 Mencetak Label QR Code'),
  p('Setiap aset memiliki QR Code yang dapat dicetak sebagai label fisik yang ditempel pada barang. Klik menu tiga titik (⋮) pada baris aset di daftar, kemudian pilih "Cetak QR Code". Halaman cetak akan terbuka dalam tab baru. Gunakan Ctrl+P untuk mencetak.'),
  pb(),
];

const bab5_pimpinan = () => [
  h1('BAB 5 — FUNGSI APPROVAL DAN MONITORING'),
  h2('5.1 Persetujuan Peminjaman'),
  p('Sebagai Pimpinan, Anda memiliki wewenang untuk menyetujui atau menolak pengajuan peminjaman aset. Notifikasi pengajuan baru akan muncul di ikon lonceng di toolbar atas. Akses menu Peminjaman untuk melihat daftar pengajuan yang menunggu persetujuan (berstatus "Pending").'),
  br(),
  stepTable([
    [1, 'Klik tab "Pending" pada halaman Peminjaman untuk menampilkan hanya pengajuan yang membutuhkan tindakan.'],
    [2, 'Klik ikon centang hijau untuk menyetujui, atau ikon X merah untuk menolak pengajuan.'],
    [3, 'Pada dialog konfirmasi, Anda dapat menambahkan catatan yang akan tersampaikan kepada peminjam.'],
    [4, 'Klik "Ya, Setujui" atau "Ya, Tolak" untuk mengeksekusi keputusan.'],
    [5, 'Peminjam akan mendapatkan notifikasi otomatis mengenai keputusan persetujuan.'],
  ]),
  br(),
  h2('5.2 Persetujuan Mutasi Aset'),
  p('Pengajuan mutasi aset yang sudah dibuat oleh operator barang akan masuk ke antrian persetujuan Anda. Proses persetujuan mutasi mengikuti alur yang sama dengan peminjaman, yaitu melalui menu Mutasi → tab Pending.'),
  br(),
  h2('5.3 Monitoring Dashboard'),
  p('Halaman Dashboard menyediakan informasi ringkas yang relevan untuk pimpinan, termasuk total nilai aset dalam rupiah, jumlah aset yang sedang dipinjam, dan tren pengadaan. Gunakan informasi ini sebagai bahan pertimbangan dalam pengambilan keputusan terkait pengadaan dan pengelolaan aset.'),
  pb(),
];

const bab6 = (roleTitle) => [
  h1('BAB 6 — LAPORAN DAN EKSPOR'),
  h2('6.1 Mengakses Modul Laporan'),
  p('Modul Laporan dapat diakses melalui menu "Laporan" pada sidebar navigasi. Halaman ini menampilkan delapan jenis laporan yang tersedia dalam bentuk kartu navigasi.'),
  br(),
  h2('6.2 Jenis Laporan yang Tersedia'),
  br(),
  new Table({
    width:{ size:9026, type:WidthType.DXA },
    columnWidths:[2800,6226],
    rows:[
      new TableRow({children:[cell('Jenis Laporan',{w:2800,bg:C.navy,bold:true,color:C.white}), cell('Informasi yang Dicakup',{w:6226,bg:C.navy,bold:true,color:C.white})]}),
      new TableRow({children:[cell('Laporan per Kategori',{w:2800,bg:'F8FAFC',bold:true,color:C.navy}), cell('Rekap jumlah dan nilai aset dikelompokkan per kategori dan sub-kategori sesuai Permendagri 108/2016.',{w:6226,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Laporan Kondisi',{w:2800,bold:true,color:C.navy}), cell('Distribusi aset berdasarkan kondisi fisik: Baik, Rusak Ringan, dan Rusak Berat.',{w:6226})]}),
      new TableRow({children:[cell('Laporan per Ruangan',{w:2800,bg:'F8FAFC',bold:true,color:C.navy}), cell('Rekap aset berdasarkan lokasi fisik, menampilkan jumlah dan nilai aset per ruangan.',{w:6226,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Laporan per Tahun',{w:2800,bold:true,color:C.navy}), cell('Tren pengadaan aset per tahun perolehan beserta nilai perolehan dan penyusutan yang telah terjadi.',{w:6226})]}),
      new TableRow({children:[cell('Laporan Peminjaman',{w:2800,bg:'F8FAFC',bold:true,color:C.navy}), cell('Riwayat transaksi peminjaman dalam periode tertentu, mencakup status dan informasi keterlambatan.',{w:6226,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Laporan Mutasi',{w:2800,bold:true,color:C.navy}), cell('Rekap perpindahan aset antar ruangan, gedung, dan OPD lengkap dengan status persetujuan.',{w:6226})]}),
      new TableRow({children:[cell('Laporan Penghapusan',{w:2800,bg:'F8FAFC',bold:true,color:C.navy}), cell('Daftar aset yang telah dihapuskan beserta dasar hukum, nilai sisa, dan cara penghapusan yang dilakukan.',{w:6226,bg:'F8FAFC'})]}),
      new TableRow({children:[cell('Laporan Audit',{w:2800,bold:true,color:C.navy}), cell('Rekap hasil audit internal dan eksternal termasuk temuan, rekomendasi, dan tindak lanjut.',{w:6226})]}),
    ],
  }),
  br(),
  h2('6.3 Mengekspor Laporan'),
  stepTable([
    [1, 'Pilih jenis laporan yang ingin diekspor dari halaman menu Laporan.'],
    [2, 'Jika laporan memiliki filter tanggal atau parameter lain, sesuaikan terlebih dahulu.'],
    [3, 'Klik tombol "Export CSV" di sudut kanan atas halaman laporan.'],
    [4, 'File CSV akan terunduh otomatis ke folder Downloads komputer Anda.'],
    [5, 'Buka file menggunakan Microsoft Excel. Jika karakter Indonesia tidak terbaca, pilih Encoding UTF-8 saat membuka file.'],
  ]),
  br(),
  infoBox('Format Ekspor', 'File CSV yang dihasilkan sudah dilengkapi BOM (Byte Order Mark) UTF-8 agar karakter Indonesia seperti huruf berdiakritik dan nama OPD tampil dengan benar saat dibuka di Microsoft Excel tanpa konfigurasi tambahan.'),
  pb(),
];

const bab7 = () => [
  h1('BAB 7 — TROUBLESHOOTING'),
  h2('7.1 Masalah Login'),
  br(),
  new Table({
    width:{ size:9026, type:WidthType.DXA },
    columnWidths:[3000,6026],
    rows:[
      new TableRow({children:[cell('Masalah',{w:3000,bg:C.navy,bold:true,color:C.white}), cell('Solusi',{w:6026,bg:C.navy,bold:true,color:C.white})]}),
      new TableRow({children:[cell('Password ditolak padahal sudah benar',{w:3000,bg:'FEF2F2',color:C.danger}), cell('Periksa apakah Caps Lock aktif. Pastikan tidak ada spasi di awal atau akhir password. Coba gunakan tombol mata untuk melihat password.',{w:6026,bg:'FEF2F2'})]}),
      new TableRow({children:[cell('Akun terkunci',{w:3000,color:C.warning}), cell('Tunggu 30 menit untuk kunci terbuka otomatis, atau hubungi administrator untuk membuka kunci secara manual melalui menu Manajemen Pengguna.',{w:6026})]}),
      new TableRow({children:[cell('Halaman login tidak dapat diakses',{w:3000,bg:'FEF2F2',color:C.danger}), cell('Pastikan XAMPP/web server dalam keadaan aktif. Cek URL yang digunakan sudah benar. Bersihkan cache browser (Ctrl+Shift+Del).',{w:6026,bg:'FEF2F2'})]}),
      new TableRow({children:[cell('Session tiba-tiba berakhir',{w:3000,color:C.warning}), cell('Sesi otomatis berakhir setelah 120 menit tidak aktif. Simpan pekerjaan secara berkala. Login kembali untuk melanjutkan.',{w:6026})]}),
    ],
  }),
  br(),
  h2('7.2 Masalah Upload File'),
  br(),
  new Table({
    width:{ size:9026, type:WidthType.DXA },
    columnWidths:[3000,6026],
    rows:[
      new TableRow({children:[cell('Masalah',{w:3000,bg:C.navy,bold:true,color:C.white}), cell('Solusi',{w:6026,bg:C.navy,bold:true,color:C.white})]}),
      new TableRow({children:[cell('Ukuran file terlalu besar',{w:3000,bg:'FEF2F2',color:C.danger}), cell('Kompres foto menggunakan aplikasi seperti TinyPNG (online) sebelum upload. Batas ukuran file foto adalah 5 MB.',{w:6026,bg:'FEF2F2'})]}),
      new TableRow({children:[cell('Tipe file tidak diizinkan',{w:3000,color:C.warning}), cell('Gunakan format JPG atau PNG untuk foto, dan PDF untuk dokumen. Format lain tidak diterima untuk keamanan sistem.',{w:6026})]}),
      new TableRow({children:[cell('Upload gagal tanpa pesan error',{w:3000,bg:'FEF2F2',color:C.danger}), cell('Hubungi administrator untuk memeriksa kapasitas penyimpanan server dan izin folder uploads.',{w:6026,bg:'FEF2F2'})]}),
    ],
  }),
  br(),
  h2('7.3 Masalah Tampilan'),
  p('Jika halaman tidak menampilkan data atau tampilan kacau, lakukan langkah berikut: bersihkan cache browser dengan menekan Ctrl+Shift+R (hard refresh), atau buka halaman dalam mode Incognito untuk menguji tanpa cache. Jika masalah berlanjut, laporkan ke administrator sistem.'),
  pb(),
];

const bab8 = () => [
  h1('BAB 8 — PERTANYAAN UMUM (FAQ)'),
  br(),
  h2('Q: Bagaimana cara mengetahui apakah saya memiliki akses ke fitur tertentu?'),
  p('Fitur yang tidak dapat Anda akses akan disembunyikan secara otomatis dari menu navigasi. Hak akses ditentukan oleh role yang ditetapkan administrator untuk akun Anda. Hubungi administrator untuk meminta penambahan akses jika diperlukan.'),
  br(),
  h2('Q: Apakah data yang sudah dihapus dapat dikembalikan?'),
  p('SIMBADA menggunakan mekanisme "soft delete", artinya data yang dihapus tidak langsung hilang dari database. Administrator sistem dapat memulihkan data dalam waktu 30 hari setelah penghapusan. Setelah itu, data dianggap terhapus permanen. Hubungi administrator segera jika ada penghapusan tidak sengaja.'),
  br(),
  h2('Q: Bagaimana jika kondisi aset berubah setelah dicatat?'),
  p('Edit data aset melalui ikon pensil pada baris aset yang bersangkutan, kemudian ubah nilai di kolom "Kondisi Barang". Perubahan ini akan otomatis dicatat dalam riwayat aset beserta timestamp dan identitas pengguna yang melakukan perubahan.'),
  br(),
  h2('Q: Apakah SIMBADA bisa diakses dari smartphone?'),
  p('Ya, SIMBADA mendukung akses dari smartphone dan tablet. Tampilan akan secara otomatis menyesuaikan ukuran layar (responsive). SIMBADA juga mendukung Progressive Web App (PWA), yang memungkinkan Anda "menginstal" aplikasi ke layar utama smartphone tanpa mengunduh dari Play Store.'),
  br(),
  h2('Q: Bagaimana cara mengajukan peminjaman dari perangkat mobile?'),
  p('Buka SIMBADA di browser mobile, masuk ke menu Peminjaman, kemudian ketuk tombol "Ajukan Peminjaman". Formulir yang sama dengan versi desktop akan tampil dalam tampilan yang dioptimalkan untuk layar kecil.'),
  br(),
  h2('Q: Apakah ada batas jumlah aset yang dapat didaftarkan?'),
  p('Tidak ada batas jumlah aset. Sistem dirancang untuk menangani puluhan ribu record aset tanpa penurunan kinerja yang signifikan, berkat penggunaan pagination server-side dan indexing database yang dioptimalkan.'),
  br(),
  h2('Q: Siapa yang dapat dihubungi jika sistem mengalami gangguan?'),
  p('Hubungi administrator sistem melalui email admin@simbada.go.id atau melalui telepon internal Ext. 115 pada hari dan jam kerja. Untuk gangguan di luar jam kerja, gunakan email dengan subjek "[URGENT] SIMBADA Down" agar ditangani dengan prioritas tinggi.'),
  pb(),
];

// ── Generator per Buku ───────────────────────────────────────────

function buildManual(roleTitle, roleSlug, roleColor, bab5Content) {
  const allContent = [
    ...coverPage(roleTitle, roleColor),
    ...katapengantar(roleTitle),
    ...bab1(),
    ...bab2(),
    ...bab3(roleTitle),
    ...bab4(roleTitle),
    ...bab5Content(),
    ...bab6(roleTitle),
    ...bab7(),
    ...bab8(),
  ];

  return new Document({
    numbering: {
      config: [
        { reference:'numbers', levels:[{ level:0, format:LevelFormat.DECIMAL, text:"%1.", alignment:AlignmentType.LEFT, style:{paragraph:{indent:{left:720,hanging:360}}} }] },
        { reference:'bullets',  levels:[{ level:0, format:LevelFormat.BULLET,  text:"•",  alignment:AlignmentType.LEFT, style:{paragraph:{indent:{left:720,hanging:360}}} }] },
      ]
    },
    styles: {
      default: { document: { run: { font:'Arial', size:22 } } },
      paragraphStyles: [
        { id:'Heading1', name:'Heading 1', basedOn:'Normal', next:'Normal', quickFormat:true,
          run:{ size:36, bold:true, font:'Arial', color:C.navy },
          paragraph:{ spacing:{before:480,after:200}, outlineLevel:0 } },
        { id:'Heading2', name:'Heading 2', basedOn:'Normal', next:'Normal', quickFormat:true,
          run:{ size:28, bold:true, font:'Arial', color:C.blue },
          paragraph:{ spacing:{before:320,after:160}, outlineLevel:1 } },
        { id:'Heading3', name:'Heading 3', basedOn:'Normal', next:'Normal', quickFormat:true,
          run:{ size:24, bold:true, font:'Arial', color:C.gray },
          paragraph:{ spacing:{before:240,after:120}, outlineLevel:2 } },
      ]
    },
    sections: [{
      properties: {
        page: {
          size:   { width:11906, height:16838 },
          margin: { top:1440, right:1260, bottom:1440, left:1440 }
        }
      },
      headers: {
        default: new Header({ children: [new Paragraph({
          border: { bottom:{ style:BorderStyle.SINGLE, size:4, color:'E2E8F0', space:1 } },
          children: [
            new TextRun({ text:'SIMBADA — Panduan ', font:'Arial', size:18, color:C.lgray }),
            new TextRun({ text:`${roleTitle}`, font:'Arial', size:18, bold:true, color:C.navy }),
          ]
        })] })
      },
      footers: {
        default: new Footer({ children: [new Paragraph({
          border: { top:{ style:BorderStyle.SINGLE, size:4, color:'E2E8F0', space:1 } },
          tabStops: [{ type:TabStopType.RIGHT, position:9026 }],
          children: [
            new TextRun({ text:'RAHASIA INTERNAL — Hak Cipta © 2026 SIMBADA', font:'Arial', size:18, color:C.lgray }),
            new TextRun({ text:'\t', font:'Arial', size:18 }),
            new TextRun({ text:'Halaman ', font:'Arial', size:18, color:C.lgray }),
            new PageNumber({ start:1 }),
          ]
        })] })
      },
      children: allContent,
    }]
  });
}

// ── Generate semua buku panduan ──────────────────────────────────

const manuals = [
  { role:'Super Admin',     slug:'super-admin',     color:C.navy,    bab5:bab5_operator },
  { role:'Admin OPD',       slug:'admin-opd',        color:C.blue,    bab5:bab5_operator },
  { role:'Operator Barang', slug:'operator-barang',  color:C.teal,    bab5:bab5_operator },
  { role:'Auditor',         slug:'auditor',           color:C.warning, bab5:bab5_pimpinan },
  { role:'Pimpinan',        slug:'pimpinan',          color:'7C3AED',  bab5:bab5_pimpinan },
  { role:'Pegawai',         slug:'pegawai',           color:C.gray,    bab5:bab5_operator },
];

(async () => {
  const outDir = '/mnt/user-data/outputs';
  if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive:true });

  for (const m of manuals) {
    const doc  = buildManual(m.role, m.slug, m.color, m.bab5);
    const buf  = await Packer.toBuffer(doc);
    const file = `${outDir}/Panduan_SIMBADA_${m.slug}.docx`;
    fs.writeFileSync(file, buf);
    console.log(`  Generated: ${file}`);
  }

  console.log('\nSemua buku panduan berhasil dibuat!');
})();
