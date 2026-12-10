<?php

namespace Core;

/** Business rules in one place. Change a number here and both versions follow. */
final class Settings
{
    public const VAT_PERCENT = 11;          // PPN
    public const MAX_ITEMS = 6;             // items per receipt
    public const DISCOUNT_THRESHOLD = 100000; // subtotal must be MORE than this
    public const DISCOUNT_PERCENT = 10;
    public const MAX_NIGHTS = 365;
    public const TIMEZONE = 'Asia/Jakarta';
    public const STORE_NAME = 'Toko Latihan Mart';
    public const HOTEL_NAME = 'Hotel Latihan';

    /**
     * Rooms, price per night in rupiah.
     *
     * @return array<int, array{id: int, name: string, price: int}>
     */
    public static function rooms(): array
    {
        return [
            ['id' => 1, 'name' => 'Economy',      'price' => 100000],
            ['id' => 2, 'name' => 'Reguler',      'price' => 500000],
            ['id' => 3, 'name' => 'Superior',     'price' => 1000000],
            ['id' => 4, 'name' => 'Deluxe',       'price' => 2500000],
            ['id' => 5, 'name' => 'Junior Suite', 'price' => 5000000],
            ['id' => 6, 'name' => 'Suite',        'price' => 10000000],
        ];
    }
}
