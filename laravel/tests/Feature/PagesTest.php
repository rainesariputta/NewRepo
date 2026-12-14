<?php

namespace Tests\Feature;

use App\Models\Record;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_loads(): void
    {
        foreach (['/', '/hotel', '/numbers', '/practice', '/history'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_receipt_total_is_shown(): void
    {
        $this->get('/?items[0][name]=TV&items[0][price]=500000&items[0][quantity]=1')
            ->assertOk()
            ->assertSee('Rp499.500');
    }

    public function test_receipt_validation_error_is_shown(): void
    {
        $this->get('/?items[0][name]=A&items[0][price]=abc')->assertSee('Harga harus angka bulat');
    }

    public function test_receipt_can_be_saved_to_history(): void
    {
        $this->post('/receipt', ['items' => [['name' => 'Roti', 'price' => 10000, 'quantity' => 1]]])
            ->assertRedirect('/history');

        $this->assertSame(11100, Record::firstOrFail()->total);
    }

    public function test_hotel_shows_affordable_rooms(): void
    {
        $this->get('/hotel?money=600000&nights=1')->assertSee('Bisa dipesan')->assertSee('Kurang');
        $this->get('/hotel?money=1000&nights=1')->assertSee('Ruangan tidak tersedia');
    }

    public function test_hotel_booking_respects_budget(): void
    {
        $this->post('/hotel', ['room_id' => 2, 'money' => 1500000, 'nights' => 2])->assertRedirect('/history');
        $this->assertSame(1000000, Record::firstOrFail()->total);

        $this->post('/hotel', ['room_id' => 6, 'money' => 100000, 'nights' => 1])->assertSessionHasErrors('book');
        $this->assertSame(1, Record::count());
    }

    public function test_odd_even_pages(): void
    {
        $this->get('/numbers?number=-7')->assertSee('Ganjil');
        $this->get('/numbers?from=1&to=10')->assertSee('Jumlah ganjil');
        $this->get('/numbers?plate=B+1234+ABC&date=2026-12-10')->assertSee('Boleh lewat');
        $this->get('/numbers?plate=B+1235+ABC&date=2026-12-10')->assertSee('Tidak boleh lewat');
    }
}
