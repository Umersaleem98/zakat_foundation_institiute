<?php
return [
    'openai_enabled' => env('CHATBOT_OPENAI_ENABLED', false),
    'api_key' => env('OPENAI_API_KEY', ''),
    'model' => env('OPENAI_MODEL', 'gpt-6-astra'),
    'daily_ai_limit' => (int) env('CHATBOT_DAILY_AI_LIMIT', 100),
];
