<div class="card h-100 shadow-sm">

    <div class="card-body">

        <div class="text-center mb-3">
            <i class="bi bi-book-fill text-primary display-3"></i>
        </div>

        <h5 class="card-title">
            {{ $buku->judul }}
        </h5>

        <p class="card-text mb-1">
            <strong>Pengarang:</strong>
            {{ $buku->pengarang }}
        </p>

        <p class="card-text mb-1">
            <strong>Harga:</strong>
            {{ $buku->harga_format }}
        </p>

        <p class="card-text mb-3">
            <strong>Stok:</strong>
            {{ $buku->stok }}
        </p>

        {{-- Badge kategori --}}
        <span class="badge bg-secondary">
            {{ $buku->kategori }}
        </span>

        {{-- Status ketersediaan --}}
        @if($buku->tersedia)
            <span class="badge bg-success">
                Tersedia
            </span>
        @else
            <span class="badge bg-danger">
                Habis
            </span>
        @endif

    </div>

    @if($showActions)
        <div class="card-footer">

            <a href="{{ route('buku.show', $buku->id) }}"
               class="btn btn-primary btn-sm">
                Detail
            </a>

            <a href="{{ route('buku.edit', $buku->id) }}"
               class="btn btn-warning btn-sm">
                Edit
            </a>

        </div>
    @endif

</div>