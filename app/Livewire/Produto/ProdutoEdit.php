<?php

namespace App\Livewire\Produto;

use App\Models\Produto;
use Livewire\Component;

class ProdutoEdit extends Component
{
    public $nome;
    public $valor;
    public $quantidade;
    public $descricao;
    public $produtoId;

    public function mount($id)
    {
        $produto = Produto::find($id);

        $this->produtoId = $produto->id;
        $this->nome = $produto->nome;
        $this->valor = $produto->valor;
        $this->quantidade = $produto->quantidade;
        $this->descricao = $produto->descricao;
    }

    public function update()
    {
        $produto = Produto::find($this->produtoId);

        $produto->nome = $this->nome;
        $produto->valor = $this->valor;
        $produto->quantidade = $this->quantidade;
        $produto->descricao = $this->descricao;

        $produto->save();

        session()->flash('success', 'Atualizado');
        return redirect()->route('produto.index');
    }
    public function render()
    {
        return view('livewire.produto.produto-edit');
    }
}
