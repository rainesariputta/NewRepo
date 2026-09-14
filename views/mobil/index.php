<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Belajar MVC Sederhana</title>
<style>
    body { font-family: Georgia, 'Times New Roman', serif; padding: 24px; }
    h1 { font-size: 32px; margin-bottom: 20px; }
    h2 { font-size: 20px; margin-top: 0; }
    form.form-mobil { margin-bottom: 12px; }
    input[type=text] { padding: 6px 8px; font-size: 15px; }
    button { padding: 6px 14px; font-size: 14px; cursor: pointer; }
    .container { display: flex; gap: 48px; align-items: flex-start; margin-top: 16px; }
    table { border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 8px 14px; text-align: left; }
    th { background: #f2f2f2; }
    .aksi-cell form, .aksi-cell a { display: inline; margin-right: 4px; }
    .cart-panel table { min-width: 260px; }
    .kosong { color: #777; font-style: italic; }
</style>
</head>
<body>

<h1>Belajar MVC Sederhana</h1>

<form class="form-mobil" method="post"
      action="index.php?action=<?= $editId ? 'ubah_mobil' : 'tambah_mobil' ?>">
    <?php if ($editId): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars($editId) ?>">
    <?php endif; ?>
    Masukan Mobil
    <input type="text" name="nama_mobil" value="<?= htmlspecialchars($editNama) ?>" required>
    <button type="submit"><?= $editId ? 'Ubah_Mobil' : 'Tambah_Mobil' ?></button>
    <?php if ($editId): ?>
        <a href="index.php"><button type="button">Batal</button></a>
    <?php endif; ?>
</form>

<div class="container">

    <div class="mobil-panel">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php if (count($daftarMobil) === 0): ?>
                <tr><td colspan="3" class="kosong">Belum ada data mobil</td></tr>
            <?php else: ?>
                <?php foreach ($daftarMobil as $i => $mobil): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($mobil['nama']) ?></td>
                    <td class="aksi-cell">
                        <a href="index.php?action=hapus_mobil&id=<?= $mobil['id'] ?>"
                           onclick="return confirm('Hapus mobil ini?');">
                            <button type="button">Delete</button>
                        </a>
                        <a href="index.php?edit_id=<?= $mobil['id'] ?>">
                            <button type="button">Change</button>
                        </a>
                        <a href="index.php?action=tambah_cart&id=<?= $mobil['id'] ?>&nama=<?= urlencode($mobil['nama']) ?>">
                            <button type="button">Add to Cart</button>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

    <div class="cart-panel">
        <h2>Mobil yang mau di beli</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php if (count($daftarCart) === 0): ?>
                <tr><td colspan="3" class="kosong">Keranjang masih kosong</td></tr>
            <?php else: ?>
                <?php foreach ($daftarCart as $i => $item): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($item['nama']) ?></td>
                    <td>
                        <a href="index.php?action=hapus_cart&index=<?= $i ?>">
                            <button type="button">Remove</button>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>

</div>

</body>
</html>
