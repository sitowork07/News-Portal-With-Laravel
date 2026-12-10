@extends('template.base')

@section('title', 'Newsletter · Home & News')

@section('header')
    <h1 class="display-4 fw-bold">News</h1>
    <p class="lead mb-0">Current affairs and community discussion</p>
@endsection

{{-- 1. Main featured article (Jumbotron-style hero banner) --}}
@section('hero')
    @if(isset($noticias) && $noticias->isNotEmpty())
        @php
            $destacada = $noticias->first();
        @endphp
        <div class="p-4 p-md-5 mb-4 rounded text-bg-dark position-relative overflow-hidden shadow-sm">
            <div class="col-md-9 px-0">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary text-uppercase px-2 py-1">
                        <i class="bi bi-star-fill me-1"></i> Latest Article
                    </span>
                    <span class="text-white-50 small">
                        <i class="bi bi-clock me-1"></i> {{ $destacada->created_at->diffForHumans() }}
                    </span>
                    <span class="badge bg-secondary">
                        <i class="bi bi-chat-dots me-1"></i> {{ $destacada->comentarios_count }} {{ $destacada->comentarios_count === 1 ? 'comentario' : 'comentarios' }}
                    </span>
                </div>
                <h1 class="display-5 fst-italic fw-bold text-white mb-3">
                    <a href="{{ route('noticia.show', $destacada) }}" class="text-white text-decoration-none">
                        {{ $destacada->titulo }}
                    </a>
                </h1>
                <p class="lead my-3 text-light text-opacity-75">
                    {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($destacada->texto ?? '')), 220) }}
                </p>
                <p class="lead mb-0">
                    <a href="{{ route('noticia.show', $destacada) }}" class="text-white fw-bold text-decoration-underline">
                        Continue reading... <i class="bi bi-arrow-right"></i>
                    </a>
                </p>
            </div>
        </div>
    @endif
@endsection

{{-- 2. Secondary featured cards (2 columns) --}}
@section('featured')
    @if(isset($noticias) && $noticias->count() > 1)
        <div class="row mb-2">
            @foreach($noticias->skip(1)->take(2) as $secundaria)
                <div class="col-md-6">
                    <div class="row g-0 border rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative card-post bg-white">
                        <div class="col p-4 d-flex flex-column position-static">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-chat-left-text text-primary me-1"></i> {{ $secundaria->comentarios_count }} comentarios
                                </span>
                                <small class="text-muted">{{ $secundaria->created_at->translatedFormat('d M, Y') }}</small>
                            </div>
                            <h4 class="mb-2 fw-bold text-truncate" title="{{ $secundaria->titulo }}">
                                {{ $secundaria->titulo }}
                            </h4>
                            <p class="card-text mb-auto text-secondary small">
                                {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($secundaria->texto ?? '')), 120) }}
                            </p>
                            <div class="pt-2">
                                <a href="{{ route('noticia.show', $secundaria) }}" class="stretched-link text-primary fw-semibold text-decoration-none">
                                    Read full article <i class="bi bi-chevron-right small"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

{{-- 3. Main content: two-column layout (col-md-8 and col-md-4) --}}
@section('content')
<div class="container my-5">
    @yield('hero')
    @yield('featured')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

<div class="row g-5">
    {{-- Main articles column --}}
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
            <h3 class="fst-italic m-0">
                <i class="bi bi-newspaper me-2 text-primary"></i> Recent Posts
            </h3>
            <a href="{{ route('noticia.create') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Article
            </a>
        </div>

        @if(!isset($noticias) || $noticias->isEmpty())
            <div class="text-center py-5 my-4 bg-light rounded border">
                <div class="display-3 text-muted mb-3"><i class="bi bi-journal-x"></i></div>
                <h4 class="fw-bold">No articles published yet</h4>
                <p class="text-muted">Be the first to share an article or start a discussion with the community.</p>
                <a href="{{ route('noticia.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-pencil-square me-1"></i> Publish the first article
                </a>
            </div>
        @else
            @foreach($noticias as $noticia)
                @php
                    $fechaLimiteEdicion = $noticia->created_at?->copy()->addMinutes(20);
                    $puedeEditar = $fechaLimiteEdicion?->isFuture() ?? false;
                    $minutosRestantes = $puedeEditar
                        ? (int) ceil(now()->diffInSeconds($fechaLimiteEdicion) / 60)
                        : 0;
                    $puedeBorrar = (int) $noticia->comentarios_count === 0;
                @endphp
                <article class="blog-post mb-5 pb-4 border-bottom">
                    {{-- Title --}}
                    <h2 class="blog-post-title mb-2">
                        <a href="{{ route('noticia.show', $noticia) }}">
                            {{ $noticia->titulo }}
                        </a>
                    </h2>

                    {{-- Metadata and time-based badges --}}
                    <p class="blog-post-meta d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span>
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $noticia->created_at->translatedFormat('d/m/Y H:i') }}
                        </span>
                        <span>&bull;</span>
                        <span class="badge bg-secondary">
                            <i class="bi bi-chat-dots me-1"></i> {{ $noticia->comentarios_count }} {{ $noticia->comentarios_count === 1 ? 'comentario' : 'comentarios' }}
                        </span>

                        {{-- 20-minute control badge --}}
                        @if($puedeEditar)
                            <span class="badge bg-warning text-dark" title="You have 20 minutes after publishing to edit it">
                                <i class="bi bi-stopwatch me-1"></i> {{ $minutosRestantes }} min left to edit
                            </span>
                        @else
                            <span class="badge bg-light text-muted border" title="More than 20 minutes have passed">
                                <i class="bi bi-lock me-1"></i> Editing closed
                            </span>
                        @endif

                        {{-- Deletion status badge --}}
                        @if($puedeBorrar)
                            <span class="badge bg-success-subtle text-success border border-success-subtle">
                                <i class="bi bi-check-circle me-1"></i> No comments (deletable)
                            </span>
                        @else
                            <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                                <i class="bi bi-shield-lock me-1"></i> Has comments
                            </span>
                        @endif
                    </p>

                    {{-- Content excerpt --}}
                    <div class="blog-post-content mb-3 text-secondary">
                        {{ \Illuminate\Support\Str::limit(strip_tags(\Illuminate\Support\Str::markdown($noticia->texto ?? '')), 280) }}
                    </div>

                    {{-- Action buttons bar --}}
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2">
                        <a href="{{ route('noticia.show', $noticia) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-book-half me-1"></i> Read more
                        </a>

                        <div class="d-flex align-items-center gap-2">
                            {{-- Edit button: enabled if < 20 min --}}
                            @if($puedeEditar)
                                <a href="{{ route('noticia.edit', $noticia) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                            @else
                                <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-title="Cannot edit: more than 20 minutes have passed since publication">
                                    <button class="btn btn-sm btn-outline-secondary disabled" type="button" disabled>
                                        <i class="bi bi-pencil me-1"></i> Edit
                                    </button>
                                </span>
                            @endif

                            {{-- Delete button: enabled only if there are no comments --}}
                            @if($puedeBorrar)
                                <form action="{{ route('noticia.destroy', $noticia) }}" method="POST" class="d-inline confirm-dialog" data-message="Are you sure you want to delete the article '{{ addslashes($noticia->titulo) }}'? This action cannot be undone.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash3 me-1"></i> Delete
                                    </button>
                                </form>
                            @else
                                <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-title="Cannot delete because it has {{ $noticia->comentarios_count }} associated comment(s)">
                                    <button class="btn btn-sm btn-outline-danger disabled" type="button" disabled>
                                        <i class="bi bi-trash3 me-1"></i> Delete
                                    </button>
                                </span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach

            {{-- Bootstrap 5 pagination --}}
            @if(method_exists($noticias, 'links'))
                <div class="d-flex justify-content-center my-4">
                    {{ $noticias->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
        <div class="position-sticky" style="top: 2rem;">
            {{-- Widget 1: About the blog --}}
            <div class="p-4 mb-3 bg-light rounded border">
                <h5 class="fst-italic fw-bold text-dark mb-2">
                    <i class="bi bi-info-circle text-primary me-1"></i> About newsletter
                </h5>
                <p class="mb-0 small text-secondary">
                    A news and community discussion portal. Publish your articles in plain text or Markdown, and join in by rating and commenting on community articles.
                </p>
            </div>

            {{-- Widget 2: System rules --}}
            <div class="p-4 mb-3 border rounded bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-shield-check text-warning me-1"></i> System Rules
                </h5>
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-clock-history text-warning fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Editing articles:</strong>
                            <p class="mb-0 text-muted">You have <strong>20 minutes</strong> after publishing to edit it.</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-slash-circle text-danger fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Deleting articles:</strong>
                            <p class="mb-0 text-muted">Articles can only be deleted if they have <strong>no comments</strong>.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-chat-square-dots text-info fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Moderating comments:</strong>
                            <p class="mb-0 text-muted">Comments can only be edited or deleted during the first <strong>5 minutes</strong>.</p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Widget 3: Quick stats --}}
            <div class="p-4 mb-3 bg-light rounded border">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-bar-chart-line text-success me-1"></i> Statistics
                </h5>
                <div class="row text-center g-2">
                    <div class="col-6">
                        <div class="p-2 bg-white rounded border">
                            <div class="fs-4 fw-bold text-primary">
                                {{ method_exists($noticias, 'total') ? $noticias->total() : $noticias->count() }}
                            </div>
                            <small class="text-muted">News</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 bg-white rounded border">
                            <div class="fs-4 fw-bold text-success">
                                {{ $totalComentarios ?? \App\Models\Comentario::count() }}
                            </div>
                            <small class="text-muted">Comments</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Widget 4: Quick links --}}
            <div class="p-3 border rounded bg-white text-center">
                <a href="{{ route('noticia.create') }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-pencil-square me-1"></i> Publish new article
                </a>
            </div>
        </div>
    </div>
</div>
</div>
@endsection