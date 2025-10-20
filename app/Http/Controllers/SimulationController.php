<?php

namespace App\Http\Controllers;

use App\Services\SimulationService;
use Illuminate\Http\Request;
use App\Models\Simulation;
use OpenAI;

class SimulationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $simulations = Simulation::when($search, function ($query) use ($search) {
            $query->where('query', 'like', "%{$search}%")
                ->orWhere('response', 'like', "%{$search}%");
        })
            ->get();
        $simulations = session()->get('results', []);
        $simulations[] = $simulations;
        session()->put('results', $simulations);
        return view('admin.dashboard', compact('simulations', 'search'));
    }

    public function ask(Request $request)
    {
        $request->validate(['query' => 'required|string']);
        $client = OpenAI::client(env('OPENAI_API_KEY'));
        $userQuery = $request->input('query');
        $prompt = "CORE OMEGA PHOENIX v22.0 Simulation:\nQuestion: " . $userQuery;


        $response = $client->chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => 'You are Omega Nova, a predictive intelligence simulation system.'],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        $aiResponse = $response->choices[0]->message->content ?? 'No response generated.';

        $simulation = Simulation::create([
            'query' => $userQuery,
            'response' => $aiResponse,
        ]);
        return redirect()->back()->with('result', $simulation);
    }
}
