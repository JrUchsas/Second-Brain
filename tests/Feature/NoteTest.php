<?php

use App\Jobs\AnalyzeNote;
use App\Models\Note;
use App\Models\Notebook;
use App\Models\Tag;
use App\Models\User;
use App\Services\OpenAIService;
use Illuminate\Support\Facades\Queue;

it('redirects unauthenticated users to login page', function () {
    $response = $this->get('/notes');

    $response->assertRedirect('/login');
});

it('allows authenticated user to view notes index', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/notes');

    $response->assertSuccessful();
    $response->assertSee('Second Brain Notes');
});

it('creates a note, queues analysis job, and redirects to notes index', function () {
    Queue::fake();
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/notes', [
        'content' => 'Laravel 12 features a streamlined file structure and performance enhancements.',
    ]);

    $note = Note::where('user_id', $user->id)->first();

    $response->assertRedirect('/notes');
    expect($note)->not->toBeNull();
    expect($note->status)->toBe('pending');
    Queue::assertPushed(AnalyzeNote::class, fn (AnalyzeNote $job) => $job->note->id === $note->id);
});

it('analyzes note content using OpenAIService without mutating original content', function () {
    $user = User::factory()->create();
    $originalContent = 'Artificial intelligence is revolutionizing note taking and knowledge management.';
    $note = Note::factory()->create([
        'user_id' => $user->id,
        'title' => null,
        'content' => $originalContent,
        'status' => 'pending',
    ]);

    $mockService = Mockery::mock(OpenAIService::class);
    $mockService->shouldReceive('analyze')
        ->once()
        ->with($originalContent)
        ->andReturn([
            'title' => 'AI Knowledge Management',
            'summary' => 'AI is changing note taking.',
            'tags' => ['ai', 'knowledge', 'productivity'],
            'generated_ideas' => '• AI Knowledge Graph Integration',
            'tasks' => [],
        ]);

    $job = new AnalyzeNote($note);
    $job->handle($mockService);

    $note->refresh();

    expect($note->status)->toBe('completed');
    expect($note->title)->toBe('AI Knowledge Management');
    expect($note->summary)->toBe('AI is changing note taking.');
    expect($note->content)->toBe($originalContent);
    expect($note->ai_ideas)->toBe('• AI Knowledge Graph Integration');
    expect($note->tags)->toHaveCount(3);
    expect($note->tags->pluck('name')->all())->toContain('ai', 'knowledge', 'productivity');
});

it('creates bidirectional links between notes sharing tags and emits graph edges', function () {
    $user = User::factory()->create();
    $sharedTag = Tag::create(['name' => 'laravel']);

    $olderNote = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Older Laravel Note',
        'content' => 'Notes about Laravel routing.',
    ]);
    $olderNote->tags()->attach($sharedTag->id);

    $newerNote = Note::factory()->create([
        'user_id' => $user->id,
        'title' => null,
        'content' => 'Laravel queues and background jobs.',
        'status' => 'pending',
    ]);

    $mockService = Mockery::mock(OpenAIService::class);
    $mockService->shouldReceive('analyze')->once()->andReturn([
        'title' => 'Newer Laravel Note',
        'summary' => 'Queue notes.',
        'tags' => ['laravel'],
        'generated_ideas' => '• Use database queues',
        'tasks' => [],
    ]);

    (new AnalyzeNote($newerNote))->handle($mockService);

    expect($newerNote->fresh()->linkedNotes->pluck('id')->all())->toContain($olderNote->id);
    expect($olderNote->fresh()->linkedNotes->pluck('id')->all())->toContain($newerNote->id);

    $graphResponse = $this->actingAs($user)->getJson('/graph/data');
    $graphResponse->assertSuccessful();

    $edges = collect($graphResponse->json('edges'));
    $hasNoteEdge = $edges->contains(fn (array $edge) => ($edge['from'] === 'note_'.$olderNote->id && $edge['to'] === 'note_'.$newerNote->id)
        || ($edge['from'] === 'note_'.$newerNote->id && $edge['to'] === 'note_'.$olderNote->id));

    expect($hasNoteEdge)->toBeTrue();
});

it('detects gibberish input and marks analysis as invalid input', function () {
    $service = new OpenAIService;
    $result = $service->analyze('asdasfasf');

    expect($result['title'])->toBe('Meaningless / Invalid Input');
    expect($result['tags'])->toContain('invalid-input');
});

it('auto-corrects typos while preserving punctuation and capitalization', function () {
    $service = new OpenAIService;
    $result = $service->analyze('Valornt videoes, watch in yotube.');

    expect($result['title'])->toContain('Valorant');
    expect($result['tags'])->toContain('valorant');
    expect($result['tags'])->toContain('videos');
    expect($result['tags'])->toContain('youtube');
});

it('creates, updates, deletes notebooks and filters notes by notebook', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/notebooks', [
        'name' => 'Gaming',
        'color' => 'emerald',
        'icon' => 'gamepad',
    ])->assertRedirect();

    $notebook = Notebook::where('user_id', $user->id)->first();
    expect($notebook)->not->toBeNull();
    expect($notebook->color)->toBe('emerald');
    expect($notebook->icon)->toBe('gamepad');

    $this->actingAs($user)->patch("/notebooks/{$notebook->id}", [
        'name' => 'Esports',
        'color' => 'violet',
        'icon' => 'sparkles',
    ])->assertRedirect();

    expect($notebook->fresh()->name)->toBe('Esports');

    Note::factory()->create(['user_id' => $user->id, 'notebook_id' => $notebook->id, 'title' => 'Ranked VODs']);

    $response = $this->actingAs($user)->get("/notes?notebook={$notebook->id}");
    $response->assertSuccessful();
    $response->assertSee('Esports');
    $response->assertSee('Ranked VODs');

    $this->actingAs($user)->delete("/notebooks/{$notebook->id}")->assertRedirect('/notes');
    $this->assertDatabaseMissing('notebooks', ['id' => $notebook->id]);
});

it('prevents attaching or moving a note into another users notebook', function () {
    $owner = User::factory()->create();
    $attacker = User::factory()->create();

    $ownersNotebook = Notebook::create(['user_id' => $owner->id, 'name' => 'Private']);
    $attackerNote = Note::factory()->create(['user_id' => $attacker->id, 'notebook_id' => null]);

    $this->actingAs($attacker)->post('/notes', [
        'content' => 'Trying to attach to someone elses notebook.',
        'notebook_id' => $ownersNotebook->id,
    ])->assertSessionHasErrors('notebook_id');

    $this->actingAs($attacker)->patch("/notes/{$attackerNote->id}/notebook", [
        'notebook_id' => $ownersNotebook->id,
    ])->assertSessionHasErrors('notebook_id');

    expect($attackerNote->fresh()->notebook_id)->toBeNull();
});

it('forbids accessing or modifying another users note or notebook', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $notebook = Notebook::create(['user_id' => $owner->id, 'name' => 'Secret']);
    $note = Note::factory()->create(['user_id' => $owner->id, 'notebook_id' => $notebook->id]);

    $this->actingAs($otherUser)->get("/notes/{$note->id}")->assertForbidden();
    $this->actingAs($otherUser)->get("/notes/{$note->id}/edit")->assertForbidden();
    $this->actingAs($otherUser)->put("/notes/{$note->id}", ['content' => 'Hacked content'])->assertForbidden();
    $this->actingAs($otherUser)->post("/notes/{$note->id}/reanalyze")->assertForbidden();
    $this->actingAs($otherUser)->patch("/notes/{$note->id}/pin")->assertForbidden();
    $this->actingAs($otherUser)->get("/notes/{$note->id}/export")->assertForbidden();
    $this->actingAs($otherUser)->getJson("/notes/{$note->id}/status")->assertForbidden();
    $this->actingAs($otherUser)->delete("/notes/{$note->id}")->assertForbidden();
    $this->actingAs($otherUser)->patch("/notebooks/{$notebook->id}", ['name' => 'Hijacked'])->assertForbidden();
    $this->actingAs($otherUser)->delete("/notebooks/{$notebook->id}")->assertForbidden();
});

it('allows editing a note, pinning it, and exporting as markdown', function () {
    Queue::fake();
    $user = User::factory()->create();
    $note = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Initial Title',
        'content' => 'Initial **markdown** body.',
        'ai_ideas' => '- Takeaway one',
    ]);

    $this->actingAs($user)->get("/notes/{$note->id}/edit")->assertSuccessful();

    $this->actingAs($user)->put("/notes/{$note->id}", [
        'title' => 'Updated Title',
        'content' => 'Updated **markdown** content.',
        'tags' => 'laravel, testing',
        'reanalyze' => '0',
    ])->assertRedirect("/notes/{$note->id}");

    $note->refresh();
    expect($note->title)->toBe('Updated Title');
    expect($note->content)->toBe('Updated **markdown** content.');
    expect($note->tags->pluck('name')->all())->toContain('laravel', 'testing');

    $showResponse = $this->actingAs($user)->get("/notes/{$note->id}");
    $showResponse->assertSuccessful();
    $showResponse->assertSee('<strong>markdown</strong>', false);
    $showResponse->assertSee('Takeaway one');

    $note->update(['status' => 'failed']);
    $failedShowResponse = $this->actingAs($user)->get("/notes/{$note->id}");
    $failedShowResponse->assertSuccessful();
    $failedShowResponse->assertSee('AI Processing Failed');
    $failedShowResponse->assertSee('Retry AI Analysis');

    $this->actingAs($user)->patch("/notes/{$note->id}/pin")->assertRedirect();
    expect($note->fresh()->is_pinned)->toBeTrue();

    $exportResponse = $this->actingAs($user)->get("/notes/{$note->id}/export");
    $exportResponse->assertSuccessful();
    expect($exportResponse->headers->get('Content-Type'))->toContain('text/markdown');
    $exportResponse->assertSee('# Updated Title', false);
    $exportResponse->assertSee('Updated **markdown** content.', false);

    $this->actingAs($user)->post("/notes/{$note->id}/reanalyze")->assertRedirect("/notes/{$note->id}");
    Queue::assertPushed(AnalyzeNote::class, fn (AnalyzeNote $job) => $job->note->id === $note->id && $job->refreshTitle === true);
});

it('filters notes by tag and searches across notes and tags', function () {
    $user = User::factory()->create();
    $tag = Tag::create(['name' => 'architecture']);

    $matchingNote = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Hexagonal Design',
        'content' => 'Ports and adapters overview.',
    ]);
    $matchingNote->tags()->attach($tag->id);

    Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Grocery Run',
        'content' => 'Buy apples and milk.',
    ]);

    $tagResponse = $this->actingAs($user)->get('/notes?tag=architecture');
    $tagResponse->assertSuccessful();
    $tagResponse->assertSee('Hexagonal Design');
    $tagResponse->assertDontSee('Grocery Run');

    $searchResponse = $this->actingAs($user)->get('/notes/search?q=architecture');
    $searchResponse->assertSuccessful();
    $searchResponse->assertSee('Hexagonal Design');
    $searchResponse->assertDontSee('Grocery Run');
});

it('allows moving an existing note to a different notebook', function () {
    $user = User::factory()->create();
    $notebook = Notebook::create(['user_id' => $user->id, 'name' => 'Gaming']);
    $note = Note::factory()->create(['user_id' => $user->id, 'notebook_id' => null]);

    $response = $this->actingAs($user)->patch("/notes/{$note->id}/notebook", [
        'notebook_id' => $notebook->id,
    ]);

    $response->assertRedirect();
    expect($note->fresh()->notebook_id)->toBe($notebook->id);
});

it('returns knowledge graph data as json', function () {
    $user = User::factory()->create();
    Note::factory()->create(['user_id' => $user->id, 'title' => 'Graph Test Note']);

    $this->actingAs($user)->get('/graph')->assertSuccessful();

    $response = $this->actingAs($user)->getJson('/graph/data');

    $response->assertSuccessful();
    $response->assertJsonStructure(['nodes', 'edges']);
});

it('returns note status payload via JSON endpoint', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create([
        'user_id' => $user->id,
        'status' => 'completed',
        'title' => 'Sample Note Title',
        'summary' => 'Sample summary.',
    ]);

    $response = $this->actingAs($user)->getJson("/notes/{$note->id}/status");

    $response->assertSuccessful();
    $response->assertJson([
        'id' => $note->id,
        'status' => 'completed',
        'title' => 'Sample Note Title',
        'summary' => 'Sample summary.',
    ]);
});

it('allows user to delete their note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete("/notes/{$note->id}");

    $response->assertRedirect('/notes');
    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});
