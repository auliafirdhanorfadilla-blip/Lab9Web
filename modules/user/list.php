<?php 
if (!isset($_SESSION['users'])){
    $_SESSION['users'] = [    
        ['nama' => 'Aulia'],
        ['nama' => 'Dyah'],
        ['nama' => 'Meylla']
    ];
}

$data = $_SESSION['users'];
?>

    <a href="index.php?page=user/add">
        Tambah Pengguna
    </a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Pengguna</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($data as $user): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <?= htmlspecialchars($user['nama']) ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</section>