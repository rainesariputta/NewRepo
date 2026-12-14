<?php

namespace Core;

/** All user-facing error texts (Indonesian UI). Code and comments stay in English. */
class Messages
{
    private const TEXTS = [
        'receipt.empty'        => 'Isi minimal satu barang.',
        'receipt.too_many'     => 'Maksimal %d barang per struk.',
        'receipt.bad_name'     => 'Nama barang wajib diisi (maks. 100 huruf).',
        'receipt.bad_price'    => 'Harga harus angka bulat 1 sampai 100.000.000.',
        'receipt.bad_quantity' => 'Jumlah harus angka bulat 1 sampai 999.',
        'hotel.bad_money'      => 'Uang harus angka bulat 0 atau lebih.',
        'hotel.bad_nights'     => 'Masukkan jumlah malam yang benar (1 sampai %d).',
        'hotel.bad_price'      => 'Harga kamar tidak valid.',
        'number.bad_number'    => 'Masukkan bilangan bulat (maks. 1 miliar).',
        'number.bad_range'     => 'Isi kedua batas dengan bilangan bulat (-100.000 sampai 100.000).',
        'number.range_reversed' => 'Batas awal tidak boleh lebih besar dari batas akhir.',
        'number.range_too_big' => 'Rentang maksimal %d angka.',
        'plate.no_digit'       => 'Plat nomor harus mengandung angka, contoh: B 1234 ABC.',
        'plate.bad_date'       => 'Tanggal tidak valid.',
        'practice.bad_repeat'  => 'Jumlah pengulangan harus 0 sampai 50.',
    ];

    /** @param array<int, scalar> $args */
    public static function get(string $key, array $args = []): string
    {
        return vsprintf(self::TEXTS[$key] ?? $key, $args);
    }

    public static function fromError(InputError $e): string
    {
        return self::get($e->getMessage(), $e->args());
    }
}
