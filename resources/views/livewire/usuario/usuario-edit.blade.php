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

    <div class="card shadow p-3 mb-5 bg-white rounded" style="width: 800px;">
        <form wire:submit.prevent="update">
            <div class="card-body">
                <h5 class="card-title text-light-emphasis mb-3">Editar Usuário</h5>

                <div class="row mb-3">
                    <div class="col">
                        <label id="label2" for="input2" class="form-label">Nome *</label>
                        <input type="text" class="form-control bg-body-secondary" id="input2" wire:model='nome'
                            placeholder="Nome" aria-label="nome">
                    </div>
                    <div class="col">
                        <label id="label2" for="input2" class="form-label">CPF *</label>
                        <input type="number" class="form-control bg-body-secondary" id="input2" wire:model='cpf'
                            placeholder="CPF" aria-label="cpf">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label id="label2" for="input2" class="form-label">Email *</label>
                        <input type="email" class="form-control bg-body-secondary" id="input2"
                            wire:model='email' placeholder="Email" aria-label="email">
                    </div>
                    <div class="col">
                        <label id="label2" for="input2" class="form-label">Data_nascimento *</label>
                        <input type="date" class="form-control bg-body-secondary" id="input2"
                            wire:model='data_nascimento' placeholder="Data_nascimento" aria-label="data_nascimento">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label id="label2" for="input2" class="form-label">Endereço *</label>
                        <input type="text" class="form-control bg-body-secondary" id="input2"
                            wire:model='endereco' placeholder="Endereço" aria-label="endereco">
                    </div>
                    </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Editar Usuário</button>
                </div>

            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</div>
