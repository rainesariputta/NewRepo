<?php

namespace Core;

/**
 * Shopping receipt maths.
 *
 *  1. subtotal = sum(price x quantity)
 *  2. discount = DISCOUNT_PERCENT of subtotal, only if subtotal > threshold
 *  3. taxable  = subtotal - discount
 *  4. tax      = VAT_PERCENT of taxable, rounded to the nearest rupiah
 *  5. total    = taxable + tax
 *
 * All amounts are integers (rupiah) so there is no float rounding error.
 */
class ReceiptCalculator
{
    public function __construct(
        private int $vatPercent = Settings::VAT_PERCENT,
        private int $discountPercent = Settings::DISCOUNT_PERCENT,
        private int $discountThreshold = Settings::DISCOUNT_THRESHOLD,
        private int $maxItems = Settings::MAX_ITEMS,
    ) {
    }

    /**
     * @param  array<int, array{name: string, price: int, quantity: int}>  $items
     * @return array{items: array<int, array{name: string, price: int, quantity: int, line_total: int}>, subtotal: int, discount: int, taxable: int, tax: int, total: int}
     *
     * @throws InputError
     */
    public function calculate(array $items): array
    {
        if ($items === []) {
            throw new InputError('receipt.empty');
        }
        if (count($items) > $this->maxItems) {
            throw new InputError('receipt.too_many', [$this->maxItems]);
        }

        $lines = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $name = trim((string) ($item['name'] ?? ''));
            $price = (int) ($item['price'] ?? 0);
            $quantity = (int) ($item['quantity'] ?? 1);

            if ($name === '') {
                throw new InputError('receipt.bad_name');
            }
            if ($price <= 0) {
                throw new InputError('receipt.bad_price');
            }
            if ($quantity <= 0) {
                throw new InputError('receipt.bad_quantity');
            }

            $lineTotal = $price * $quantity;
            $subtotal += $lineTotal;
            $lines[] = ['name' => $name, 'price' => $price, 'quantity' => $quantity, 'line_total' => $lineTotal];
        }

        $discount = $subtotal > $this->discountThreshold ? $this->percent($subtotal, $this->discountPercent) : 0;
        $taxable = $subtotal - $discount;
        $tax = $this->percent($taxable, $this->vatPercent);

        return [
            'items'    => $lines,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'taxable'  => $taxable,
            'tax'      => $tax,
            'total'    => $taxable + $tax,
        ];
    }

    /** Percentage with integer rounding to the nearest unit. */
    private function percent(int $amount, int $percent): int
    {
        return intdiv(($amount * $percent) + 50, 100);
    }
}
