<?php

namespace Tests\Feature;

use Tests\TestCase;

class MatriculasTest extends TestCase
{
    public function test_index_shows_an_empty_state(): void
    {
        $this->get(route('matriculas.index'))
            ->assertOk()
            ->assertSee('Nenhuma matrícula cadastrada.');
    }

    public function test_student_can_be_created_and_viewed(): void
    {
        $this->post(route('matriculas.store'), [
            'nome' => 'Ana Silva',
            'cpf' => '12345678901',
            'tipo_plano' => 'trimestral',
        ])->assertRedirect(route('matriculas.index'));

        $this->get(route('matriculas.show', 0))
            ->assertOk()
            ->assertSee('Ana Silva')
            ->assertSee('123.456.789-01')
            ->assertSee('Trimestral');
    }

    public function test_invalid_student_data_returns_validation_errors(): void
    {
        $this->from(route('matriculas.create'))
            ->post(route('matriculas.store'), [
                'nome' => 'A',
                'cpf' => '123',
                'tipo_plano' => 'mensal',
            ])
            ->assertRedirect(route('matriculas.create'))
            ->assertSessionHasErrors(['nome', 'cpf']);
    }

    public function test_duplicate_cpf_is_rejected(): void
    {
        $this->post(route('matriculas.store'), [
            'nome' => 'Ana Silva',
            'cpf' => '12345678901',
            'tipo_plano' => 'mensal',
        ]);

        $this->from(route('matriculas.create'))
            ->post(route('matriculas.store'), [
                'nome' => 'Ana Souza',
                'cpf' => '123.456.789-01',
                'tipo_plano' => 'mensal',
            ])
            ->assertRedirect(route('matriculas.create'))
            ->assertSessionHasErrors(['cpf']);
    }

    public function test_student_can_be_updated_and_deleted(): void
    {
        $this->post(route('matriculas.store'), [
            'nome' => 'Maria Silva',
            'cpf' => '11122233344',
            'tipo_plano' => 'mensal',
        ]);

        $this->put(route('matriculas.update', 0), [
            'nome' => 'Maria Santos',
            'cpf' => '11122233344',
            'tipo_plano' => 'anual',
        ])->assertRedirect(route('matriculas.index'));

        $this->get(route('matriculas.index'))->assertSee('Maria Santos');

        $this->delete(route('matriculas.destroy', 0))
            ->assertRedirect(route('matriculas.index'));

        $this->get(route('matriculas.index'))
            ->assertSee('Nenhuma matrícula cadastrada.');
    }

    public function test_unknown_student_returns_not_found(): void
    {
        $this->get(route('matriculas.show', 99))->assertNotFound();
    }
}
