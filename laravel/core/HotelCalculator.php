<?php

namespace Core;

/** "With this much money for this many nights, which rooms can I book?" */
class HotelCalculator
{
    /** @throws InputError */
    public function total(int $pricePerNight, int $nights): int
    {
        if ($nights < 1) {
            throw new InputError('hotel.bad_nights', [Settings::MAX_NIGHTS]);
        }
        if ($pricePerNight < 0) {
            throw new InputError('hotel.bad_price');
        }

        return $pricePerNight * $nights;
    }

    public function canAfford(int $money, int $total): bool
    {
        return $money >= $total;
    }

    /**
     * Every room checked against the budget, most expensive first.
     * gap > 0 means money left over, gap < 0 means money missing.
     *
     * @param  array<int, array{id: int, name: string, price: int}>  $rooms
     * @return array<int, array{id: int, name: string, price: int, total: int, affordable: bool, gap: int}>
     */
    public function analyze(array $rooms, int $money, int $nights): array
    {
        $out = [];
        foreach ($rooms as $room) {
            $total = $this->total($room['price'], $nights);
            $out[] = $room + [
                'total'      => $total,
                'affordable' => $this->canAfford($money, $total),
                'gap'        => $money - $total,
            ];
        }
        usort($out, fn (array $a, array $b) => $b['price'] <=> $a['price']);

        return $out;
    }
}
