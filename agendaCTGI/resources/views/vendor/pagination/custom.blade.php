@if ($paginator->hasPages())
    <nav>
        <ul class="pagination justify-content-center">
            {{-- Botón Anterior --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link bg-light text-dark border-dark">&lt;</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link bg-light text-dark border-dark" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lt;</a>
                </li>
            @endif

            {{-- Números --}}
            @foreach ($elements as $element)
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link bg-secondary text-dark border-dark">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link bg-light text-dark border-dark" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Botón Siguiente --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link bg-light text-dark border-dark" href="{{ $paginator->nextPageUrl() }}" rel="next">&gt;</a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link bg-light text-dark border-dark">&gt;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
    /* Aplica a todos los enlaces de paginación */
    .pagination .page-link:hover {
        background-color: #0474d6ff !important; /* gris oscuro */
        color: #fff !important; /* blanco */
        border-color: #6c757d !important;
        

    }
</style>
