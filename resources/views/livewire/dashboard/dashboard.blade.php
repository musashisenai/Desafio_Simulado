<div class="bg-light-subtle d-flex flex-column justify-content-center align-items-center min-vh-100">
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

    <h5 class="card-title text-light-emphasis mb-3">Dashboard</h5>
    <div class="card shadow p-3 mb-5 bg-white rounded" style="width: 800px;">
        <div class="card-body">

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('produto.index') }}" class="btn btn-primary">
        Ver Produtos
    </a>
            <a href="{{ route('usuario.index') }}" class="btn btn-primary">
        Ver Usuarios
        <a href="{{ route('produto.index') }}" class="btn btn-primary">
        Ver Estoque
    </a>
</div>

        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
