<?php

namespace Tests\Feature;

use App\Models\Noticia;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class NoticiaUpdateTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_news_can_be_updated_with_valid_data(): void
    {
        $this->freezeTime();
        $noticia = Noticia::create([
            'titulo' => 'Original title',
            'texto' => 'Original content',
        ]);

        $response = $this->put(route('noticia.update', $noticia), [
            'titulo' => 'Updated title',
            'texto' => 'Updated content',
        ]);

        $response->assertRedirect(route('noticia.show', $noticia));
        $response->assertSessionHas('success', 'Article updated successfully!');
        $this->assertDatabaseHas('noticia', [
            'id' => $noticia->id,
            'titulo' => 'Updated title',
            'texto' => 'Updated content',
        ]);
    }

    public function test_news_update_rejects_missing_text(): void
    {
        $this->freezeTime();
        $noticia = Noticia::create([
            'titulo' => 'Original title',
            'texto' => 'Original content',
        ]);

        $response = $this->from(route('noticia.edit', $noticia))
            ->put(route('noticia.update', $noticia), [
                'titulo' => 'Updated title',
            ]);

        $response->assertRedirect(route('noticia.edit', $noticia));
        $response->assertSessionHasErrors([
            'texto' => 'You must enter the article text or upload a .md/.txt file.',
        ]);
        $this->assertDatabaseHas('noticia', [
            'id' => $noticia->id,
            'titulo' => 'Original title',
            'texto' => 'Original content',
        ]);
    }
}
