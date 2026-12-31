<?php

return [
    'provider' => 'openrouter',
    'model' => 'openai/gpt-6-luna',
    'models' => [
        'deepseek/deepseek-v4.1-flash-1017' => 'DeepSeek V4.1 Flash',
        'openai/gpt-6-luna' => 'GPT-6 Luna',
        'qwen/qwen3.7-flash' => 'Qwen 3.7 Flash',
    ],
    'prices' => [
        // OpenRouter, relevé du 9 décembre 2026 pour GPT et Qwen.
        'openai/gpt-6-luna' => ['input' => 0.10, 'output' => 0.50],
        'qwen/qwen3.7-flash' => ['input' => 0.03, 'output' => 0.13],
        // OpenRouter, relevé du 31 décembre 2026.
        'deepseek/deepseek-v4.1-flash-1017' => ['input' => 0.04, 'output' => 0.30],
    ],
];
