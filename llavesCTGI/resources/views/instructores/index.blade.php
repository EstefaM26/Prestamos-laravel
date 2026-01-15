<x-app-layout>
    
    <div class="card border-0 shadow bg-success text-white mb-4">
        <div class="card-body py-4 px-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-6 fw-bold mb-2 text-white">Instructores activos y disponibles</h1>
                    <p class="mb-0 text-white-50">
                        Revisa datos de contacto, estado y disponibilidad en un solo lugar.
                    </p>
                </div>
                <div class="col-md-4 text-center d-none d-md-block">
                    <i class="bi bi-people-fill display-3 text-white opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <section class="mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0">
                <div class="row g-3 align-items-center">
                    <div class="col-12 col-md">
                        <h5 class="fw-bold mb-1">Datos de instructores</h5>
                        <p class="text-muted small mb-0">Búsqueda rápida y estado actual</p>
                    </div>
                    <div class="col-12 col-md-5 col-lg-4">
                        <form id="searchForm" class="w-100">
                            <div class="input-group">
                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    type="text"
                                    id="searchInput"
                                    name="q"
                                    class="form-control"
                                    placeholder="Buscar instructor..."
                                    onkeyup="searchInstructors(this.value)">
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    
                    <thead class="table-light text-uppercase small text-muted">
                        <tr>
                            <th class="py-3">Instructor</th>
                            <th class="py-3">Documento</th>
                            <th class="py-3">Email institucional</th>
                            <th class="py-3">Email alternativo</th>
                            <th class="py-3">Celular</th>
                            <th class="py-3">Foto</th>
                            <th class="py-3">Tipo vinculacion</th>
                            <th class="py-3">Area</th>
                            <th class="py-3 text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($instructors as $instructor)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        {{ $instructor->Instruc_Nombres }} {{ $instructor->Instruc_Apellidos }}
                                    </div>
                                    <div class="text-muted small">ID: {{ $instructor->id }}</div>
                                </td>
                                <td class="text-dark">{{ $instructor->Instruc_Documento }}</td>
                                <td class="text-muted">{{ $instructor->Instruc_EmailInstitucional }}</td>
                                <td class="text-muted">{{ $instructor->Instruc_EmailAlternativo ?? '-' }}</td>
                                <td class="text-muted">{{ $instructor->Instruc_Celular }}</td>
                                <td class="text-muted">{{ $instructor->Instruc_Foto ?? '-' }}</td>
                                <td class="text-muted">{{ $instructor->Tipo_vinculacion_id ?? '-' }}</td>
                                <td class="text-muted">{{ $instructor->area_id ?? '-' }}</td>
                                <td class="text-center">
                                    @php
                                        $esDisponible = $instructor->Instruc_Estado == 1;
                                    @endphp
                                    <span class="badge rounded-pill px-3 py-2 {{ $esDisponible ? 'text-bg-success' : 'text-bg-danger' }}">
                                        {{ $esDisponible ? 'Disponible' : 'No disponible' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-5 text-center text-muted fst-italic">
                                    No se encontraron resultados para "{{ $search }}"
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-3 px-2 pb-3">
                <div class="text-muted small">
                    @if(method_exists($instructors, 'total'))
                        Mostrando <strong>{{ $instructors->firstItem() }}</strong> a
                        <strong>{{ $instructors->lastItem() }}</strong> de
                        <strong>{{ $instructors->total() }}</strong> resultados
                    @else
                        Mostrando resultados
                    @endif
                </div>
                <div>
                    {{ $instructors->links('vendor.pagination.custom') }}
                </div>
            </div>
        </div>
    </section>

    <x-slot name="scripts">
        <script>
            let typingTimer;
            const debounceTime = 300;

            function searchInstructors(query) {
                clearTimeout(typingTimer);

                typingTimer = setTimeout(() => {
                    fetch(`{{ route('instructors.search') }}?q=${encodeURIComponent(query)}`)
                        .then(res => res.json())
                        .then(res => updateTable(res.data))
                        .catch(() => showError());
                }, debounceTime);
            }

            function updateTable(instructors) {
                const tbody = document.querySelector('tbody');
                tbody.innerHTML = '';

                if (!instructors.length) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                No se encontraron instructores
                            </td>
                        </tr>`;
                    return;
                }

                instructors.forEach(instructor => {
                    const estadoClase = instructor.Instruc_Estado ? 'text-bg-success' : 'text-bg-danger';
                    const estadoTexto = instructor.Instruc_Estado ? 'Disponible' : 'No disponible';

                    const emailAlternativo = instructor.Instruc_EmailAlternativo || '-';
                    const foto = instructor.Instruc_Foto || '-';
                    const tipoVinculacion = instructor.Tipo_vinculacion_id || '-';
                    const area = instructor.area_id || '-';

                    tbody.innerHTML += `
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">
                                    ${instructor.Instruc_Nombres} ${instructor.Instruc_Apellidos}
                                </div>
                                <div class="text-muted small">ID: ${instructor.id}</div>
                            </td>
                            <td class="text-dark">${instructor.Instruc_Documento}</td>
                            <td class="text-muted">${instructor.Instruc_EmailInstitucional}</td>
                            <td class="text-muted">${emailAlternativo}</td>
                            <td class="text-muted">${instructor.Instruc_Celular}</td>
                            <td class="text-muted">${foto}</td>
                            <td class="text-muted">${tipoVinculacion}</td>
                            <td class="text-muted">${area}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill px-3 py-2 ${estadoClase}">
                                    ${estadoTexto}
                                </span>
                            </td>
                        </tr>`;
                });
            }

            function showError() {
                document.querySelector('tbody').innerHTML = `
                    <tr>
                        <td colspan="9" class="text-center text-danger py-4">
                            Error al cargar los datos
                        </td>
                    </tr>`;
            }
        </script>
    </x-slot>
</x-app-layout>
