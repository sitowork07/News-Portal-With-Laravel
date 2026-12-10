<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Noticia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoticiaController extends Controller
{
    public function index(): View
    {
        $noticias = Noticia::withCount('comentarios')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        $totalComentarios = Comentario::count();

        return view('noticia.index', compact('noticias', 'totalComentarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('noticia.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'texto' => ['nullable', 'required_without:archivo_md', 'string'],
            'archivo_md' => ['nullable', 'file', 'mimes:md,txt', 'max:2048'],
        ], [
            'titulo.required' => 'The article title is required.',
            'titulo.max' => 'The title may not exceed 200 characters.',
            'texto.required_without' => 'You must enter the article text or upload a .md/.txt file.',
            'archivo_md.mimes' => 'The file must be a .md or .txt file.',
            'archivo_md.max' => 'The file may not exceed 2 MB.',
        ]);

        $texto = $validated['texto'] ?? '';

        if (isset($validated['archivo_md'])) {
            $texto = $validated['archivo_md']->get();
        }

        $noticia = Noticia::create([
            'titulo' => $validated['titulo'],
            'texto' => $texto,
        ]);

        return redirect()->route('noticia.show', $noticia)->with('success', 'Article published successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string|Noticia $id): View
    {
        $noticia = $id instanceof Noticia ? $id : Noticia::findOrFail($id);
        $noticia->load('comentarios');

        $otrasNoticias = Noticia::where('id', '!=', $noticia->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        return view('noticia.show', compact('noticia', 'otrasNoticias'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string|Noticia $id): View|RedirectResponse
    {
        $noticia = $id instanceof Noticia ? $id : Noticia::findOrFail($id);

        if (! $noticia->sePuedeEditar()) {
            return redirect()->route('noticia.show', $noticia)
                ->withErrors(['error' => 'This article can no longer be edited: more than 20 minutes have passed since it was published.']);
        }

        return view('noticia.edit', compact('noticia'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|Noticia $id): RedirectResponse
    {
        $noticia = $id instanceof Noticia ? $id : Noticia::findOrFail($id);

        if (! $noticia->sePuedeEditar()) {
            return redirect()->route('noticia.show', $noticia)
                ->withErrors(['error' => 'This article can no longer be edited: more than 20 minutes have passed since it was published.']);
        }

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'texto' => ['nullable', 'required_without:archivo_md', 'string'],
            'archivo_md' => ['nullable', 'file', 'mimes:md,txt', 'max:2048'],
        ], [
            'titulo.required' => 'The article title is required.',
            'titulo.max' => 'The title may not exceed 200 characters.',
            'texto.required_without' => 'You must enter the article text or upload a .md/.txt file.',
            'archivo_md.mimes' => 'The file must be a .md or .txt file.',
            'archivo_md.max' => 'The file may not exceed 2 MB.',
        ]);

        $texto = $validated['texto'] ?? '';

        if (isset($validated['archivo_md'])) {
            $texto = $validated['archivo_md']->get();
        }

        $noticia->update([
            'titulo' => $validated['titulo'],
            'texto' => $texto,
        ]);

        return redirect()->route('noticia.show', $noticia)->with('success', 'Article updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|Noticia $id): RedirectResponse
    {
        $noticia = $id instanceof Noticia ? $id : Noticia::findOrFail($id);

        if (! $noticia->sePuedeBorrar()) {
            return back()->withErrors(['error' => 'This article cannot be deleted because it has comments.']);
        }

        try {
            $noticia->delete();

            return redirect()->route('noticia.index')->with('success', 'Article deleted successfully.');
        } catch (Exception $e) {
            return back()->withErrors(['error' => 'The article could not be deleted: '.$e->getMessage()]);
        }
    }
}
