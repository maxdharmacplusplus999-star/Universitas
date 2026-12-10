<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/mahasiswa.php';
require_once __DIR__ . '/models/jurusan.php';

session_start();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

function readInput(string $field): string
{
    $value = $_POST[$field] ?? '';
    return is_string($value) ? trim($value) : '';
}

$majors = [];
try {
    $database = connectDatabase();
    $majors = fetchMajors($database);
    if (!$majors) {
        $message = 'Belum ada jurusan yang dapat dipilih.';
    }
} catch (PDOException $error) {
    error_log('Failed to load majors. SQLSTATE: ' . $error->getCode());
    $message = 'Daftar jurusan belum dapat dimuat. Periksa koneksi MySQL.';
}

$fullName = readInput('nama_lengkap');
$majorId = readInput('id_jurusan');
$semester = readInput('semester');
$age = readInput('umur');

if ($majors && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $positiveInteger = ['options' => ['min_range' => 1, 'max_range' => 65535]];
    if (!hash_equals($_SESSION['token'], readInput('token'))) {
        $message = 'Sesi form telah berakhir. Silakan ulangi.';
    }
    elseif ($fullName === '' || mb_strlen($fullName) > 100) {
        $message = 'Isi nama lengkap, maksimal 100 karakter.';
    }
    elseif (!isset($majors[$majorId])) {
        $message = 'Pilih jurusan yang tersedia.';
    }
    elseif (!filter_var($semester, FILTER_VALIDATE_INT, $positiveInteger)
        || !filter_var($age, FILTER_VALIDATE_INT, $positiveInteger)) {
        $message = 'Semester dan umur harus berupa bilangan bulat antara 1 dan 65535.';
    } else {
        try {
            saveStudent($database, $fullName, (int) $majorId, (int) $semester, (int) $age);
            $_SESSION['message'] = 'Data mahasiswa berhasil disimpan.';
            header('Location: index.php', true, 303);
            exit;
        } catch (PDOException $error) {
            error_log('Failed to save student. SQLSTATE: ' . $error->getCode());
            $message = 'Data belum tersimpan. Periksa koneksi dan pengaturan MySQL.';
        }
    }
}

require __DIR__ . '/views/mahasiswa/form.php';