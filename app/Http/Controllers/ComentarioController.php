<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use App\Models\Noticia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComentarioController extends Controller
{
    private const MESSAGES = [
        'noticia_id.required' => 'You must specify the article this comment belongs to.',
        'noticia_id.exists' => 'The selected article does not exist.',
        'mensaje.required' => 'The comment cannot be empty.',
        'mensaje.string' => 'The comment must be valid text.',
        'mensaje.min' => 'The comment must be at least 1 character long.',
        'mensaje.max' => 'The comment may not exceed 300 characters.',
        'valoracion.required' => 'You must indicate whether the rating is positive or negative.',
        'valoracion.in' => 'The rating must be positive or negative.',
    ];

    private const STORE_RULES = [
        'noticia_id' => ['required', 'exists:noticia,id'],
        'mensaje' => ['required', 'string', 'min:1', 'max:300'],
        'valoracion' => ['required', 'in:pos,neg'],
    ];

    private const UPDATE_RULES = [
        'mensaje' => ['required', 'string', 'min:1', 'max:300'],
        'valoracion' => ['required', 'in:pos,neg'],
    ];

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(self::STORE_RULES, self::MESSAGES);

        $noticia = Noticia::findOrFail($validated['noticia_id']);

        $noticia->comentarios()->create([
            'mensaje' => $validated['mensaje'],
            'valoracion' => $validated['valoracion'],
        ]);

        return redirect()->route('noticia.show', $noticia)->with('success', 'Comment posted successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string|Comentario $id): View|RedirectResponse
    {
        $comentario = $id instanceof Comentario ? $id : Comentario::findOrFail($id);

        if (! $comentario->sePuedeModificarOBorrar()) {
            return redirect()->route('noticia.show', $comentario->noticia)
                ->withErrors(['error' => 'This comment can no longer be edited: more than 5 minutes have passed since it was posted.']);
        }

        return view('comentario.edit', compact('comentario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string|Comentario $id): RedirectResponse
    {
        $comentario = $id instanceof Comentario ? $id : Comentario::findOrFail($id);

        if (! $comentario->sePuedeModificarOBorrar()) {
            return redirect()->route('noticia.show', $comentario->noticia)
                ->withErrors(['error' => 'This comment can no longer be edited: more than 5 minutes have passed since it was posted.']);
        }

        $validated = $request->validate(self::UPDATE_RULES, self::MESSAGES);

        $comentario->update([
            'mensaje' => $validated['mensaje'],
            'valoracion' => $validated['valoracion'],
        ]);

        return redirect()->route('noticia.show', $comentario->noticia)->with('success', 'Comment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string|Comentario $id): RedirectResponse
    {
        $comentario = $id instanceof Comentario ? $id : Comentario::findOrFail($id);

        if (! $comentario->sePuedeModificarOBorrar()) {
            return redirect()->route('noticia.show', $comentario->noticia)
                ->withErrors(['error' => 'This comment can no longer be deleted: more than 5 minutes have passed since it was posted.']);
        }

        $noticia = $comentario->noticia;
        $comentario->delete();

        return redirect()->route('noticia.show', $noticia)->with('success', 'Comment deleted successfully.');
    }
}
