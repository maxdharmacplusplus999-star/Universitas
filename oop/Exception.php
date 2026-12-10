<?php

class ValidationException extends Exception
{
}

class LoginRequest
{
    public ?string $username = null;
    public ?string $password = null;
}

function validateLoginRequest(LoginRequest $loginRequest): void
{
    if (!isset($loginRequest->username)) {
        throw new ValidationException("Username is null");
    } else if (!isset($loginRequest->password)) {
        throw new ValidationException("Password is null");
    } else if ($loginRequest->username == "") {
        throw new Exception("Username is blank");
    } else if ($loginRequest->password == "") {
        throw new Exception("Password is blank");
    }
}

// --- EKSEKUSI DENGAN TRY - CATCH - FINALLY ---

$loginRequest = new LoginRequest();
$loginRequest->username = ""; // Coba ubah nilai ini atau hapus untuk menguji kondisi lain
$loginRequest->password = "secret";

try {
    validateLoginRequest($loginRequest);
    echo "Validasi sukses: Login diizinkan." . PHP_EOL;

} catch (ValidationException | Exception $exception) {
    // Menangkap kedua jenis exception sekaligus (PHP 7.1+)
    echo "Error Login: " . $exception->getMessage() . PHP_EOL;

} finally {
    // Selalu dieksekusi baik terjadi exception maupun tidak
    echo "Blok finally dieksekusi: Pembersihan sesi selesai." . PHP_EOL;
}