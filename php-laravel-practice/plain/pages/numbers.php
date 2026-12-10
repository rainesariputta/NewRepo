<?php $f = Core\Forms::numbers($_GET); ?>
<h1>Ganjil Genap</h1>
<p class="sub">Genap habis dibagi 2, ganjil tidak. Di kode dipakai <code>($n &amp; 1) === 0</code> supaya bilangan negatif juga benar.</p>

<form method="get" class="card">
    <input type="hidden" name="page" value="numbers">
    <h3>1. Cek satu angka</h3>
    <div class="row"><div>
        <label for="number">Angka</label>
        <input id="number" type="number" name="number" value="<?= e($f['number']) ?>">
        <?php if (isset($f['errors']['number'])): ?><div class="err"><?= e($f['errors']['number']) ?></div><?php endif; ?>
    </div></div>
    <?php if ($f['single']): ?>
        <p class="angka"><span class="big"><?= e($f['single']['number']) ?></span> adalah bilangan
            <span class="tag <?= $f['single']['parity'] === 'Genap' ? 'ok' : 'bad' ?>"><?= e($f['single']['parity']) ?></span></p>
    <?php endif; ?>
    <button class="btn" type="submit">Cek</button>
</form>

<form method="get" class="card">
    <input type="hidden" name="page" value="numbers">
    <h3>2. Pisahkan ganjil dan genap dalam rentang</h3>
    <div class="row">
        <div><label for="from">Dari</label><input id="from" type="number" name="from" value="<?= e($f['from']) ?>"></div>
        <div><label for="to">Sampai</label><input id="to" type="number" name="to" value="<?= e($f['to']) ?>"></div>
    </div>
    <?php if (isset($f['errors']['range'])): ?><div class="err"><?= e($f['errors']['range']) ?></div><?php endif; ?>
    <?php if ($f['range']): $r = $f['range']; ?>
        <table>
            <tr><th>Ganjil (<?= count($r['odd']) ?> angka)</th><td><?= e(implode(', ', $r['odd']) ?: '-') ?></td></tr>
            <tr><th>Jumlah ganjil</th><td><?= e($r['odd_sum']) ?></td></tr>
            <tr><th>Genap (<?= count($r['even']) ?> angka)</th><td><?= e(implode(', ', $r['even']) ?: '-') ?></td></tr>
            <tr><th>Jumlah genap</th><td><?= e($r['even_sum']) ?></td></tr>
        </table>
    <?php endif; ?>
    <p><button class="btn" type="submit">Pisahkan</button></p>
</form>

<form method="get" class="card">
    <input type="hidden" name="page" value="numbers">
    <h3>3. Cek plat nomor (ganjil-genap lalu lintas, versi sederhana)</h3>
    <div class="row">
        <div><label for="plate">Plat nomor</label><input id="plate" type="text" name="plate" placeholder="B 1234 ABC" maxlength="15" value="<?= e($f['plateText']) ?>"></div>
        <div><label for="date">Tanggal</label><input id="date" type="date" name="date" value="<?= e($f['date']) ?>"></div>
    </div>
    <?php if (isset($f['errors']['plate'])): ?><div class="err"><?= e($f['errors']['plate']) ?></div><?php endif; ?>
    <?php if ($f['plate']): $p = $f['plate']; ?>
        <p>Plat <strong><?= e($p['plate']) ?></strong>: angka terakhir <?= (int) $p['digit'] ?> (<?= e($p['plate_parity']) ?>).
           Tanggal <?= e($p['date_label']) ?> adalah tanggal <?= e($p['date_parity']) ?> (<?= (int) $p['day'] ?>).</p>
        <p><span class="tag <?= $p['allowed'] ? 'ok' : 'bad' ?>"><?= $p['allowed'] ? 'Boleh lewat' : 'Tidak boleh lewat' ?></span></p>
    <?php endif; ?>
    <p class="sub">Aturan: plat ganjil lewat di tanggal ganjil, plat genap di tanggal genap. Jam berlaku, hari libur, dan kendaraan yang dikecualikan tidak dihitung.</p>
    <button class="btn" type="submit">Cek plat</button>
</form>
