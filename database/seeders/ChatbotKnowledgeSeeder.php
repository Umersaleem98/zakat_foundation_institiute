<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ChatbotKnowledgeSeeder extends Seeder {
    public function run(): void {
        $pages = json_decode(file_get_contents(database_path('data/chatbot-pages.json')), true, 512, JSON_THROW_ON_ERROR);
        DB::transaction(function () use ($pages) {
            foreach ($pages as $page) {
                DB::table('chatbot_documents')->updateOrInsert(['path' => $page['path']], [
                    'title' => $page['title'], 'content' => $page['content'],
                    'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        });
    }
}
