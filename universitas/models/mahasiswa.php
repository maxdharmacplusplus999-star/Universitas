<?php

function saveStudent(PDO $database, string $fullName, int $majorId, int $semester, int $age): void
{
    $statement = $database->prepare(
        'INSERT INTO mahasiswa (nama_lengkap, id_jurusan, semester, umur) VALUES (?, ?, ?, ?)'
    );
    $statement->execute([$fullName, $majorId, $semester, $age]);
}
