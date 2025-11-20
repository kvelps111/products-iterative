<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_increase_quantity()
    {
        $product = Product::factory()->create(['quantity' => 5]);

        $product->increaseQuantity(3);

        $this->assertEquals(8, $product->fresh()->quantity);
    }

    /** @test */
    public function it_can_decrease_quantity()
    {
        $product = Product::factory()->create(['quantity' => 10]);

        $product->decreaseQuantity(4);

        $this->assertEquals(6, $product->fresh()->quantity);
    }

    /** @test */
    public function it_cannot_decrease_below_zero()
    {
        $product = Product::factory()->create(['quantity' => 2]);

        $this->expectException(\InvalidArgumentException::class);

        $product->decreaseQuantity(5);
    }

    /** @test */
    public function it_can_set_quantity()
    {
        $product = Product::factory()->create(['quantity' => 5]);

        $product->setQuantity(12);

        $this->assertEquals(12, $product->fresh()->quantity);
    }

    /** @test */
    public function it_cannot_set_negative_quantity()
    {
        $product = Product::factory()->create(['quantity' => 5]);

        $this->expectException(\InvalidArgumentException::class);

        $product->setQuantity(-3);
    }

    
}
