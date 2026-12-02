<?php

function r_auth_masuk(): void
{
    if ($p = pengguna()) alihkan(halaman_awal($p));
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $p = satu('SELECT * FROM pengguna WHERE username = ?', [strtolower(trim((string)($_POST['username'] ?? '')))]);
        if ($p && $p['aktif'] && password_verify((string)($_POST['password'] ?? ''), $p['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['pid'] = (int)$p['pengguna_id'];
            if (!empty($_POST['ingat'])) {
                setcookie(session_name(), session_id(), ['expires' => time() + 30 * 86400, 'path' => dasar_path() . '/',
                    'httponly' => true, 'samesite' => 'Lax']);
            }
            $tujuan = (string)($_GET['next'] ?? '');
            if ($tujuan === '' || $tujuan[0] !== '/' || str_starts_with($tujuan, '//')) {
                alihkan(halaman_awal($p));
            }
            header('Location: ' . $tujuan);
            exit;
        }
        flash('Nama pengguna atau kata sandi salah.', 'galat');
    }
    render('auth/masuk');
}

function r_auth_keluar(): void
{
    unset($_SESSION['pid']);
    session_regenerate_id(true);
    flash('Anda sudah keluar.', 'info');
    alihkan('/masuk');
}

function r_auth_sandi(): void
{
    $p = wajib_masuk();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$lama, $baru, $ulang] = [(string)($_POST['lama'] ?? ''), (string)($_POST['baru'] ?? ''), (string)($_POST['ulang'] ?? '')];
        if (!password_verify($lama, $p['password_hash'])) flash('Kata sandi lama salah.', 'galat');
        elseif (strlen($baru) < 8) flash('Kata sandi baru minimal 8 karakter.', 'galat');
        elseif ($baru !== $ulang) flash('Ulangi kata sandi baru dengan benar.', 'galat');
        else {
            q('UPDATE pengguna SET password_hash = ? WHERE pengguna_id = ?', [password_hash($baru, PASSWORD_DEFAULT), $p['pengguna_id']]);
            flash('Kata sandi berhasil diganti.', 'sukses');
            alihkan(halaman_awal($p));
        }
    }
    render('auth/sandi');
}
