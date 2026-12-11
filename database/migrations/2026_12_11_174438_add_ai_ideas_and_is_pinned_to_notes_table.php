<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->text('ai_ideas')->nullable()->after('summary');
            $table->boolean('is_pinned')->default(false)->after('status');
        });

        $marker = "\n\n---\n### 💡 AI Generated Ideas & Key Takeaways\n\n";

        DB::table('notes')
            ->select(['id', 'content'])
            ->where('content', 'like', '%AI Generated Ideas & Key Takeaways%')
            ->orderBy('id')
            ->chunkById(100, function ($notes) use ($marker): void {
                foreach ($notes as $note) {
                    $pos = strpos($note->content, $marker);
                    if ($pos === false) {
                        continue;
                    }

                    $rawContent = substr($note->content, 0, $pos);
                    $ideas = substr($note->content, $pos + strlen($marker));

                    DB::table('notes')
                        ->where('id', $note->id)
                        ->update([
                            'content' => $rawContent,
                            'ai_ideas' => $ideas,
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn(['ai_ideas', 'is_pinned']);
        });
    }
};
