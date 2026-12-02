@foreach ($items as $post)
    @php
        $categoriaTipo = $post->category?->type ?? 'info';
        $icone = $iconeMap[$categoriaTipo] ?? 'bi-megaphone-fill';
        $label = $labelMap[$categoriaTipo] ?? 'Aviso';
    @endphp

    <a href="{{ route('site.posts.show', $post->slug) }}"
        class="posts-item delay-{{ ($loop->index % 4) + 1 }}">
        @if (filled($post->image))
            <div class="posts-cover">
                <img src="{{ Storage::url($post->image) }}" alt="Capa: {{ $post->title }}" loading="lazy"
                    onerror="this.remove(); const fallback = this.parentElement.querySelector('.posts-cover-fallback'); if (fallback) { fallback.classList.remove('d-none'); }">
                <div class="posts-cover-fallback type-{{ $categoriaTipo }} d-none" aria-hidden="true">
                    <i class="bi {{ $icone }}"></i>
                </div>
            </div>
        @else
            <div class="posts-icon type-{{ $categoriaTipo }}" aria-hidden="true">
                <i class="bi {{ $icone }}"></i>
            </div>
        @endif

        <div class="posts-body">
            <div class="posts-titulo">{{ $post->title }}</div>
            @if (!empty($post->resume))
                <div class="posts-resume">{!! $post->resume !!}</div>
            @endif
            <div class="posts-meta">
                <span class="posts-data">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $post->published_at?->format('d/m/Y') ?? $post->created_at->format('d/m/Y') }}
                </span>
                <span class="posts-badge badge-{{ $categoriaTipo }}">{{ $label }}</span>
            </div>
        </div>
        <i class="bi bi-arrow-right posts-arrow"></i>
    </a>
@endforeach
