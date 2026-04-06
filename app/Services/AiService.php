<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\User;
use App\Models\DonationCase;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AiService
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key');
        $this->model = config('services.gemini.model');
        $this->baseUrl = config('services.gemini.base_url');
    }

    protected function getApiUrl(): string
    {
        return "{$this->baseUrl}/models/{$this->model}:generateContent";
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

        $prompt = "As an AI for 'Aoun' humanitarian platform, recommend the top {$limit} donation cases for this donor:
Donor Profile:
- Name: {$donor->name}
- Preferred Donation Type: {$donor->preferred_donation}
- Location: {$donor->location}

Available Donation Cases (JSON):
" . json_encode($casesData) . "

Return ONLY a JSON array of integers representing the IDs of the recommended cases, ordered by relevance. Example: [1, 5, 12]";

        try {
            $response = Http::post($this->getApiUrl() . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ]
            ]);

            if ($response->failed()) {
                throw new Exception("Gemini API request failed: " . $response->body());
            }

            $aiResponse = $response->json('candidates.0.content.parts.0.text') ?? "[]";

            // Clean response text (remove markdown code blocks if present)
            $aiResponse = preg_replace('/```json\s*|```\s*/', '', $aiResponse);
            $recommendedIds = json_decode(trim($aiResponse), true);

            if (!is_array($recommendedIds) || empty($recommendedIds)) {
                return $cases->take($limit);
            }

            return DonationCase::whereIn('id', $recommendedIds)
                ->orderByRaw('FIELD(id, ' . implode(',', array_filter($recommendedIds, 'is_numeric')) . ')')
                ->get();
        } catch (Exception $e) {
            Log::error("Gemini Recommendation Error: " . $e->getMessage());
            return $cases->take($limit);
        }
    }

    /**
     * Get a response from Gemini for a user message.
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
            $response = Http::post($this->getApiUrl() . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $messageContent]
                        ]
                    ]
                ]
            ]);

            if ($response->failed()) {
                throw new Exception("Gemini API request failed: " . $response->body());
            }

            $aiText = $response->json('candidates.0.content.parts.0.text') ?? "I'm sorry, I couldn't process that.";

            // Save AI response
            return ChatMessage::create([
                'user_id' => $userId,
                'message' => $aiText,
                'is_from_ai' => true,
            ]);
        } catch (Exception $e) {
            Log::error("Gemini Chat Error: " . $e->getMessage());
            return ChatMessage::create([
                'user_id' => $userId,
                'message' => "I'm having trouble connecting to my brain right now. Please try again later.",
                'is_from_ai' => true,
            ]);
        }
    }
}
