@extends('template.base')

@section('title', $noticia->titulo . ' · newsletter')

@section('content')
<div class="row g-5">
    {{-- Main column (col-md-8) --}}
    <div class="col-md-8">
        {{-- Back button --}}
        <div class="mb-4">
            <a href="{{ route('noticia.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>

        {{-- Article --}}
        <article class="blog-post mb-5 pb-4 border-bottom">
            {{-- Main title --}}
            <h1 class="blog-post-title mb-3 fw-bold text-dark">
                {{ $noticia->titulo }}
            </h1>

            {{-- Metadata and time-based status badges --}}
            <div class="blog-post-meta d-flex flex-wrap align-items-center gap-2 mb-3 pb-3 border-bottom">
                <span class="text-secondary">
                    <i class="bi bi-calendar3 me-1"></i>
                    {{ $noticia->created_at->translatedFormat('d \d\e F \d\e Y \a \l\a\s H:i') }}
                </span>
                <span>&bull;</span>
                <span class="text-muted">
                    <i class="bi bi-clock me-1"></i> {{ $noticia->created_at->diffForHumans() }}
                </span>
                <span>&bull;</span>
                <span class="badge bg-secondary">
                    <i class="bi bi-chat-dots me-1"></i> {{ $noticia->comentarios->count() }} {{ $noticia->comentarios->count() === 1 ? 'comentario' : 'comentarios' }}
                </span>

                {{-- 20-minute control badge --}}
                @if($noticia->sePuedeEditar())
                    <span class="badge bg-warning text-dark" title="You have 20 minutes after publishing to edit it">
                        <i class="bi bi-stopwatch me-1"></i> {{ $noticia->minutosRestantesEdicion() }} min left to edit
                    </span>
                @else
                    <span class="badge bg-light text-muted border" title="More than 20 minutes have passed">
                        <i class="bi bi-lock me-1"></i> Editing closed (> 20 min)
                    </span>
                @endif

                {{-- Deletion status badge --}}
                @if($noticia->sePuedeBorrar())
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        <i class="bi bi-check-circle me-1"></i> Deletable (no comments)
                    </span>
                @else
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                        <i class="bi bi-shield-lock me-1"></i> Protected (has comments)
                    </span>
                @endif
            </div>

            {{-- Article management toolbar --}}
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 p-2 bg-light rounded border">
                <span class="small text-muted ps-2">
                    <i class="bi bi-gear me-1"></i> Manage article:
                </span>
                <div class="d-flex align-items-center gap-2">
                    {{-- Edit button --}}
                    @if($noticia->sePuedeEditar())
                        <a href="{{ route('noticia.edit', $noticia) }}" class="btn btn-sm btn-outline-warning text-dark">
                            <i class="bi bi-pencil me-1"></i> Edit Article
                        </a>
                    @else
                        <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-title="Cannot edit: more than 20 minutes have passed since publication">
                            <button class="btn btn-sm btn-outline-secondary disabled" type="button" disabled>
                                <i class="bi bi-pencil me-1"></i> Edit Article
                            </button>
                        </span>
                    @endif

                    {{-- Delete button --}}
                    @if($noticia->sePuedeBorrar())
                        <form action="{{ route('noticia.destroy', $noticia) }}" method="POST" class="d-inline confirm-dialog" data-message="Are you absolutely sure you want to delete the article '{{ addslashes($noticia->titulo) }}'? This action cannot be undone.">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash3 me-1"></i> Delete Article
                            </button>
                        </form>
                    @else
                        <span class="d-inline-block" tabindex="0" data-bs-toggle="tooltip" data-bs-title="Cannot delete because it has {{ $noticia->comentarios->count() }} associated comment(s)">
                            <button class="btn btn-sm btn-outline-danger disabled" type="button" disabled>
                                <i class="bi bi-trash3 me-1"></i> Delete Article
                            </button>
                        </span>
                    @endif
                </div>
            </div>

            {{-- Article content rendered from Markdown --}}
            <div class="blog-post-content fs-5 lh-lg my-4 text-dark">
                {!! \Illuminate\Support\Str::markdown($noticia->texto ?? '') !!}
            </div>
        </article>

        {{-- Comments section --}}
        <section class="mt-5" id="seccion-comentarios">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                <h3 class="fst-italic m-0">
                    <i class="bi bi-chat-left-dots text-primary me-2"></i>
                    Comments ({{ $noticia->comentarios->count() }})
                </h3>
                <a href="#form-comentario" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus-circle me-1"></i> Leave a comment
                </a>
            </div>

            {{-- Comments list --}}
            @forelse($noticia->comentarios->sortByDesc('created_at') as $comentario)
                <div class="card mb-3 shadow-sm border {{ $comentario->valoracion === 'pos' ? 'border-success-subtle' : 'border-danger-subtle' }}">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">
                                <i class="bi bi-person-circle text-secondary me-1"></i> Reader
                            </span>
                            <span class="text-muted small">&bull;</span>
                            <span class="text-muted small">
                                <i class="bi bi-calendar3 me-1"></i> {{ $comentario->created_at->translatedFormat('d/m/Y H:i') }}
                            </span>
                            <span class="text-muted small">({{ $comentario->created_at->diffForHumans() }})</span>
                        </div>

                        {{-- Rating badge --}}
                        <div>
                            @if($comentario->valoracion === 'pos')
                                <span class="badge bg-success">
                                    <i class="bi bi-hand-thumbs-up-fill me-1"></i> Positive
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-hand-thumbs-down-fill me-1"></i> Negative
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-body">
                        <p class="card-text text-dark mb-0" style="white-space: pre-line;">{{ $comentario->mensaje }}</p>
                    </div>

                    {{-- Comment footer with actions and 5-minute window control --}}
                    <div class="card-footer bg-light py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            @if($comentario->sePuedeModificarOBorrar())
                                <span class="badge bg-warning text-dark" title="You have 5 minutes after posting a comment to edit or delete it">
                                    <i class="bi bi-stopwatch me-1"></i> {{ $comentario->minutosRestantes() }} min left to edit or delete
                                </span>
                            @else
                                <span class="badge bg-light text-muted border">
                                    <i class="bi bi-lock me-1"></i> Comment locked (> 5 min)
                                </span>
                            @endif
                        </div>

                        {{-- Comment action buttons --}}
                        @if($comentario->sePuedeModificarOBorrar())
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('comentario.edit', $comentario) }}" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Edit comment">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>

                                <form action="{{ route('comentario.destroy', $comentario) }}" method="POST" class="d-inline confirm-dialog" data-message="Are you sure you want to delete this comment?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete comment">
                                        <i class="bi bi-trash3 me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-5 my-3 bg-light rounded border">
                    <div class="text-muted fs-1 mb-2"><i class="bi bi-chat-square-text"></i></div>
                    <h5 class="fw-bold">No comments yet</h5>
                    <p class="text-muted small mb-0">Be the first to share your thoughts on this article.</p>
                </div>
            @endforelse

            {{-- New comment form --}}
            <div id="form-comentario" class="card p-4 bg-light border-0 shadow-sm mt-4">
                <h4 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Leave your comment
                </h4>

                <form action="{{ route('comentario.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="noticia_id" value="{{ $noticia->id }}">

                    {{-- Message field --}}
                    <div class="mb-3">
                        <label for="mensaje" class="form-label fw-semibold">Your thoughts / comment <span class="text-danger">*</span></label>
                        <textarea name="mensaje" id="mensaje" rows="4" class="form-control @error('mensaje') is-invalid @enderror" placeholder="Write your comment here, respectfully..." required>{{ old('mensaje') }}</textarea>
                        @error('mensaje')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Rating field --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Article rating <span class="text-danger">*</span></label>
                        <div class="btn-group" role="group" aria-label="Comment rating">
                            <input type="radio" class="btn-check" name="valoracion" id="val_pos" value="pos" {{ old('valoracion', 'pos') === 'pos' ? 'checked' : '' }} required>
                            <label class="btn btn-outline-success" for="val_pos">
                                <i class="bi bi-hand-thumbs-up-fill me-1"></i> Positive
                            </label>

                            <input type="radio" class="btn-check" name="valoracion" id="val_neg" value="neg" {{ old('valoracion') === 'neg' ? 'checked' : '' }}>
                            <label class="btn btn-outline-danger" for="val_neg">
                                <i class="bi bi-hand-thumbs-down-fill me-1"></i> Negative
                            </label>
                        </div>
                        @error('valoracion')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i> You can edit or delete your comment during the first 5 minutes.
                        </small>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send-fill me-1"></i> Post Comment
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>

    {{-- Sidebar (col-md-4) --}}
    <div class="col-md-4">
        <div class="position-sticky" style="top: 2rem;">
            {{-- Widget 1: Article info --}}
            <div class="p-4 mb-3 bg-light rounded border">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-file-earmark-text text-primary me-1"></i> Article Info
                </h5>
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li class="mb-2">
                        <strong>ID:</strong> #{{ $noticia->id }}
                    </li>
                    <li class="mb-2">
                        <strong>Published on:</strong><br>
                        {{ $noticia->created_at->translatedFormat('d/m/Y H:i:s') }}
                    </li>
                    <li class="mb-2">
                        <strong>Total comments:</strong>
                        <span class="badge bg-primary ms-1">{{ $noticia->comentarios->count() }}</span>
                    </li>
                    @php
                        $pos = $noticia->comentarios->where('valoracion', 'pos')->count();
                        $neg = $noticia->comentarios->where('valoracion', 'neg')->count();
                    @endphp
                    <li class="mb-2">
                        <strong>Rating balance:</strong><br>
                        <span class="text-success me-2"><i class="bi bi-hand-thumbs-up-fill"></i> {{ $pos }} positive</span>
                        <span class="text-danger"><i class="bi bi-hand-thumbs-down-fill"></i> {{ $neg }} negative</span>
                    </li>
                </ul>
            </div>

            {{-- Widget 2: Rule status for this article --}}
            <div class="p-4 mb-3 border rounded bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-shield-check text-warning me-1"></i> Business Rules
                </h5>
                <div class="small text-secondary mb-3">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi {{ $noticia->sePuedeEditar() ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-muted' }} me-2"></i>
                        <strong>Article editing (20 min):</strong>
                    </div>
                    <p class="text-muted ms-4 mb-0">
                        @if($noticia->sePuedeEditar())
                            Open. <strong>{{ $noticia->minutosRestantesEdicion() }} minutes</strong> left.
                        @else
                            Locked. More than 20 minutes have passed.
                        @endif
                    </p>
                </div>

                <div class="small text-secondary">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi {{ $noticia->sePuedeBorrar() ? 'bi-check-circle-fill text-success' : 'bi-shield-lock-fill text-info' }} me-2"></i>
                        <strong>Article deletion:</strong>
                    </div>
                    <p class="text-muted ms-4 mb-0">
                        @if($noticia->sePuedeBorrar())
                            Allowed because it has no comments.
                        @else
                            Cannot be deleted due to referential integrity (it has comments).
                        @endif
                    </p>
                </div>
            </div>

            {{-- Widget 3: Other recent articles --}}
            @if(isset($otrasNoticias) && $otrasNoticias->isNotEmpty())
                <div class="p-4 mb-3 bg-light rounded border">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-journal-text text-primary me-1"></i> Other Articles
                    </h5>
                    <ul class="list-unstyled mb-0">
                        @foreach($otrasNoticias as $otra)
                            <li class="mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <a href="{{ route('noticia.show', $otra) }}" class="text-dark fw-semibold text-decoration-none d-block text-truncate">
                                    {{ $otra->titulo }}
                                </a>
                                <small class="text-muted d-block mt-1">
                                    <i class="bi bi-calendar3 me-1"></i> {{ $otra->created_at->diffForHumans() }}
                                </small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Widget 4: Quick action --}}
            <div class="p-3 border rounded bg-white text-center">
                <a href="{{ route('noticia.create') }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-plus-lg me-1"></i> Publish another article
                </a>
            </div>
        </div>
    </div>
</div>
@endsection