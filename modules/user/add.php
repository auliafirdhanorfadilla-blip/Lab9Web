<?php 
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST')
    {
        $nama = trim($_PST['nama'] ?? '');

        if ($nama !== ''){
            $pesan = 'Data Pengguna "' .
            $nama . '" Berhasil disimpan .';
    } else {
        $pesan = 'Nama harus diisi!';
    }
}
?>

<section class="content">
    <h2>Tambah Pengguna</h2>

    <?php if ($pesan !== ''): ?>
        <p><?= e($pesan); ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=user/add">
        <label>Nama Pengguna</label>
        <input type="text" name="nama" required>
        <br></br>
        <button type="submit">Simpan</button>
    </form>
</section>