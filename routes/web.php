<?php

use App\Livewire\Dashboard\Dashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produto\ProdutoDelete;
use App\Livewire\Produto\ProdutoEdit;
use App\Livewire\Produto\ProdutoIndex;
use App\Livewire\Usuario\UsuarioCreate;
use App\Livewire\Usuario\UsuarioDelete;
use App\Livewire\Usuario\UsuarioEdit;
use App\Livewire\Usuario\UsuarioIndex;
use Illuminate\Support\Facades\Route;

Route::get('produto/create', ProdutoCreate::class)->name('produto.create');

Route::get('produto/index', ProdutoIndex::class)->name('produto.index');

Route::get('produto/edit/{id}', ProdutoEdit::class)->name('produto.edit');

Route::get('produto/delete/{id}', ProdutoDelete::class)->name('produto.delete');

Route::get('usuario/create', UsuarioCreate::class)->name('usuario.create');

Route::get('usuario/index', UsuarioIndex::class)->name('usuario.index');

Route::get('usuario/edit/{id}', UsuarioEdit::class)->name('usuario.edit');

Route::get('usuario/delete/{id}', UsuarioDelete::class)->name('usuario.delete');

Route::get('dashboard', Dashboard::class)->name('dashboard');

