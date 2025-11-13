@if ($paginator->hasPages())
    <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
        <div class="pagination d-flex justify-content-center mt-5">

            {{-- Lien vers la page précédente --}}
            @if ($paginator->onFirstPage())
                <a href="javascript:void(0)" class="rounded disabled">&laquo;</a>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="rounded">&laquo;</a>
            @endif

            {{-- Liens de pages --}}
            @foreach ($elements as $element)
                {{-- Séparateur "..." --}}
                @if (is_string($element))
                    <a href="javascript:void(0)" class="rounded disabled">{{ $element }}</a>
                @endif

                {{-- Numéros de pages --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a href="javascript:void(0)" class="active rounded">{{ $page }}</a>
                        @else
                            <a href="{{ $url }}" class="rounded">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Lien vers la page suivante --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="rounded">&raquo;</a>
            @else
                <a href="javascript:void(0)" class="rounded disabled">&raquo;</a>
            @endif

        </div>
    </div>
@endif
