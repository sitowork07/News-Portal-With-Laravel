@extends('template.base')

@section('title', 'Edit Article: ' . $noticia->titulo . ' · newsletter')

@section('content')
<div class="row g-5">
    {{-- Form column (col-md-8) --}}
    <div class="col-md-8">
        {{-- Back button --}}
        <div class="mb-4">
            <a href="{{ route('noticia.show', $noticia) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Article
            </a>
        </div>

        <div class="card shadow-sm border-0 bg-white p-4 p-md-5">
            {{-- Header --}}
            <div class="border-bottom pb-3 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h1 class="h2 fw-bold text-dark mb-1">
                        <i class="bi bi-pencil-square text-warning me-2"></i> Edit Article
                    </h1>
                    <span class="badge bg-secondary">
                        ID: #{{ $noticia->id }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    Update the title or content of the article before the time window expires.
                </p>
            </div>

            {{-- Info alert with remaining minutes counter --}}
            <div class="alert alert-warning border-warning-subtle d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-stopwatch-fill fs-3 text-warning me-3 flex-shrink-0"></i>
                <div>
                    <strong>Editing window open:</strong>
                    <div class="small">
                        You have <strong>{{ $noticia->minutosRestantesEdicion() }} minutes</strong> left to save changes to this article. Once 20 minutes have passed since publication, editing is permanently locked.
                    </div>
                </div>
            </div>

            <form action="{{ route('noticia.update', $noticia) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Title field --}}
                <div class="mb-4">
                    <label for="titulo" class="form-label fw-bold">
                        Article title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="titulo"
                           id="titulo"
                           class="form-control form-control-lg @error('titulo') is-invalid @enderror"
                           value="{{ old('titulo', $noticia->titulo) }}"
                           maxlength="200"
                           required>
                    @error('titulo')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted small">
                        Must be 200 characters or fewer.
                    </div>
                </div>

                {{-- Text field (Markdown) --}}
                <div class="mb-4">
                    <label for="texto" class="form-label fw-bold">
                        Article content (Markdown supported)
                    </label>
                    <textarea name="texto"
                              id="texto"
                              rows="12"
                              class="form-control font-monospace @error('texto') is-invalid @enderror"
                              placeholder="Write the content in Markdown...">{{ old('texto', $noticia->texto) }}</textarea>
                    @error('texto')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted small">
                        You can edit the text directly or replace it by attaching a new <code>.md</code> o <code>.txt</code>.
                    </div>
                </div>

                {{-- Replace with .md or .txt file field --}}
                <div class="mb-4 p-3 bg-light rounded border">
                    <label for="archivo_md" class="form-label fw-bold mb-1">
                        <i class="bi bi-filetype-md text-primary me-1"></i> Optional: replace the content by uploading a <code>.md</code> o <code>.txt</code>
                    </label>
                    <input type="file"
                           name="archivo_md"
                           id="archivo_md"
                           class="form-control @error('archivo_md') is-invalid @enderror"
                           accept=".md,.txt,text/plain,text/markdown">
                    @error('archivo_md')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted small">
                        If you select a file, its text will replace the current content on save (max. 2 MB).
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('noticia.show', $noticia) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar (information) (col-md-4) --}}
    <div class="col-md-4">
        <div class="position-sticky" style="top: 2rem;">
            {{-- Widget 1: Article details --}}
            <div class="p-4 mb-3 bg-light rounded border">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-info-circle text-primary me-1"></i> Article Details
                </h5>
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li class="mb-2">
                        <strong>Published:</strong><br>
                        {{ $noticia->created_at->translatedFormat('d/m/Y H:i:s') }}
                    </li>
                    <li class="mb-2">
                        <strong>Last updated:</strong><br>
                        {{ $noticia->updated_at->translatedFormat('d/m/Y H:i:s') }}
                    </li>
                    <li class="mb-2">
                        <strong>Comments:</strong>
                        <span class="badge bg-secondary ms-1">{{ $noticia->comentarios->count() }}</span>
                    </li>
                </ul>
            </div>

            {{-- Widget 2: Rules reminder --}}
            <div class="p-4 mb-3 border rounded bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-shield-check text-warning me-1"></i> Editing Rules
                </h5>
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-clock-history text-warning fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Strict 20-minute limit:</strong>
                            <p class="mb-0 text-muted">Make sure to submit the form before the 20 minutes are up; otherwise the request will be rejected.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-chat-square-dots text-info fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Existing comments:</strong>
                            <p class="mb-0 text-muted">Editing is allowed regardless of existing comments, as long as it is within the time window.</p>
                        </div>
                    </li>
                </ul>
            </div>

            {{-- Widget 3: Article link --}}
            <div class="p-3 border rounded bg-white text-center">
                <a href="{{ route('noticia.show', $noticia) }}" class="btn btn-outline-primary btn-sm w-100">
                    <i class="bi bi-eye me-1"></i> View Article on the Blog
                </a>
            </div>
        </div>
    </div>
</div>
@endsection