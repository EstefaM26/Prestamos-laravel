<x-app-layout>
    
    <div class="card border-0 shadow bg-success text-white mb-4">
        <div class="card-body py-4 px-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold mb-2 text-white">Controla los préstamos de llaves</h1>
                    <p class="mb-0 text-white-50">
                        Registra entregas, consulta pendientes y devuelve ambientes con observaciones cuando sea necesario.
                    </p>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="bi bi-key-fill display-3 text-white opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <section class="mb-4">
        <div class="row g-4">
            <div class="col-xl-4 col-lg-5">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pb-0">
                        <div class="d-flex align-items-center gap-3">
                            <span class="bg-success bg-opacity-10 text-success rounded-circle p-3 d-inline-flex align-items-center justify-content-center">
                                <i class="bi bi-box-arrow-in-right fs-4"></i>
                            </span>
                            <div>
                                <h5 class="mb-1 fw-bold">Préstamo de ambiente</h5>
                                <p class="mb-0 text-muted small">Registra la entrega de llaves</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('prestamos.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-person-badge me-1"></i>
                                    Instructor
                                </label>
                                <select name="instructor_id" class="form-select select2" required>
                                    <option></option>
                                    @foreach($instructores as $instructor)
                                        <option value="{{ $instructor->id }}">
                                            {{ $instructor->Instruc_Nombres }}
                                            {{ $instructor->Instruc_Apellidos }}
                                            - CC {{ $instructor->Instruc_Documento }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-building me-1"></i>
                                    Ambiente
                                </label>

                                <select name="ambiente_id" class="form-select select2-ambiente" required>
                                    <option></option>
                                    @foreach($ambientes as $ambiente)
                                        <option value="{{ $ambiente->id }}">
                                            {{ $ambiente->Ambien_Nombre }} - Cap {{ $ambiente->Ambien_Capacidad }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="d-grid">
                                <button class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Prestar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8 col-lg-7">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">
                            <i class="bi bi-clock-history me-1"></i>
                            Ambientes prestados
                        </span>
                        <span class="badge bg-success" id="prestamos-count">
                            {{ $prestamos->count() }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <div class="p-3 border-bottom bg-light">
                            <form class="w-100" id="prestamos-search-form" onsubmit="return false;">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input
                                        type="text"
                                        name="q"
                                        id="prestamos-search"
                                        class="form-control"
                                        placeholder="Buscar por ambiente o instructor"
                                        value="{{ $search }}"
                                        onkeyup="searchPrestamos(this.value)">
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-nowrap">
                                    <tr>
                                        <th>Instructor</th>
                                        <th>Ambiente</th>
                                        <th>Fecha</th>
                                        <th class="text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($prestamos as $prestamo)
                                        <tr>
                                            <td>
                                                <i class="bi bi-person me-1 text-muted"></i>
                                                {{ $prestamo->instructor->Instruc_Nombres }}
                                                {{ $prestamo->instructor->Instruc_Apellidos }}
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $prestamo->ambiente->Ambien_Nombre }}
                                                </span>
                                            </td>
                                            <td class="text-muted">
                                                {{ \Carbon\Carbon::parse($prestamo->fecha_prestamo)->format('d/m/Y H:i') }}
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-outline-success btn-sm btn-devolver" data-id="{{ $prestamo->id }}">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                    Devolver
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                                No hay ambientes prestados actualmente
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-center">
                            {{ $prestamos->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        <script>
            $(document).ready(function () {
                $('.select2').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar instructor por nombre o cédula',
                    allowClear: true,
                    width: '100%'
                });

                $('.select2-ambiente').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Buscar ambiente por nombre o capacidad',
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>

        <script>
            let prestamosTypingTimer;
            const prestamosDebounceTime = 300;

            function searchPrestamos(query) {
                clearTimeout(prestamosTypingTimer);

                prestamosTypingTimer = setTimeout(() => {
                    fetch(`{{ route('prestamos.search') }}?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(res => updatePrestamosTable(res.data))
                        .catch(() => showPrestamosError());
                }, prestamosDebounceTime);
            }

            function updatePrestamosTable(prestamos) {
                const tbody = document.querySelector('table tbody');
                const count = document.getElementById('prestamos-count');

                if (!tbody) {
                    return;
                }

                tbody.innerHTML = '';

                if (count) {
                    count.textContent = prestamos.length;
                }

                if (!prestamos.length) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                No hay ambientes prestados actualmente
                            </td>
                        </tr>`;
                    return;
                }

                prestamos.forEach(prestamo => {
                    const instructorNombre = prestamo.instructor
                        ? `${prestamo.instructor.Instruc_Nombres} ${prestamo.instructor.Instruc_Apellidos}`.trim()
                        : 'Sin instructor';
                    const ambienteNombre = prestamo.ambiente ? prestamo.ambiente.Ambien_Nombre : 'Sin ambiente';
                    const fecha = prestamo.fecha_prestamo_formatted || prestamo.fecha_prestamo || '';

                    tbody.innerHTML += `
                        <tr>
                            <td>
                                <i class="bi bi-person me-1 text-muted"></i>
                                ${instructorNombre}
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    ${ambienteNombre}
                                </span>
                            </td>
                            <td class="text-muted">
                                ${fecha}
                            </td>
                            <td class="text-center">
                                <button class="btn btn-outline-success btn-sm btn-devolver" data-id="${prestamo.id}">
                                    <i class="bi bi-arrow-return-left"></i>
                                    Devolver
                                </button>
                            </td>
                        </tr>`;
                });
            }

            function showPrestamosError() {
                const tbody = document.querySelector('table tbody');
                if (!tbody) {
                    return;
                }

                tbody.innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-danger py-4">
                            Error al cargar los datos
                        </td>
                    </tr>`;
            }
        </script>

        <script>
            document.addEventListener('click', (event) => {
                const btn = event.target.closest('.btn-devolver');
                if (!btn) {
                    return;
                }

                const prestamoId = btn.dataset.id;

                Swal.fire({
                    title: 'Devolver ambiente',
                    text: 'Puede agregar una observación o continuar sin ella.',
                    icon: 'question',
                    confirmButtonColor: '#198754',
                    denyButtonColor: '#6c757d',
                    cancelButtonColor: '#dc3545',
                    showDenyButton: true,
                    showCancelButton: true,
                    confirmButtonText: 'Con observación',
                    denyButtonText: 'Sin observación',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then(result => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Agregar observación',
                            input: 'textarea',
                            inputPlaceholder: 'Escriba la observación...',
                            showCancelButton: true,
                            confirmButtonText: 'Devolver',
                            cancelButtonText: 'Cancelar',
                            inputValidator: value => {
                                if (!value) {
                                    return 'La observación no puede estar vacía';
                                }
                            }
                        }).then(res => {
                            if (res.isConfirmed) {
                                devolverPrestamo(prestamoId, res.value);
                            }
                        });
                    } else if (result.isDenied) {
                        devolverPrestamo(prestamoId, null);
                    }
                });
            });

            function devolverPrestamo(id, observacion) {
                fetch(`/prestamos/${id}/devolver`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        observacion: observacion
                    })
                })
                .then(res => res.ok ? res.json() : Promise.reject())
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Devuelto correctamente',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                })
                .catch(() => {
                    Swal.fire('Error', 'No se pudo devolver el préstamo', 'error');
                });
            }
        </script>

        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </x-slot>
</x-app-layout>
