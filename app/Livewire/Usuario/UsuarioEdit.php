<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioEdit extends Component
{

    public $nome;
    public $cpf;
    public $email;
    public $data_nascimento;
    public $endereco;
    public $usuarioId;

    public function mount($id)
    {
        $usuario = Usuario::find($id);

        $this->usuarioId = $usuario->id;
        $this->nome = $usuario->nome;
        $this->cpf = $usuario->cpf;
        $this->email = $usuario->email;
        $this->data_nascimento = $usuario->data_nascimento;
        $this->endereco = $usuario->endereco;
    }

    public function update()
    {
        $usuario = Usuario::find($this->usuarioId);

        $usuario->nome = $this->nome;
        $usuario->cpf = $this->cpf;
        $usuario->email = $this->email;
        $usuario->data_nascimento = $this->data_nascimento;
        $usuario->endereco = $this->endereco;

        $usuario->save();

        session()->flash('success', 'Atualizado');
        return redirect()->route('usuario.index');
    }
    public function render()
    {
        return view('livewire.usuario.usuario-edit');
    }
}
