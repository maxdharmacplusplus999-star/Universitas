<?php if (!isset($majors)) { http_response_code(404); exit; } ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form mahasiswa</title>
    <link rel="stylesheet" href="assets/form.css">
</head>
<body>
<main>
    <h1>Form mahasiswa</h1>
    <?php if ($message !== ''): ?>
        <p role="status"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <label for="nama_lengkap">Nama lengkap</label>
        <input id="nama_lengkap" name="nama_lengkap" maxlength="100" autocomplete="name" value="<?= htmlspecialchars($fullName) ?>" required>
        <label for="id_jurusan">Jurusan</label>
        <select id="id_jurusan" name="id_jurusan" required>
            <option value="">Pilih jurusan</option>
            <?php foreach ($majors as $id => $majorName): ?>
                <option value="<?= (int) $id ?>" <?= (string) $id === $majorId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($majorName) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label for="semester">Semester</label>
        <input id="semester" name="semester" type="number" min="1" max="12" value="<?= htmlspecialchars($semester) ?>" required>
        <label for="umur">Umur (tahun)</label>
        <input id="umur" name="umur" type="number" min="1" max="65535" value="<?= htmlspecialchars($age) ?>" required>
        <button type="submit" <?= !$majors ? 'disabled' : '' ?>>Simpan data</button>
    </form>
</main>
</body>
</html>
