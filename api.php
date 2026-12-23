<?php
// =====================================================================
// API JSON — Sistem Uang Kas PSHT Rayon Kemuning
// Publik (tanpa login) : action=session, action=data (hanya baca)
// Admin (login)        : semua aksi tulis, wajib header X-CSRF-Token
// Kompatibel PHP 7.4 – 8.x, MySQL 5.7+/MariaDB 10.3+
// =====================================================================

require __DIR__ . '/config.php';
date_default_timezone_set(APP_TIMEZONE);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
session_name('KASPSHT');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $https,
]);
session_start();

// ---------------------------------------------------------------- Helper
function out(array $data, int $code = 200)
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(string $msg, int $code = 400)
{
    out(['ok' => false, 'error' => $msg], $code);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            error_log('[kas-psht] koneksi DB gagal: ' . $e->getMessage());
            fail('Tidak dapat terhubung ke database. Periksa pengaturan di config.php dan pastikan MySQL menyala.', 500);
        }
    }
    return $pdo;
}

function body(): array
{
    static $b = null;
    if ($b === null) {
        $raw = file_get_contents('php://input');
        $b = $raw ? json_decode($raw, true) : [];
        if (!is_array($b)) $b = [];
    }
    return $b;
}

function slen(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function isAdmin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function requirePost()
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') fail('Metode tidak diizinkan.', 405);
}

function requireAdmin()
{
    requirePost();
    if (!isAdmin()) fail('Sesi admin berakhir. Silakan masuk lagi.', 401);
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals(csrf(), $token)) fail('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.', 403);
}

function txt($v, int $max, string $label, bool $required = false)
{
    $v = trim((string)($v ?? ''));
    if ($v === '') {
        if ($required) fail($label . ' wajib diisi.');
        return null;
    }
    if (slen($v) > $max) fail($label . ' maksimal ' . $max . ' karakter.');
    return $v;
}

function tgl($v, string $label, bool $required = true)
{
    $v = trim((string)($v ?? ''));
    if ($v === '') {
        if ($required) fail($label . ' wajib diisi.');
        return null;
    }
    $d = DateTime::createFromFormat('Y-m-d', $v);
    if (!$d || $d->format('Y-m-d') !== $v) fail($label . ' tidak valid.');
    return $v;
}

function angka($v, string $label, int $min = 1): int
{
    if (!is_numeric($v)) fail($label . ' harus berupa angka.');
    $n = (int)round((float)$v);
    if ($n < $min) fail($label . ($min > 0 ? ' harus lebih dari 0.' : ' tidak boleh negatif.'));
    if ($n > 999999999999) fail($label . ' terlalu besar.');
    return $n;
}

function idv($v, bool $required = false)
{
    if ($v === null || $v === '') {
        if ($required) fail('ID data tidak valid.');
        return null;
    }
    if (!ctype_digit((string)$v)) fail('ID data tidak valid.');
    return (int)$v;
}

function pilih($v, array $boleh, string $label): string
{
    if (!in_array($v, $boleh, true)) fail($label . ' tidak valid.');
    return $v;
}

function one(string $sql, array $p = [])
{
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st->fetch();
}

function run(string $sql, array $p = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st;
}

function dbError(PDOException $e)
{
    $code = isset($e->errorInfo[1]) ? (int)$e->errorInfo[1] : 0;
    if ($code === 1062) fail('Data sudah ada (duplikat). Periksa kembali isian Anda.', 409);
    if ($code === 1451) fail('Data ini masih dipakai oleh data lain, jadi tidak bisa dihapus.', 409);
    if ($code === 1452) fail('Data terkait (kategori/anggota) tidak ditemukan.', 400);
    if ($code === 1146) fail('Tabel belum ada. Import file database.sql terlebih dahulu.', 500);
    error_log('[kas-psht] ' . $e->getMessage());
    fail('Terjadi kesalahan database. Silakan coba lagi.', 500);
}

function clientIp(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

// Validasi daftar bulan (format YYYY-MM-01), unik & urut
function parsePeriode($list, int $max): array
{
    if (!is_array($list) || !$list) fail('Pilih minimal satu bulan.');
    $list = array_values(array_unique(array_map('strval', $list)));
    if (count($list) > $max) fail('Maksimal ' . $max . ' bulan sekali catat.');
    foreach ($list as $p) {
        tgl($p, 'Periode');
        if (substr($p, 8, 2) !== '01') fail('Periode tidak valid.');
    }
    sort($list);
    return $list;
}

// Simpan gambar unggahan (JPG/PNG/WEBP, maks 5 MB) dengan nama acak. Mengembalikan path relatif.
function simpanGambar($f, string $sub, string $prefix): string
{
    if (!is_array($f) || !isset($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) fail('Foto wajib diunggah (atau ukurannya terlalu besar).');
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) fail('Ukuran foto terlalu besar (maks. 5 MB).');
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) fail('Gagal mengunggah foto. Coba lagi.');
    if ($f['size'] > 5 * 1024 * 1024) fail('Ukuran foto terlalu besar (maks. 5 MB).');
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($ext[$info[2]])) fail('File harus berupa gambar JPG, PNG, atau WEBP.');
    $dir = __DIR__ . '/uploads/' . $sub;
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) fail('Folder uploads tidak bisa dibuat. Periksa izin folder di server.', 500);
    $name = $prefix . date('Ymd') . '-' . bin2hex(random_bytes(12)) . '.' . $ext[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) fail('Gagal menyimpan foto. Periksa izin folder uploads.', 500);
    return 'uploads/' . $sub . '/' . $name;
}

// Catat iuran: satu transaksi pemasukan + satu baris iuran per bulan. Pemanggil yang mengatur transaksi DB.
function catatIuran(int $angId, string $nama, array $periode, int $nominal, string $tgl, string $akhiran = '')
{
    global $BULAN;
    $pdo = db();
    $k = one("SELECT id FROM kategori WHERE sistem = 1 AND jenis = 'pemasukan' ORDER BY id LIMIT 1");
    if ($k) {
        $katId = (int)$k['id'];
    } else {
        run("INSERT INTO kategori (nama, jenis, sistem) VALUES ('Iuran Bulanan', 'pemasukan', 1) ON DUPLICATE KEY UPDATE sistem = 1, id = LAST_INSERT_ID(id)");
        $katId = (int)$pdo->lastInsertId();
    }
    foreach ($periode as $p) {
        $ket = 'Iuran ' . $BULAN[(int)substr($p, 5, 2) - 1] . ' ' . substr($p, 0, 4) . ' - ' . $nama . $akhiran;
        run("INSERT INTO transaksi (tanggal, jenis, kategori_id, nominal, keterangan, anggota_id) VALUES (?, 'pemasukan', ?, ?, ?, ?)", [$tgl, $katId, $nominal, $ket, $angId]);
        $trxId = (int)$pdo->lastInsertId();
        run('INSERT INTO iuran (anggota_id, periode, nominal, tanggal_bayar, transaksi_id) VALUES (?, ?, ?, ?, ?)', [$angId, $p, $nominal, $tgl, $trxId]);
    }
}

$BULAN = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// ---------------------------------------------------------------- Router
$action = isset($_GET['action']) ? (string)$_GET['action'] : '';
$in = body();

try {
    switch ($action) {

        // ---- status sesi (publik)
        case 'session':
            $jumlahAdmin = (int)db()->query('SELECT COUNT(*) FROM admin')->fetchColumn();
            out([
                'ok'          => true,
                'admin'       => isAdmin(),
                'username'    => isAdmin() ? $_SESSION['admin_username'] : null,
                'csrf'        => csrf(),
                'needs_setup' => $jumlahAdmin === 0,
            ]);

        // ---- semua data untuk ditampilkan (publik; no HP hanya untuk admin)
        case 'data':
            $pdo = db();
            $kolomAnggota = isAdmin()
                ? 'id, nia, nama, tingkatan, no_hp, status, tanggal_gabung'
                : 'id, nia, nama, tingkatan, status, tanggal_gabung';
            $p = $pdo->query('SELECT id, nama_organisasi, cabang, ranting, rayon, nominal_iuran_default, nama_bendahara FROM pengaturan WHERE id = 1')->fetch();
            $pb = $pdo->query('SELECT aktif, qris_file, info FROM pengaturan_bayar WHERE id = 1')->fetch();
            $data = [
                'pengaturan' => $p ?: null,
                'kategori'   => $pdo->query('SELECT id, nama, jenis, sistem FROM kategori ORDER BY nama')->fetchAll(),
                'anggota'    => $pdo->query("SELECT $kolomAnggota FROM anggota ORDER BY nama")->fetchAll(),
                'transaksi'  => $pdo->query('SELECT id, tanggal, jenis, kategori_id, nominal, keterangan, anggota_id, created_at FROM transaksi ORDER BY tanggal DESC, id DESC')->fetchAll(),
                'iuran'      => $pdo->query('SELECT id, anggota_id, periode, nominal, tanggal_bayar, transaksi_id FROM iuran')->fetchAll(),
                'bayar'      => $pb ? ['aktif' => (int)$pb['aktif'] === 1, 'qris_url' => $pb['qris_file'], 'info' => $pb['info']] : null,
                'menunggu'   => $pdo->query("SELECT anggota_id, periode FROM pembayaran WHERE status = 'menunggu'")->fetchAll(),
            ];
            if (isAdmin()) {
                $kolom = 'id, anggota_id, periode, jumlah_bulan, nominal_per_bulan, total, metode, tanggal_transfer, catatan, status, alasan_tolak, created_at, diproses_at';
                $data['pembayaran'] = array_merge(
                    $pdo->query("SELECT $kolom FROM pembayaran WHERE status = 'menunggu' ORDER BY created_at")->fetchAll(),
                    $pdo->query("SELECT $kolom FROM pembayaran WHERE status <> 'menunggu' ORDER BY diproses_at DESC LIMIT 30")->fetchAll()
                );
            }
            out(['ok' => true, 'admin' => isAdmin(), 'data' => $data]);

        // ---- buat admin pertama (hanya jika belum ada admin sama sekali)
        case 'setup':
            requirePost();
            $tok = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!is_string($tok) || !hash_equals(csrf(), $tok)) fail('Token keamanan tidak valid. Muat ulang halaman.', 403);
            if ((int)db()->query('SELECT COUNT(*) FROM admin')->fetchColumn() > 0) fail('Akun admin sudah dibuat sebelumnya. Silakan masuk.', 403);
            $username = txt($in['username'] ?? '', 50, 'Username', true);
            if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) fail('Username hanya boleh huruf, angka, titik, garis bawah, atau strip (min. 3 karakter).');
            $pass = (string)($in['password'] ?? '');
            if (strlen($pass) < 8) fail('Kata sandi minimal 8 karakter.');
            $nama = txt($in['nama'] ?? '', 100, 'Nama');
            run('INSERT INTO admin (username, nama, password_hash) VALUES (?, ?, ?)', [$username, $nama, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)db()->lastInsertId();
            $_SESSION['admin_username'] = $username;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            out(['ok' => true, 'username' => $username, 'csrf' => $_SESSION['csrf']]);

        // ---- login admin
        case 'login':
            requirePost();
            $gagal = $_SESSION['login_gagal'] ?? ['n' => 0, 't' => 0];
            if ($gagal['n'] >= 5 && time() - $gagal['t'] < 300) {
                fail('Terlalu banyak percobaan gagal. Coba lagi dalam 5 menit.', 429);
            }
            $username = trim((string)($in['username'] ?? ''));
            $pass = (string)($in['password'] ?? '');
            if ($username === '' || $pass === '') fail('Username dan kata sandi wajib diisi.');
            $a = one('SELECT id, username, password_hash FROM admin WHERE username = ?', [$username]);
            if (!$a || !password_verify($pass, $a['password_hash'])) {
                $n = (time() - $gagal['t'] >= 300) ? 1 : $gagal['n'] + 1;
                $_SESSION['login_gagal'] = ['n' => $n, 't' => time()];
                usleep(400000);
                fail('Username atau kata sandi salah.', 401);
            }
            if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
                run('UPDATE admin SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $a['id']]);
            }
            session_regenerate_id(true);
            unset($_SESSION['login_gagal']);
            $_SESSION['admin_id'] = (int)$a['id'];
            $_SESSION['admin_username'] = $a['username'];
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            out(['ok' => true, 'username' => $a['username'], 'csrf' => $_SESSION['csrf']]);

        // ---- logout
        case 'logout':
            requirePost();
            $_SESSION = [];
            session_regenerate_id(true);
            out(['ok' => true, 'csrf' => csrf()]);

        // ---- ganti kata sandi admin
        case 'ganti_password':
            requireAdmin();
            $lama = (string)($in['lama'] ?? '');
            $baru = (string)($in['baru'] ?? '');
            if (strlen($baru) < 8) fail('Kata sandi baru minimal 8 karakter.');
            $a = one('SELECT password_hash FROM admin WHERE id = ?', [$_SESSION['admin_id']]);
            if (!$a || !password_verify($lama, $a['password_hash'])) fail('Kata sandi lama salah.');
            run('UPDATE admin SET password_hash = ? WHERE id = ?', [password_hash($baru, PASSWORD_DEFAULT), $_SESSION['admin_id']]);
            out(['ok' => true]);

        // ---- tambah / ubah data
        case 'save':
            requireAdmin();
            $table = (string)($in['table'] ?? '');
            $row = isset($in['row']) && is_array($in['row']) ? $in['row'] : [];
            $id = idv($row['id'] ?? null);

            if ($table === 'transaksi') {
                $jenis = pilih($row['jenis'] ?? '', ['pemasukan', 'pengeluaran'], 'Jenis transaksi');
                $tanggal = tgl($row['tanggal'] ?? '', 'Tanggal');
                $nominal = angka($row['nominal'] ?? '', 'Nominal');
                $katId = idv($row['kategori_id'] ?? null, true);
                $ket = txt($row['keterangan'] ?? '', 200, 'Keterangan', true);
                $angId = idv($row['anggota_id'] ?? null);
                $k = one('SELECT jenis, sistem FROM kategori WHERE id = ?', [$katId]);
                if (!$k) fail('Kategori tidak ditemukan.');
                if ($k['jenis'] !== $jenis) fail('Kategori tidak sesuai dengan jenis transaksi.');
                if ($angId !== null && !one('SELECT id FROM anggota WHERE id = ?', [$angId])) fail('Anggota tidak ditemukan.');
                if ((int)$k['sistem'] === 1) fail('Iuran dicatat melalui menu Iuran.');
                if ($id) {
                    if (!one('SELECT id FROM transaksi WHERE id = ?', [$id])) fail('Data tidak ditemukan.', 404);
                    if (one('SELECT id FROM iuran WHERE transaksi_id = ?', [$id])) fail('Transaksi iuran dikelola dari menu Iuran.');
                    run('UPDATE transaksi SET jenis = ?, tanggal = ?, nominal = ?, kategori_id = ?, keterangan = ?, anggota_id = ? WHERE id = ?', [$jenis, $tanggal, $nominal, $katId, $ket, $angId, $id]);
                } else {
                    run('INSERT INTO transaksi (jenis, tanggal, nominal, kategori_id, keterangan, anggota_id) VALUES (?, ?, ?, ?, ?, ?)', [$jenis, $tanggal, $nominal, $katId, $ket, $angId]);
                    $id = (int)db()->lastInsertId();
                }
                out(['ok' => true, 'id' => $id]);
            }

            if ($table === 'anggota') {
                $nia = txt($row['nia'] ?? '', 40, 'NIA', true);
                $nama = txt($row['nama'] ?? '', 100, 'Nama', true);
                $ting = txt($row['tingkatan'] ?? '', 40, 'Tingkatan');
                $hp = txt($row['no_hp'] ?? '', 20, 'No. HP');
                $status = pilih($row['status'] ?? 'aktif', ['aktif', 'nonaktif'], 'Status');
                $gabung = tgl($row['tanggal_gabung'] ?? '', 'Tanggal bergabung', false);
                if ($id) {
                    if (!one('SELECT id FROM anggota WHERE id = ?', [$id])) fail('Data tidak ditemukan.', 404);
                    run('UPDATE anggota SET nia = ?, nama = ?, tingkatan = ?, no_hp = ?, status = ?, tanggal_gabung = ? WHERE id = ?', [$nia, $nama, $ting, $hp, $status, $gabung, $id]);
                } else {
                    run('INSERT INTO anggota (nia, nama, tingkatan, no_hp, status, tanggal_gabung) VALUES (?, ?, ?, ?, ?, ?)', [$nia, $nama, $ting, $hp, $status, $gabung]);
                    $id = (int)db()->lastInsertId();
                }
                out(['ok' => true, 'id' => $id]);
            }

            if ($table === 'kategori') {
                $nama = txt($row['nama'] ?? '', 60, 'Nama kategori', true);
                $jenis = pilih($row['jenis'] ?? '', ['pemasukan', 'pengeluaran'], 'Jenis');
                if ($id) {
                    $k = one('SELECT jenis, sistem FROM kategori WHERE id = ?', [$id]);
                    if (!$k) fail('Data tidak ditemukan.', 404);
                    if ((int)$k['sistem'] === 1) fail('Kategori sistem tidak bisa diubah.');
                    if ($k['jenis'] !== $jenis && one('SELECT id FROM transaksi WHERE kategori_id = ? LIMIT 1', [$id])) fail('Jenis tidak bisa diubah karena kategori sudah dipakai transaksi.');
                    run('UPDATE kategori SET nama = ?, jenis = ? WHERE id = ?', [$nama, $jenis, $id]);
                } else {
                    run('INSERT INTO kategori (nama, jenis) VALUES (?, ?)', [$nama, $jenis]);
                    $id = (int)db()->lastInsertId();
                }
                out(['ok' => true, 'id' => $id]);
            }
            fail('Tabel tidak dikenal.');

        // ---- hapus data
        case 'delete':
            requireAdmin();
            $table = (string)($in['table'] ?? '');
            $id = idv($in['id'] ?? null, true);
            if (!in_array($table, ['transaksi', 'anggota', 'kategori', 'iuran'], true)) fail('Tabel tidak dikenal.');
            if ($table === 'kategori') {
                $k = one('SELECT sistem FROM kategori WHERE id = ?', [$id]);
                if ($k && (int)$k['sistem'] === 1) fail('Kategori sistem tidak bisa dihapus.');
            }
            $st = run("DELETE FROM $table WHERE id = ?", [$id]);
            if ($st->rowCount() === 0) fail('Data tidak ditemukan (mungkin sudah dihapus).', 404);
            out(['ok' => true]);

        // ---- simpan pengaturan
        case 'pengaturan':
            requireAdmin();
            $org = txt($in['nama_organisasi'] ?? '', 100, 'Nama organisasi', true);
            $cab = txt($in['cabang'] ?? '', 60, 'Cabang');
            $ran = txt($in['ranting'] ?? '', 60, 'Ranting');
            $ray = txt($in['rayon'] ?? '', 60, 'Rayon');
            $nom = angka($in['nominal_iuran_default'] ?? 0, 'Nominal iuran', 0);
            $ben = txt($in['nama_bendahara'] ?? '', 100, 'Nama bendahara');
            run('INSERT INTO pengaturan (id, nama_organisasi, cabang, ranting, rayon, nominal_iuran_default, nama_bendahara)
                 VALUES (1, ?, ?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE nama_organisasi = VALUES(nama_organisasi), cabang = VALUES(cabang), ranting = VALUES(ranting),
                   rayon = VALUES(rayon), nominal_iuran_default = VALUES(nominal_iuran_default), nama_bendahara = VALUES(nama_bendahara)',
                [$org, $cab, $ran, $ray, $nom, $ben]);
            out(['ok' => true]);

        // ---- catat iuran (atomik: transaksi + iuran per bulan)
        case 'bayar_iuran':
            requireAdmin();
            $angId = idv($in['anggota_id'] ?? null, true);
            $nominal = angka($in['nominal'] ?? '', 'Nominal');
            $tglBayar = tgl($in['tanggal_bayar'] ?? '', 'Tanggal bayar');
            $periode = parsePeriode($in['periode'] ?? null, 24);
            $a = one('SELECT nama FROM anggota WHERE id = ?', [$angId]);
            if (!$a) fail('Anggota tidak ditemukan.');
            $pdo = db();
            $pdo->beginTransaction();
            try {
                catatIuran($angId, $a['nama'], $periode, $nominal, $tglBayar);
                $pdo->commit();
            } catch (PDOException $e) {
                $pdo->rollBack();
                if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) fail('Iuran untuk bulan yang dipilih sudah tercatat.', 409);
                throw $e;
            }
            out(['ok' => true]);

        // ---- anggota mengirim konfirmasi bayar (publik, tanpa login) + foto bukti
        case 'konfirmasi':
            requirePost();
            $tok = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            if (!is_string($tok) || !hash_equals(csrf(), $tok)) fail('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.', 403);
            if (!empty($_POST['website'])) out(['ok' => true]);   // jebakan bot
            $pb = one('SELECT aktif FROM pengaturan_bayar WHERE id = 1');
            if (!$pb || (int)$pb['aktif'] !== 1) fail('Pembayaran online sedang tidak aktif. Silakan bayar langsung ke bendahara.');
            $n = one('SELECT COUNT(*) AS n FROM pembayaran WHERE ip = ? AND created_at > (NOW() - INTERVAL 10 MINUTE)', [clientIp()]);
            if ($n && (int)$n['n'] >= 5) fail('Terlalu banyak pengiriman. Coba lagi beberapa menit lagi.', 429);
            $n = one("SELECT COUNT(*) AS n FROM pembayaran WHERE status = 'menunggu'");
            if ($n && (int)$n['n'] >= 300) fail('Antrean verifikasi sedang penuh. Hubungi bendahara.', 429);

            $angId = idv($_POST['anggota_id'] ?? null, true);
            $a = one('SELECT nama, status FROM anggota WHERE id = ?', [$angId]);
            if (!$a || $a['status'] !== 'aktif') fail('Nama anggota tidak ditemukan.');
            $periode = parsePeriode(json_decode((string)($_POST['periode'] ?? '[]'), true), 12);
            $tglTf = tgl($_POST['tanggal_transfer'] ?? '', 'Tanggal transfer');
            if ($tglTf > date('Y-m-d')) fail('Tanggal transfer tidak boleh melewati hari ini.');
            $catatan = txt($_POST['catatan'] ?? '', 200, 'Catatan');
            $p = one('SELECT nominal_iuran_default FROM pengaturan WHERE id = 1');
            $nom = $p ? (int)$p['nominal_iuran_default'] : 0;
            if ($nom < 1) fail('Nominal iuran belum diatur oleh bendahara.');

            $ph = implode(',', array_fill(0, count($periode), '?'));
            if (one("SELECT id FROM iuran WHERE anggota_id = ? AND periode IN ($ph) LIMIT 1", array_merge([$angId], $periode))) {
                fail('Sebagian bulan yang dipilih sudah lunas. Muat ulang halaman lalu pilih lagi.', 409);
            }
            foreach (run("SELECT periode FROM pembayaran WHERE anggota_id = ? AND status = 'menunggu'", [$angId])->fetchAll() as $r) {
                if (array_intersect($periode, explode(',', $r['periode']))) fail('Sebagian bulan yang dipilih sudah dikirim dan sedang menunggu verifikasi bendahara.', 409);
            }
            $file = simpanGambar($_FILES['bukti'] ?? null, 'bukti', 'bukti-');
            run('INSERT INTO pembayaran (anggota_id, periode, jumlah_bulan, nominal_per_bulan, total, metode, tanggal_transfer, catatan, bukti_file, ip)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$angId, implode(',', $periode), count($periode), $nom, $nom * count($periode), 'QRIS', $tglTf, $catatan, $file, clientIp()]);
            out(['ok' => true]);

        // ---- tampilkan foto bukti transfer (khusus admin)
        case 'bukti':
            if (!isAdmin()) fail('Hanya admin yang bisa melihat bukti transfer.', 403);
            $id = idv($_GET['id'] ?? null, true);
            $r = one('SELECT bukti_file FROM pembayaran WHERE id = ?', [$id]);
            $path = $r ? __DIR__ . '/' . $r['bukti_file'] : '';
            if (!$r || strpos($r['bukti_file'], 'uploads/bukti/') !== 0 || strpos($r['bukti_file'], '..') !== false || !is_file($path)) fail('Bukti tidak ditemukan.', 404);
            $mimes = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            header('Content-Type: ' . ($mimes[$ext] ?? 'application/octet-stream'));
            header('Content-Length: ' . filesize($path));
            header('Cache-Control: private, max-age=3600');
            readfile($path);
            exit;

        // ---- admin menerima / menolak konfirmasi
        case 'verifikasi':
            requireAdmin();
            $id = idv($in['id'] ?? null, true);
            $kep = pilih($in['keputusan'] ?? '', ['terima', 'tolak'], 'Keputusan');
            $alasan = txt($in['alasan'] ?? '', 200, 'Alasan');
            $pdo = db();
            $pdo->beginTransaction();
            try {
                $r = one('SELECT * FROM pembayaran WHERE id = ? FOR UPDATE', [$id]);
                if (!$r) { $pdo->rollBack(); fail('Data tidak ditemukan.', 404); }
                if ($r['status'] !== 'menunggu') { $pdo->rollBack(); fail('Konfirmasi ini sudah diproses sebelumnya.', 409); }
                if ($kep === 'tolak') {
                    run("UPDATE pembayaran SET status = 'ditolak', alasan_tolak = ?, diproses_at = NOW() WHERE id = ?", [$alasan, $id]);
                } else {
                    $a = one('SELECT nama FROM anggota WHERE id = ?', [$r['anggota_id']]);
                    catatIuran((int)$r['anggota_id'], $a ? $a['nama'] : '', explode(',', $r['periode']), (int)$r['nominal_per_bulan'], $r['tanggal_transfer'], ' (' . $r['metode'] . ')');
                    run("UPDATE pembayaran SET status = 'diterima', diproses_at = NOW() WHERE id = ?", [$id]);
                }
                $pdo->commit();
            } catch (PDOException $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                if (isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
                    fail('Sebagian bulan pada konfirmasi ini sudah tercatat lunas. Tolak konfirmasi ini, atau batalkan dulu iuran yang dobel di menu Iuran.', 409);
                }
                throw $e;
            }
            out(['ok' => true]);

        // ---- pengaturan pembayaran QRIS (admin)
        case 'pengaturan_bayar':
            requireAdmin();
            $aktif = (isset($_POST['aktif']) && $_POST['aktif'] === '1') ? 1 : 0;
            $info = txt($_POST['info'] ?? '', 255, 'Info pembayaran');
            $lama = one('SELECT qris_file FROM pengaturan_bayar WHERE id = 1');
            $file = $lama ? $lama['qris_file'] : 'assets/qris.jpg';
            $baru = isset($_FILES['qris']) && $_FILES['qris']['error'] !== UPLOAD_ERR_NO_FILE;
            if ($baru) $file = simpanGambar($_FILES['qris'], 'qris', 'qris-');
            run('INSERT INTO pengaturan_bayar (id, aktif, qris_file, info) VALUES (1, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE aktif = VALUES(aktif), qris_file = VALUES(qris_file), info = VALUES(info)', [$aktif, $file, $info]);
            if ($baru && $lama && strpos($lama['qris_file'], 'uploads/qris/') === 0) @unlink(__DIR__ . '/' . $lama['qris_file']);
            out(['ok' => true, 'qris_url' => $file]);

        default:
            fail('Aksi tidak dikenal.', 404);
    }
} catch (PDOException $e) {
    dbError($e);
}
