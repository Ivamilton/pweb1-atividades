<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProdutosTest extends TestCase
{
    public function test_index_lists_plan_types_and_calculated_values(): void
    {
        $this->get(route('produtos.index'))
            ->assertOk()
            ->assertSee('Musculação mensal')
            ->assertSee('Força trimestral')
            ->assertSee('Energia anual')
            ->assertSee('R$ 269,73')
            ->assertSee('R$ 1.151,04');
    }

    public function test_show_displays_a_plan_detail(): void
    {
        $this->get(route('produtos.show', 1))
            ->assertOk()
            ->assertSee('Musculação mensal')
            ->assertSee('Mensal')
            ->assertSee('R$ 89,90');
    }

    public function test_show_returns_not_found_for_an_unknown_plan(): void
    {
        $this->get(route('produtos.show', 99))->assertNotFound();
    }
}
