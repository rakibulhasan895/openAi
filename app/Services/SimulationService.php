<?php

namespace App\Services;

use App\Models\Simulation;
use OpenAI\Laravel\Facades\OpenAI;

class SimulationService
{
    public function generateAndSave(array $input)
    {
        $prompt = "
        CORE OMEGA PHOENIX Simulation:
        Question: {$input['question']}
        Generate JSON output:
        1. Executive Summary (3-6 sentences)
        2. Exactly 3 Paths with Early Warnings (≥72h)
        3. Actors, OGWI, Suggested Follow-ups
        Ensure probabilities sum = 100%
        ";

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a Masterprompt Simulation Generator.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        $jsonOutput = $response->choices[0]->message->content;
        $data = json_decode($jsonOutput, true);

        if (!$data || !isset($data['paths'])) {
            throw new \Exception("Invalid simulation output from OpenAI.");
        }

        // Save Simulation
        $simulation = Simulation::create([
            'title' => $input['title'] ?? 'Untitled Simulation',
            'executive_summary' => $data['executive_summary'] ?? '',
            'actors' => $data['actors'] ?? [],
            'ogwi_global' => $data['ogwi_global'] ?? [],
            'probability_sum' => collect($data['paths'])->sum('probability'),
            'hmac_hash' => hash_hmac('sha256', $jsonOutput, env('APP_KEY'))
        ]);

        // Save Paths
        foreach ($data['paths'] as $path) {
            $simulation->paths()->create($path);
        }

        return $simulation;
    }
}
