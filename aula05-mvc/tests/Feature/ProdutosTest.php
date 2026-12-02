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

    public function test_invalid_plan_data_returns_validation_errors(): void
    {
        $this->from(route('produtos.create'))
            ->post(route('produtos.store'), [
                'nome' => '',
                'preco' => 'abc',
                'tipo' => 'mensal',
            ])
            ->assertRedirect(route('produtos.create'))
            ->assertSessionHasErrors(['nome', 'preco']);
    }

    public function test_valid_plan_is_stored_in_the_session_and_shown(): void
    {
        $this->post(route('produtos.store'), [
            'nome' => 'Plano Experimental',
            'preco' => '75.50',
            'tipo' => 'trimestral',
        ])
            ->assertRedirect(route('produtos.index'))
            ->assertSessionHas('sucesso', 'Plano cadastrado com sucesso!');

        $this->get(route('produtos.index'))
            ->assertOk()
            ->assertSee('Plano Experimental')
            ->assertSee('R$ 203,85')
            ->assertSee('Plano cadastrado com sucesso!');
    }
}
