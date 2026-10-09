<?php
namespace App\Services;

class ChatbotKnowledge
{
    public function load(): array
    {
        $file = database_path('data/chatbot-knowledge.json');
        if (!is_file($file) || filesize($file) > 2 * 1024 * 1024) return [];
        $data = json_decode(file_get_contents($file), true);
        if (!is_array($data)) return [];
        return ['faqs' => is_array($data['faqs'] ?? null) ? $data['faqs'] : [], 'documents' => is_array($data['documents'] ?? null) ? $data['documents'] : []];
    }

    private function normalize(string $text): string
    {
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', ' ', mb_strtolower($text)));
    }

    private function safePath($path): bool
    {
        return is_string($path) && preg_match('#^/(?!/)[a-zA-Z0-9/_-]*$#D', $path);
    }

    public function answer(string $question): ?array
    {
        $query = $this->normalize($question);
        foreach (($this->load()['faqs'] ?? []) as $faq) {
            if (!is_array($faq) || ($faq['enabled'] ?? true) !== true || !is_string($faq['answer'] ?? null) || !$this->safePath($faq['source_path'] ?? null)) continue;
            foreach ((is_array($faq['questions'] ?? null) ? $faq['questions'] : []) as $variant) {
                if (is_string($variant) && $query !== '' && $query === $this->normalize($variant)) {
                    return ['answer' => $faq['answer'], 'sources' => [['title' => (string)($faq['title'] ?? 'Website information'), 'url' => url($faq['source_path'])]], 'mode' => 'website'];
                }
            }
        }
        return null;
    }

    public function documents(): array
    {
        $documents = [];
        $data = $this->load();
        // FAQ variants also participate in the existing search for related wording.
        foreach (array_merge($data['faqs'] ?? [], $data['documents'] ?? []) as $entry) {
            if (!is_array($entry) || ($entry['enabled'] ?? true) !== true || !$this->safePath($entry['source_path'] ?? null)) continue;
            $content = $entry['answer'] ?? $entry['content'] ?? '';
            if (!is_string($content) || trim($content) === '') continue;
            $questions = array_filter(is_array($entry['questions'] ?? null) ? $entry['questions'] : [], 'is_string');
            $documents[] = ['title' => (string)($entry['title'] ?? 'Website information'), 'path' => $entry['source_path'], 'content' => $content."\n".implode("\n", $questions)];
        }
        return $documents;
    }
}
