
<div class="bg-light-subtle d-flex flex-column justify-content-center align-items-center min-vh-100">

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
        </div>
    @endif

    <style>
        .btn-segmented {
            border: none;
            color: #6c757d;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .btn-check:checked+.btn-segmented {
            background-color: white;
            color: #0d6efd;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-check:focus+.btn-segmented,
        .btn-segmented:focus {
            box-shadow: none;
        }
    </style>

    <div class="card shadow p-3 mb-5 bg-white rounded">
        <h5 class="card-header"> Produtos</h5>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Email</th>
                        <th>Data_nasciemento</th>
                        <th>Endereço</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td>{{ $u->nome }}</td>
                            <td>{{ $u->cpf }}</td>
                            <td>{{ $u->email }}</td>
                            <td>{{ \Carbon\Carbon::parse($u->data_nascimento)->format('d/m/Y') }}</td>
                            <td>{{ $u->endereco }}</td>
                            <td>
                                <a href="{{ route('usuario.edit', ['id' => $u->id]) }}"
                                    class="btn btn-primary btn-sm">Editar</a>
                                <button wire:click="delete({{ $u->id }})"
                                    wire:confirm="Tem certeza que deseja deletar esta despesa?"
                                    class="btn btn-danger btn-sm">
                                    Deletar
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('usuario.create', ['id' => $u->id]) }}" class="btn btn-primary btn-sm">Cadastrar Novo Usuário</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
