<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoCreate extends Component
{

    public $nome;
    public $valor;
    public $quantidade;
    public $descricao;

    public function store()
    {
        Produto::create([
            'nome' => $this->nome,
            'valor' => $this->valor,
            'quantidade' => $this->quantidade,
            'descricao' => $this->descricao,
        ]);
        session()->flash('success', 'Registrado');
        return redirect()->route('produto.index');
    }
    public function render()
    {
        return view('livewire.produto.produto-create');
    }
}
