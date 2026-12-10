<?php $f = Core\Forms::practice($_GET); $v = $f['values']; ?>
<h1>Latihan Dasar</h1>
<p class="sub">Padanan base2, base4, dan base5 dari latihan Python.</p>

<form method="get">
    <input type="hidden" name="page" value="practice">

    <div class="card">
        <h3>1. Operator perbandingan</h3>
        <div class="row">
            <div><label for="x">X</label><input id="x" type="number" name="x" value="<?= (int) $v['x'] ?>"></div>
            <div><label for="y">Y</label><input id="y" type="number" name="y" value="<?= (int) $v['y'] ?>"></div>
        </div>
        <table><tbody>
        <?php foreach ($f['compare'] as $expression => $result): ?>
            <tr><td><?= e($expression) ?></td>
                <td><span class="tag <?= $result ? 'ok' : 'bad' ?>"><?= $result ? 'True' : 'False' ?></span></td></tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>

    <div class="card">
        <h3>2. Penjumlahan bertahap (a = a + langkah)</h3>
        <div class="row">
            <div><label for="start">Nilai awal</label><input id="start" type="number" name="start" value="<?= (int) $v['start'] ?>"></div>
            <div><label for="step">Langkah</label><input id="step" type="number" name="step" value="<?= (int) $v['step'] ?>"></div>
            <div><label for="times">Diulang (kali)</label><input id="times" type="number" name="times" min="0" max="50" value="<?= (int) $v['times'] ?>"></div>
        </div>
        <p><?= e(implode(' → ', $f['steps'])) ?></p>
    </div>

    <div class="card">
        <h3>3. Bilangan genap (perulangan while)</h3>
        <div class="row">
            <div><label for="from">Dari</label><input id="from" type="number" name="from" min="0" value="<?= (int) $v['from'] ?>"></div>
            <div><label for="to">Sampai</label><input id="to" type="number" name="to" min="0" value="<?= (int) $v['to'] ?>"></div>
        </div>
        <p><?= e(implode(', ', $f['evens']) ?: '(tidak ada)') ?></p>
    </div>

    <button class="btn" type="submit">Hitung ulang</button>
</form>
