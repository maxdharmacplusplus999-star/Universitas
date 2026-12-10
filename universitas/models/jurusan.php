<?php

function fetchMajors(PDO $database): array
{
    return $database->query('SELECT id, nama_jurusan FROM jurusan ORDER BY nama_jurusan ASC')
        ->fetchAll(PDO::FETCH_KEY_PAIR);
}
