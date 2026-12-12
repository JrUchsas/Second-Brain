<?php

use App\Jobs\AnalyzeNote;
use App\Models\Note;
use App\Models\Notebook;
use App\Models\NoteRevision;
use App\Models\Tag;
use App\Models\User;
use App\Services\OpenAIService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;

it('does not flag non-english scripts or code snippets as gibberish', function (string $input) {
    $service = new OpenAIService;
    $result = $service->analyze($input);

    expect($result['title'])->not->toBe('Meaningless / Invalid Input');
    expect($result['tags'])->not->toContain('invalid-input');
})->with([
    'bangla' => 'আজকের মিটিং নোট এবং প্রজেক্ট পরিকল্পনা',
    'japanese' => '今日のプロジェクトメモと設計方針',
    'code_and_numbers' => 'HTTP 502 retry backoff 200ms 400ms',
]);

it('extracts and toggles action item tasks on a note', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $service = new OpenAIService;
    $analysis = $service->analyze("- [ ] Review Redis TTL\n- [x] Verify queue worker");

    expect($analysis['tasks'])->toHaveCount(2);
    expect($analysis['tasks'][0]['text'])->toContain('Review Redis TTL');
    expect($analysis['tasks'][0]['done'])->toBeFalse();
    expect($analysis['tasks'][1]['done'])->toBeTrue();

    $note = Note::factory()->create([
        'user_id' => $user->id,
        'tasks' => $analysis['tasks'],
    ]);

    $this->actingAs($otherUser)
        ->patch("/notes/{$note->id}/tasks/0")
        ->assertForbidden();

    $this->actingAs($user)
        ->patchJson("/notes/{$note->id}/tasks/0")
        ->assertSuccessful()
        ->assertJsonPath('tasks.0.done', true);

    expect($note->fresh()->normalizedTasks()[0]['done'])->toBeTrue();
});

it('links notes bidirectionally via wiki-links and emits wiki graph edges', function () {
    $user = User::factory()->create();

    $targetNote = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Redis Caching Strategy',
        'content' => 'Stagger TTLs to avoid thundering herd.',
    ]);

    $sourceNote = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'API Latency Investigation',
        'content' => 'See [[Redis Caching Strategy]] and [[Unwritten Topic]].',
    ]);

    $sourceNote->syncBidirectionalLinks();

    expect($sourceNote->fresh()->linkedNotes->pluck('id')->all())->toContain($targetNote->id);
    expect($targetNote->fresh()->linkedNotes->pluck('id')->all())->toContain($sourceNote->id);

    $showResponse = $this->actingAs($user)->get("/notes/{$sourceNote->id}");
    $showResponse->assertSuccessful();
    $showResponse->assertSee('sb-wiki-link', false);
    $showResponse->assertSee(route('notes.show', $targetNote), false);
    $showResponse->assertSee('sb-wiki-link-missing', false);

    $graphResponse = $this->actingAs($user)->getJson('/graph/data?include_tags=0');
    $graphResponse->assertSuccessful();

    $edges = collect($graphResponse->json('edges'));
    $hasWikiEdge = $edges->contains(fn (array $edge): bool => ($edge['link_type'] ?? null) === 'wiki');
    expect($hasWikiEdge)->toBeTrue();
});

it('records revision snapshots on edit and restores a previous revision', function () {
    Queue::fake();
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $tag = Tag::create(['name' => 'initial-tag']);

    $note = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Version One',
        'content' => 'First draft content.',
    ]);
    $note->tags()->attach($tag->id);

    $this->actingAs($user)->put("/notes/{$note->id}", [
        'title' => 'Version Two',
        'content' => 'Second draft content.',
        'tags' => 'updated-tag',
        'reanalyze' => '0',
    ])->assertRedirect("/notes/{$note->id}");

    $revision = NoteRevision::where('note_id', $note->id)->first();
    expect($revision)->not->toBeNull();
    expect($revision->title)->toBe('Version One');
    expect($revision->content)->toBe('First draft content.');

    $this->actingAs($otherUser)
        ->post("/notes/{$note->id}/revisions/{$revision->id}/restore")
        ->assertForbidden();

    $this->actingAs($user)
        ->post("/notes/{$note->id}/revisions/{$revision->id}/restore")
        ->assertRedirect("/notes/{$note->id}");

    $note->refresh();
    expect($note->title)->toBe('Version One');
    expect($note->content)->toBe('First draft content.');
    expect($note->tags->pluck('name')->all())->toContain('initial-tag');
});

it('moves deleted notes to trash and supports restore, force delete, and empty trash', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $noteA = Note::factory()->create(['user_id' => $user->id, 'title' => 'Trash Candidate A']);
    $noteB = Note::factory()->create(['user_id' => $user->id, 'title' => 'Trash Candidate B']);

    $this->actingAs($user)->delete("/notes/{$noteA->id}")->assertRedirect('/notes');
    $this->actingAs($user)->delete("/notes/{$noteB->id}")->assertRedirect('/notes');

    expect(Note::find($noteA->id))->toBeNull();
    expect(Note::onlyTrashed()->find($noteA->id))->not->toBeNull();

    $this->actingAs($user)->get('/notes/trash')
        ->assertSuccessful()
        ->assertSee('Trash Candidate A');

    $this->actingAs($otherUser)->post("/notes/{$noteA->id}/restore")->assertForbidden();

    $this->actingAs($user)->post("/notes/{$noteA->id}/restore")
        ->assertRedirect("/notes/{$noteA->id}");

    expect(Note::find($noteA->id))->not->toBeNull();

    $this->actingAs($user)->delete('/notes/trash/empty')->assertRedirect('/notes/trash');
    expect(Note::withTrashed()->find($noteB->id))->toBeNull();
});

it('supports bulk actions for move notebook, add tag, zip export, and trash', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $notebook = Notebook::create(['user_id' => $user->id, 'name' => 'Research']);

    $n1 = Note::factory()->create(['user_id' => $user->id, 'title' => 'Alpha Card', 'content' => 'Alpha body']);
    $n2 = Note::factory()->create(['user_id' => $user->id, 'title' => 'Beta Card', 'content' => 'Beta body']);
    $foreign = Note::factory()->create(['user_id' => $otherUser->id, 'title' => 'Foreign Card']);

    $this->actingAs($user)->post('/notes/bulk-action', [
        'action' => 'move_notebook',
        'note_ids' => [$n1->id, $n2->id, $foreign->id],
        'notebook_id' => $notebook->id,
    ])->assertRedirect();

    expect($n1->fresh()->notebook_id)->toBe($notebook->id);
    expect($n2->fresh()->notebook_id)->toBe($notebook->id);
    expect($foreign->fresh()->notebook_id)->toBeNull();

    $this->actingAs($user)->post('/notes/bulk-action', [
        'action' => 'add_tag',
        'note_ids' => [$n1->id, $n2->id],
        'tag' => 'sprint-1',
    ])->assertRedirect();

    expect($n1->fresh()->tags->pluck('name')->all())->toContain('sprint-1');
    expect($n2->fresh()->tags->pluck('name')->all())->toContain('sprint-1');

    $zipResponse = $this->actingAs($user)->post('/notes/bulk-action', [
        'action' => 'export_zip',
        'note_ids' => [$n1->id, $n2->id],
    ]);
    $zipResponse->assertSuccessful();
    expect($zipResponse->headers->get('Content-Type'))->toContain('application/zip');

    $this->actingAs($user)->post('/notes/bulk-action', [
        'action' => 'trash',
        'note_ids' => [$n1->id],
    ])->assertRedirect();

    expect(Note::find($n1->id))->toBeNull();
    expect(Note::onlyTrashed()->find($n1->id))->not->toBeNull();
});

it('imports markdown files with frontmatter title and tags', function () {
    Queue::fake();
    $user = User::factory()->create();
    $notebook = Notebook::create(['user_id' => $user->id, 'name' => 'Vault']);

    $mdContent = "---\ntitle: Imported Obsidian Note\ntags: [obsidian, zettelkasten]\n---\n\n# Heading\n\nBody text from vault.";
    $file = UploadedFile::fake()->createWithContent('obsidian-note.md', $mdContent);

    $this->actingAs($user)->post('/notes/import', [
        'files' => [$file],
        'notebook_id' => $notebook->id,
        'run_ai' => '1',
    ])->assertRedirect('/notes');

    $imported = Note::where('user_id', $user->id)->first();
    expect($imported)->not->toBeNull();
    expect($imported->title)->toBe('Imported Obsidian Note');
    expect($imported->notebook_id)->toBe($notebook->id);
    expect($imported->tags->pluck('name')->all())->toContain('obsidian', 'zettelkasten');
    Queue::assertPushed(AnalyzeNote::class);
});

it('lists, renames/merges, and removes tags scoped to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $oldTag = Tag::create(['name' => 'js']);
    $myNote = Note::factory()->create(['user_id' => $user->id, 'title' => 'JS Note']);
    $myNote->tags()->attach($oldTag->id);

    $otherNote = Note::factory()->create(['user_id' => $otherUser->id, 'title' => 'Other JS Note']);
    $otherNote->tags()->attach($oldTag->id);

    $this->actingAs($user)->get('/tags')
        ->assertSuccessful()
        ->assertSee('#js');

    $this->actingAs($user)->patch("/tags/{$oldTag->id}", [
        'name' => 'javascript',
    ])->assertRedirect('/tags');

    expect($myNote->fresh()->tags->pluck('name')->all())->toContain('javascript');
    expect($myNote->fresh()->tags->pluck('name')->all())->not->toContain('js');
    expect($otherNote->fresh()->tags->pluck('name')->all())->toContain('js');

    $newTag = Tag::where('name', 'javascript')->first();
    $this->actingAs($user)->delete("/tags/{$newTag->id}")->assertRedirect('/tags');
    expect($myNote->fresh()->tags)->toHaveCount(0);
});

it('answers questions in Ask Your Second Brain using only the authenticated users notes', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $matching = Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Redis Eviction Policies',
        'summary' => 'Use allkeys-lru for cache workloads and staggered TTLs.',
        'content' => 'Redis cluster latency investigation notes.',
    ]);

    $secret = Note::factory()->create([
        'user_id' => $otherUser->id,
        'title' => 'Secret Redis Password',
        'summary' => 'Top secret credentials for another user.',
        'content' => 'Redis secret data.',
    ]);

    $this->actingAs($user)->get('/ask')->assertSuccessful();

    $response = $this->actingAs($user)->postJson('/ask', [
        'question' => 'What did I note about Redis eviction?',
    ]);

    $response->assertSuccessful();
    $response->assertJsonPath('source', 'local_nlp');
    $response->assertSee('CARD #'.$matching->shortCode());
    $response->assertDontSee('Secret Redis Password');
    $response->assertDontSee($secret->shortCode());
});

it('supports json quick capture and combined status/sort filters', function () {
    Queue::fake();
    $user = User::factory()->create();

    $jsonResponse = $this->actingAs($user)->postJson('/notes', [
        'title' => 'Quick Thought',
        'content' => 'Captured via global quick slip modal.',
    ]);

    $jsonResponse->assertCreated()->assertJson(['success' => true]);

    Note::factory()->create([
        'user_id' => $user->id,
        'title' => 'Pinned Alpha',
        'is_pinned' => true,
        'status' => 'completed',
    ]);

    $this->actingAs($user)->get('/notes?status=pinned&sort=title')
        ->assertSuccessful()
        ->assertSee('Pinned Alpha')
        ->assertDontSee('Quick Thought');
});
