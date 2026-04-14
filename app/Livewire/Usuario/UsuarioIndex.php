<?php

namespace App\Livewire\Usuario;

use App\Models\Usuario;
use Livewire\Component;

class UsuarioIndex extends Component
{

        public $usuarios;

public function mount()
{
    $this->usuarios = \App\Models\Usuario::all();
}

     public function delete($id)
    {
        $usuario = Usuario::find($id);
        if ($usuario) {
            $usuario->delete();
        }
    }
    public function render()
    {
        return view('livewire.usuario.usuario-index');
    }
}
