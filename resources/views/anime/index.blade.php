@extends('layouts.app')

@section('title', 'MiniAnimeList - Anime Collection')

@section('content')

    <div class="hero-strip">
        <div class="hero-inner">
            <span class="hero-label">MY LIST</span>
            <h1 class="hero-title">Anime Collection</h1>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $anime->count() }}</span>
                    <span class="stat-label">Total Anime</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">{{ $anime->where('status', 'Watching')->count() }}</span>
                    <span class="stat-label">Watching</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">{{ $anime->where('status', 'Completed')->count() }}</span>
                    <span class="stat-label">Completed</span>
                </div>
            </div>
        </div>
    </div>

    <div class="filter-bar">
        <div class="filter-inner">
            <span class="filter-label">Sort by:</span>
            <button class="filter-btn active" data-sort="rating">Rating</button>
            <button class="filter-btn" data-sort="title">Title</button>
            <button class="filter-btn" data-sort="status">Status</button>
            <button class="filter-btn" data-sort="type">Type</button>
        </div>
    </div>

    {{-- Flash message sukses --}}
    @if(session('success'))
        <div class="flash-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    <main class="main-content">
        <div class="container">

            <a href="{{ route('anime.create') }}" class="card add-card">
                <div class="add-icon">+</div>
                <span class="add-label">Add New Anime</span>
            </a>

            @forelse($anime as $index => $row)
                <div class="card anime-card"
                     data-rating="{{ $row->rating }}"   
                     data-title="{{ strtolower($row->judul) }}"
                     data-status="{{ strtolower($row->status) }}"
                     data-type="{{ strtolower($row->type) }}">

                    <div class="rank-badge">#{{ $index + 1 }}</div>

                    <div class="card-header">
                        <div class="card-type-tag">{{ $row->type }}</div>
                        <div class="card-status-dot {{ strtolower(str_replace(' ', '-', $row->status)) }}"></div>
                    </div>

                    <h3 class="card-title">{{ $row->judul }}</h3>

                    <div class="card-meta">
                        <span class="meta-item studio-icon">{{ $row->studio }}</span>
                        <span class="meta-item genre-tag">{{ $row->genre }}</span>
                    </div>

                    <div class="card-divider"></div>

                    <div class="card-bottom">
                        <div class="rating-block">
                            <span class="star">★</span>
                            <span class="rating-score">{{ $row->rating }}</span>
                            <span class="rating-max">/10</span>
                        </div>
                        <div class="episode-block">
                            <span class="ep-count">{{ $row->episode }}</span>
                            <span class="ep-label">eps</span>
                        </div>
                    </div>

                    <div class="status-badge {{ strtolower(str_replace(' ', '-', $row->status)) }}">
                        {{ $row->status }}
                    </div>

                    <div class="actions">
                        <a href="{{ route('anime.edit', $row->id) }}" class="btn-edit">✎ Edit</a>

                        <form action="{{ route('anime.destroy', $row->id) }}" method="POST"
                            onsubmit="return confirm('Hapus anime ini?')"
                            style="flex:1; margin:0; padding:0; display:flex;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" style="width:100%; margin:0;">✕ Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1; text-align:center; padding:60px; color:var(--mal-text-dim)">
                    <p style="font-size:18px; margin-bottom:12px">Belum ada anime di list kamu.</p>
                    <a href="{{ route('anime.create') }}" class="btn-edit" style="padding:10px 24px">+ Tambah Sekarang</a>
                </div>
            @endforelse

        </div>
    </main>

@endsection

@section('scripts')
<script>
    const container  = document.querySelector('.container');
    const addCard    = document.querySelector('.add-card');
    const filterBtns = document.querySelectorAll('.filter-btn');

    function getCards() {
        return [...document.querySelectorAll('.anime-card')];
    }

    function sortCards(sortBy) {
        const cards = getCards();

        cards.sort((a, b) => {
            if (sortBy === 'rating') {
                return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
            } else if (sortBy === 'title') {
                return a.dataset.title.localeCompare(b.dataset.title);
            } else if (sortBy === 'status') {
                const order = { 'watching': 0, 'completed': 1, 'plan to watch': 2, 'dropped': 3 };
                return (order[a.dataset.status] ?? 9) - (order[b.dataset.status] ?? 9);
            } else if (sortBy === 'type') {
                return a.dataset.type.localeCompare(b.dataset.type);
            }
            return 0;
        });

        container.innerHTML = '';
        container.appendChild(addCard);
        cards.forEach((card, i) => {
            const badge = card.querySelector('.rank-badge');
            if (badge) badge.textContent = '#' + (i + 1);
            card.style.animation = 'none';
            card.offsetHeight;
            card.style.animation = '';
            card.style.animationDelay = (i * 0.05) + 's';
            container.appendChild(card);
        });
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            sortCards(btn.dataset.sort);
        });
    });
</script>
@endsection