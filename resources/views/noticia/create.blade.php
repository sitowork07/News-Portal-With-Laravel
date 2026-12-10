@extends('template.base')

@section('title', 'Publish New Article · newsletter')

@section('content')
<div class="row g-5">
    {{-- Form column (col-md-8) --}}
    <div class="col-md-8">
        {{-- Back button --}}
        <div class="mb-4">
            <a href="{{ route('noticia.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to Home
            </a>
        </div>

        <div class="card shadow-sm border-0 bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <h1 class="h2 fw-bold text-dark mb-1">
                    <i class="bi bi-pencil-square text-primary me-2"></i> Publish New Article
                </h1>
                <p class="text-muted small mb-0">
                    Share an article, current news or analysis with the community.
                </p>
            </div>

            <form action="{{ route('noticia.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Title field --}}
                <div class="mb-4">
                    <label for="titulo" class="form-label fw-bold">
                        Article title <span class="text-danger">*</span>
                    </label>
                    <input type="text"
                           name="titulo"
                           id="titulo"
                           class="form-control form-control-lg @error('titulo') is-invalid @enderror"
                           placeholder="Example: Major breakthrough in open-source technologies"
                           value="{{ old('titulo') }}"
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
                              rows="10"
                              class="form-control font-monospace @error('texto') is-invalid @enderror"
                              placeholder="# Write your article here...&#10;&#10;You can use bold with **text**, italics with *text*, lists or blockquotes.">{{ old('texto') }}</textarea>
                    @error('texto')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted small">
                        You can type the text here or attach a <code>.md</code> file below.
                    </div>
                </div>

                {{-- Upload .md or .txt file field --}}
                <div class="mb-4 p-3 bg-light rounded border">
                    <label for="archivo_md" class="form-label fw-bold mb-1">
                        <i class="bi bi-filetype-md text-primary me-1"></i> Optional: upload a <code>.md</code> o <code>.txt</code>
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
                        If you select a file, its text will be used as the article content (max. 2 MB).
                    </div>
                </div>

                {{-- Action buttons --}}
                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('noticia.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-send-fill me-1"></i> Publish Article
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar (help) (col-md-4) --}}
    <div class="col-md-4">
        <div class="position-sticky" style="top: 2rem;">
            {{-- Widget 1: Markdown formatting guide --}}
            <div class="p-4 mb-3 bg-light rounded border">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-markdown-fill text-primary me-1"></i> Markdown Quick Guide
                </h5>
                <p class="small text-muted mb-3">You can enrich your text using standard Markdown syntax:</p>
                <div class="small">
                    <div class="mb-2">
                        <code># Heading 1</code> &rarr; Large title
                    </div>
                    <div class="mb-2">
                        <code>## Heading 2</code> &rarr; Subtitle
                    </div>
                    <div class="mb-2">
                        <code>**bold**</code> &rarr; <strong>bold</strong>
                    </div>
                    <div class="mb-2">
                        <code>*italic*</code> &rarr; <em>italic</em>
                    </div>
                    <div class="mb-2">
                        <code>> Quote</code> &rarr; Blockquote
                    </div>
                    <div class="mb-2">
                        <code>- Item</code> &rarr; Bulleted list
                    </div>
                    <div class="mb-2">
                        <code>[Link](https://...)</code> &rarr; Web link
                    </div>
                </div>
            </div>

            {{-- Widget 2: Rules reminder --}}
            <div class="p-4 mb-3 border rounded bg-white shadow-sm">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-shield-check text-warning me-1"></i> Publishing Rules
                </h5>
                <ul class="list-unstyled mb-0 small text-secondary">
                    <li class="mb-3 d-flex align-items-start">
                        <i class="bi bi-stopwatch text-warning fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>20-minute window:</strong>
                            <p class="mb-0 text-muted">Once published, you have exactly 20 minutes to make any edits.</p>
                        </div>
                    </li>
                    <li class="d-flex align-items-start">
                        <i class="bi bi-slash-circle text-danger fs-5 me-2 flex-shrink-0"></i>
                        <div>
                            <strong>Comment protection:</strong>
                            <p class="mb-0 text-muted">You cannot delete the article once it receives its first comment.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection