@extends('layouts.app')

@section('title', 'Tambah Anime - MiniAnimeList')

@section('content')

    <main class="main-content">
        <div class="form-wrapper">
            <h2>Add New Anime</h2>

            {{-- Tampilkan error validasi --}}
            @if($errors->any())
                <div class="flash-error">
                    <ul style="margin:0; padding-left:16px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('anime.store') }}" method="POST">
                @csrf

                <label for="judul">Judul *</label>
                <input type="text" id="judul" name="judul"
                       value="{{ old('judul') }}" placeholder="e.g. Attack on Titan" required>

                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="">-- Pilih Type --</option>
                    @foreach(['TV Series','Movie','OVA','ONA','Special'] as $t)
                        <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>

                <label for="genre">Genre *</label>
                <input type="text" id="genre" name="genre"
                       value="{{ old('genre') }}" placeholder="e.g. Action, Fantasy" required>

                <label for="studio">Studio</label>
                <input type="text" id="studio" name="studio"
                       value="{{ old('studio') }}" placeholder="e.g. MAPPA">

                <label for="rating">Rating (0–10)</label>
                <input type="number" id="rating" name="rating" step="0.1" min="0" max="10"
                       value="{{ old('rating') }}" placeholder="e.g. 8.5">

                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach(['Plan to Watch','Watching','Completed','Dropped'] as $s)
                        <option value="{{ $s }}" {{ old('status', 'Plan to Watch') == $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>

                <label for="episode">Jumlah Episode</label>
                <input type="number" id="episode" name="episode" min="0"
                       value="{{ old('episode') }}" placeholder="e.g. 24">

                <div style="display:flex; gap:10px; margin-top:24px">
                    <a href="{{ route('anime.index') }}"
                       style="flex:1; padding:12px; text-align:center; border:1px solid var(--mal-border);
                              border-radius:4px; color:var(--mal-text-dim); text-decoration:none;
                              font-weight:700; font-size:14px; transition:0.2s ease"
                       onmouseover="this.style.borderColor='var(--mal-blue)'"
                       onmouseout="this.style.borderColor='var(--mal-border)'">
                        ← Kembali
                    </a>
                    <button type="submit" style="flex:2">Simpan Anime</button>
                </div>
            </form>
        </div>
    </main>

@endsection