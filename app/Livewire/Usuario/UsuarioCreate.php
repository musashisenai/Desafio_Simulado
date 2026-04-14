<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioCreate extends Component
{

    public $nome;
    public $cpf;
    public $email;
    public $data_nascimento;
    public $endereco;

    public function store()
    {
        Usuario::create([
            'nome' => $this->nome,
            'cpf' => $this->cpf,
            'email' => $this->email,
            'data_nascimento' => $this->data_nascimento,
            'endereco' => $this->endereco,

        ]);
        session()->flash('success', 'Registrado');
        return redirect()->route('usuario.index');
    }
    public function render()
    {
        return view('livewire.usuario.usuario-create');
    }
}
