<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class NoticiaStoreTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_news_is_saved_and_redirects_to_its_page(): void
    {
        $response = $this->post(route('noticia.store'), [
            'titulo' => 'A valid title longer than ten characters',
            'texto' => 'Article content',
        ]);

        $response->assertRedirect(route('noticia.show', 1));
        $response->assertSessionHas('success', 'Article published successfully!');
        $this->assertDatabaseHas('noticia', [
            'titulo' => 'A valid title longer than ten characters',
            'texto' => 'Article content',
        ]);
    }

    public function test_markdown_file_contents_are_saved_as_news_text(): void
    {
        $response = $this->post(route('noticia.store'), [
            'titulo' => 'Article from file',
            'archivo_md' => UploadedFile::fake()->createWithContent('nota.md', '# Contenido del archivo'),
        ]);

        $response->assertRedirect(route('noticia.show', 1));
        $this->assertDatabaseHas('noticia', [
            'titulo' => 'Article from file',
            'texto' => '# Contenido del archivo',
        ]);
    }

    public function test_missing_text_and_file_redirects_with_validation_error(): void
    {
        $response = $this->from(route('noticia.create'))->post(route('noticia.store'), [
            'titulo' => 'Article without content',
        ]);

        $response->assertRedirect(route('noticia.create'));
        $response->assertSessionHasErrors([
            'texto' => 'You must enter the article text or upload a .md/.txt file.',
        ]);
        $this->assertDatabaseCount('noticia', 0);
    }
}
