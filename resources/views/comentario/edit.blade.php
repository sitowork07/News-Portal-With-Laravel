@extends('template.base')

@section('title', 'Edit comment · newsletter')

@section('content')
<div class="row g-5 justify-content-center">
    <div class="col-lg-8">
        <div class="mb-4">
            <a href="{{ route('noticia.show', $comentario->noticia) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back to article
            </a>
        </div>

        <div class="card shadow-sm border-0 bg-white p-4 p-md-5">
            <div class="border-bottom pb-3 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h1 class="h2 fw-bold text-dark mb-1">
                        <i class="bi bi-pencil-square text-warning me-2"></i> Edit comment
                    </h1>
                    <span class="badge bg-secondary">
                        ID: #{{ $comentario->id }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    Update your comment before the 5-minute window expires.
                </p>
            </div>

            <div class="alert alert-warning border-warning-subtle d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-stopwatch-fill fs-3 text-warning me-3 flex-shrink-0"></i>
                <div>
                    <strong>Editing window open:</strong>
                    <div class="small">
                        You have <strong>{{ $comentario->minutosRestantes() }} minutes</strong> left to save your changes.
                    </div>
                </div>
            </div>

            <form action="{{ route('comentario.update', $comentario) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="noticia_id" value="{{ $comentario->noticia_id }}">

                <div class="mb-4">
                    <label for="mensaje" class="form-label fw-bold">
                        Your comment <span class="text-danger">*</span>
                    </label>
                    <textarea name="mensaje" id="mensaje" rows="5" class="form-control @error('mensaje') is-invalid @enderror" placeholder="Write your comment here..." maxlength="300" required>{{ old('mensaje', $comentario->mensaje) }}</textarea>
                    @error('mensaje')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                    <div class="form-text text-muted small">
                        Maximum 300 characters.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold d-block">
                        Article rating <span class="text-danger">*</span>
                    </label>
                    <div class="btn-group" role="group" aria-label="Comment rating">
                        <input type="radio" class="btn-check" name="valoracion" id="val_pos" value="pos" {{ old('valoracion', $comentario->valoracion) === 'pos' ? 'checked' : '' }} required>
                        <label class="btn btn-outline-success" for="val_pos">
                            <i class="bi bi-hand-thumbs-up-fill me-1"></i> Positive
                        </label>

                        <input type="radio" class="btn-check" name="valoracion" id="val_neg" value="neg" {{ old('valoracion', $comentario->valoracion) === 'neg' ? 'checked' : '' }}>
                        <label class="btn btn-outline-danger" for="val_neg">
                            <i class="bi bi-hand-thumbs-down-fill me-1"></i> Negative
                        </label>
                    </div>
                    @error('valoracion')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                    <a href="{{ route('noticia.show', $comentario->noticia) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Save changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
