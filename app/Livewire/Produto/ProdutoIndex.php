<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoIndex extends Component
{

    public $produtos;

public function mount()
{
    $this->produtos = \App\Models\Produto::all();
}

     public function delete($id)
    {
        $produto = Produto::find($id);
        if ($produto) {
            $produto->delete();
        }
    }
    public function render()
    {
        $produto = Produto::all();
        return view('livewire.produto.produto-index');
    }
}
