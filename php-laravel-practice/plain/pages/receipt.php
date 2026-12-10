<?php
use Core\Money;
use Core\Settings;

$f = Core\Forms::receipt($_GET['items'] ?? null);
$max = Settings::MAX_ITEMS;
?>
<h1><?= e(Settings::STORE_NAME) ?></h1>
<p class="sub">Isi 1 sampai <?= $max ?> barang lalu tekan Hitung. Baris kosong diabaikan.</p>

<form method="get" class="card">
    <input type="hidden" name="page" value="receipt">
    <?php if (isset($f['errors']['general'])): ?><div class="alert bad"><?= e($f['errors']['general']) ?></div><?php endif; ?>
    <table>
        <thead><tr><th>#</th><th>Nama barang</th><th>Harga (Rp)</th><th>Jumlah</th></tr></thead>
        <tbody>
        <?php for ($i = 0; $i < $max; $i++): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <?php foreach (['name' => 'text', 'price' => 'number', 'quantity' => 'number'] as $field => $type): ?>
                    <td>
                        <input type="<?= $type ?>" name="items[<?= $i ?>][<?= $field ?>]"
                               value="<?= e($f['rows'][$i][$field] ?? ($field === 'quantity' ? 1 : '')) ?>">
                        <?php if (isset($f['errors']["$i.$field"])): ?><div class="err"><?= e($f['errors']["$i.$field"]) ?></div><?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endfor; ?>
        </tbody>
    </table>
    <p style="margin-top:16px"><button class="btn" type="submit">Hitung</button></p>
</form>

<?php if ($f['result']): $r = $f['result']; ?>
<div class="card">
    <table>
        <thead><tr><th>Barang</th><th class="num">Harga</th><th class="num">Qty</th><th class="num">Jumlah</th></tr></thead>
        <tbody>
        <?php foreach ($r['items'] as $it): ?>
            <tr><td><?= e($it['name']) ?></td><td class="num"><?= e(Money::format($it['price'])) ?></td>
                <td class="num"><?= (int) $it['quantity'] ?></td><td class="num"><?= e(Money::format($it['line_total'])) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><td colspan="3">Subtotal</td><td class="num"><?= e(Money::format($r['subtotal'])) ?></td></tr>
            <?php if ($r['discount'] > 0): ?>
                <tr><td colspan="3">Diskon <?= Settings::DISCOUNT_PERCENT ?>%</td><td class="num">- <?= e(Money::format($r['discount'])) ?></td></tr>
            <?php endif; ?>
            <tr><td colspan="3">PPN <?= Settings::VAT_PERCENT ?>%</td><td class="num"><?= e(Money::format($r['tax'])) ?></td></tr>
            <tr class="total"><td colspan="3">TOTAL BAYAR</td><td class="num"><?= e(Money::format($r['total'])) ?></td></tr>
        </tfoot>
    </table>
</div>
<?php endif; ?>
