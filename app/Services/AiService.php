<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\User;
use App\Models\DonationCase;
use App\Models\DonationRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    // Fallback models tried in order if the primary fails
    protected array $fallbackModels = [
        'gpt-3.5-turbo',
    ];

    public function __construct()
    {
        $this->apiKey = config('services.openai.key');
        $this->model = config('services.openai.model', 'gpt-4o-mini');
        $this->baseUrl = config('services.openai.base_url', 'https://api.openai.com/v1');
    }

    protected function getApiUrl(): string
    {
        return "{$this->baseUrl}/chat/completions";
    }

    /**
     * Try calling the OpenAI API with fallback models.
     */
    protected function callOpenAiWithFallback(string $prompt): array
    {
        $modelsToTry = array_unique(array_merge([$this->model], $this->fallbackModels));

        foreach ($modelsToTry as $model) {
            $payload = [
                'model' => $model,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ]
            ];

            $response = Http::withToken($this->apiKey)
                ->timeout(100)
                ->post($this->getApiUrl(), $payload);

            if ($response->successful()) {
                Log::info("OpenAI: used model [{$model}] successfully.");
                return ['ok' => true, 'response' => $response];
            }

            $statusCode = $response->status();
            $body = $response->body();

            Log::warning("OpenAI: model [{$model}] failed with {$statusCode}. Body: {$body}");

            // Only retry on recoverable errors (429 = rate limit, 500+ = server error)
            if ($statusCode !== 429 && $statusCode < 500) {
                break;
            }
        }

        return ['ok' => false, 'response' => $response ?? null];
    }

    /**
     * Get recommendations for a donor based on their preferences and available cases.
     *
     * @param User $donor
     * @param Collection $cases
     * @param int $limit
     * @return Collection
     * @throws Exception
     */
    public function getRecommendations(User $donor, Collection $cases, int $limit = 5): Collection
    {
        $casesData = $cases->map(function ($case) {
            return [
                'id' => $case->id,
                'title' => $case->title,
                'category' => $case->category,
                'location' => $case->location,
                'urgency' => $case->urgency,
                'description' => substr($case->description, 0, 100) . '...',
            ];
        })->toArray();

        $prompt = "As an AI for 'Aoun' humanitarian platform, recommend the top {$limit} donation cases for this donor:\n\n" .
            "Donor Profile:\n" .
            "- Name: {$donor->name}\n" .
            "- Preferred Donation Type: {$donor->preferred_donation}\n" .
            "- Location: {$donor->location}\n\n" .
            "Available Donation Cases (JSON):\n" .
            json_encode($casesData) . "\n\n" .
            "Return ONLY a JSON array of integers representing the IDs of the recommended cases, ordered by relevance. Example: [1, 5, 12]";

        try {
            $result = $this->callOpenAiWithFallback($prompt);

            if (!$result['ok']) {
                $errorBody = $result['response'] ? $result['response']->body() : 'Unknown Error';
                throw new Exception("OpenAI API request failed: " . $errorBody);
            }

            $aiResponse = $result['response']->json('choices.0.message.content') ?? "[]";

            // Clean response text (remove markdown code blocks if present)
            $aiResponse = preg_replace('/```json\s*|```\s*/', '', $aiResponse);
            $recommendedIds = json_decode(trim($aiResponse), true);

            if (!is_array($recommendedIds) || empty($recommendedIds)) {
                return $cases->take($limit);
            }

            $numericIds = array_filter($recommendedIds, 'is_numeric');

            if (empty($numericIds)) {
                return $cases->take($limit);
            }

            return DonationRequest::with(['foundation', 'donations'])
                ->whereIn('id', $numericIds)
                ->orderByRaw('FIELD(id, ' . implode(',', $numericIds) . ')')
                ->get();
        } catch (Exception $e) {
            Log::error("OpenAI Recommendation Error: " . $e->getMessage());
            return $cases->take($limit);
        }
    }

    /**
     * Get a response from OpenAI for a user message.
     * Keep method name getGeminiResponse to avoid breaking callers, but it uses OpenAI under the hood.
     *
     * @param int $userId
     * @param string $messageContent
     * @return ChatMessage
     * @throws Exception
     */
    public function getGeminiResponse(int $userId, string $messageContent): ChatMessage
    {
        // Save user message
        ChatMessage::create([
            'user_id' => $userId,
            'message' => $messageContent,
            'is_from_ai' => false,
        ]);

        try {
            $result = $this->callOpenAiWithFallback($messageContent);

            if (!$result['ok']) {
                $errorBody = $result['response'] ? $result['response']->body() : 'Unknown Error';
                throw new Exception("OpenAI API request failed: " . $errorBody);
            }

            $aiText = $result['response']->json('choices.0.message.content') ?? "I'm sorry, I couldn't process that.";

            // Save AI response
            return ChatMessage::create([
                'user_id' => $userId,
                'message' => $aiText,
                'is_from_ai' => true,
            ]);
        } catch (Exception $e) {
            Log::error("OpenAI Chat Error: " . $e->getMessage());
            return ChatMessage::create([
                'user_id' => $userId,
                'message' => "I'm having trouble connecting to my brain right now. Please try again later.",
                'is_from_ai' => true,
            ]);
        }
    }
}
