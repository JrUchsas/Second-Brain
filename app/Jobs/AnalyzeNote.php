<?php

namespace App\Jobs;

use App\Models\Note;
use App\Models\Tag;
use App\Services\OpenAIService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class AnalyzeNote implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Note $note,
        public bool $refreshTitle = false,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(OpenAIService $openAIService): void
    {
        $this->note->update(['status' => 'processing']);

        try {
            $analysis = $openAIService->analyze($this->note->content);

            $tagIds = [];
            foreach ($analysis['tags'] as $tagName) {
                $cleanTag = trim(strtolower($tagName));
                if ($cleanTag !== '') {
                    $tag = Tag::firstOrCreate(['name' => $cleanTag]);
                    $tagIds[] = $tag->id;
                }
            }

            $this->note->update([
                'title' => ($this->refreshTitle || empty($this->note->title)) ? $analysis['title'] : $this->note->title,
                'summary' => $analysis['summary'],
                'ai_ideas' => $analysis['generated_ideas'] !== '' ? $analysis['generated_ideas'] : null,
                'tasks' => $analysis['tasks'] ?? [],
                'analysis_source' => $analysis['source'] ?? 'openai',
                'status' => 'completed',
            ]);

            $this->note->tags()->sync($tagIds);
            $this->note->load('tags');
            $this->note->syncBidirectionalLinks();
            $this->note->searchable();
        } catch (Throwable $e) {
            Log::error("Failed to analyze note {$this->note->id}: {$e->getMessage()}", [
                'exception' => $e,
            ]);

            $this->note->update(['status' => 'failed']);

            throw $e;
        }
    }
}
