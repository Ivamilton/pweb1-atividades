<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class InstrutorController extends Controller
{
    private function instrutores(): array
    {
        return [
            1 => [
                'nome'          => 'Carlos Henrique',
                'especialidade' => 'Musculação e Hipertrofia',
                'cref'          => 'CREF 012345-G/CE',
                'turno'         => 'Manhã',
            ],
            2 => [
                'nome'          => 'Fernanda Lima',
                'especialidade' => 'Treinamento Funcional e Mobilidade',
                'cref'          => 'CREF 067890-G/CE',
                'turno'         => 'Tarde',
            ],
            3 => [
                'nome'          => 'Rafael Souza',
                'especialidade' => 'Condicionamento Físico e Spinning',
                'cref'          => 'CREF 054321-G/CE',
                'turno'         => 'Noite',
            ],
        ];
    }

    public function index(): View
    {
        return view('instrutores.index', [
            'instrutores' => $this->instrutores(),
        ]);
    }

    public function show(string $instrutor): View
    {
        $instrutores = $this->instrutores();

        if (! isset($instrutores[$instrutor])) {
            abort(404);
        }

        return view('instrutores.show', [
            'id'        => $instrutor,
            'instrutor' => $instrutores[$instrutor],
        ]);
    }
}
