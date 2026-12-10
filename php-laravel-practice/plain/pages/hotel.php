<?php
use Core\Money;
use Core\Settings;

$f = Core\Forms::hotel($_GET['money'] ?? null, $_GET['nights'] ?? null);
?>
<h1><?= e(Settings::HOTEL_NAME) ?></h1>
<p class="sub">Masukkan uang dan lama menginap untuk melihat kamar yang bisa dipesan.</p>

<form method="get" class="card">
    <input type="hidden" name="page" value="hotel">
    <div class="row">
        <div>
            <label for="money">Uang Anda (Rp)</label>
            <input id="money" type="number" name="money" min="0" value="<?= e($f['money']) ?>">
            <?php if (isset($f['errors']['money'])): ?><div class="err"><?= e($f['errors']['money']) ?></div><?php endif; ?>
        </div>
        <div>
            <label for="nights">Berapa malam?</label>
            <input id="nights" type="number" name="nights" min="1" value="<?= e($f['nights']) ?>">
            <?php if (isset($f['errors']['nights'])): ?><div class="err"><?= e($f['errors']['nights']) ?></div><?php endif; ?>
        </div>
    </div>
    <button class="btn" type="submit">Cek kamar</button>
</form>

<div class="card">
<?php if ($f['analysis'] === null): ?>
    <table>
        <thead><tr><th>Kamar</th><th class="num">Harga / malam</th></tr></thead>
        <tbody>
        <?php foreach ($f['rooms'] as $room): ?>
            <tr><td><?= e($room['name']) ?></td><td class="num"><?= e(Money::format($room['price'])) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <?php if (! array_filter($f['analysis'], fn ($r) => $r['affordable'])): ?>
        <div class="alert bad">Ruangan tidak tersedia untuk anggaran ini. Tambah uang atau kurangi jumlah malam.</div>
    <?php endif; ?>
    <table>
        <thead><tr><th>Kamar</th><th class="num">Harga / malam</th><th class="num">Total <?= e($f['nights']) ?> malam</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($f['analysis'] as $r): ?>
            <tr>
                <td><?= e($r['name']) ?></td>
                <td class="num"><?= e(Money::format($r['price'])) ?></td>
                <td class="num"><?= e(Money::format($r['total'])) ?></td>
                <td><?php if ($r['affordable']): ?><span class="tag ok">Bisa dipesan</span>
                    <?php else: ?><span class="tag bad">Kurang <?= e(Money::format(-$r['gap'])) ?></span><?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
