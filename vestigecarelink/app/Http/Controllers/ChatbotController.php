<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqService;

class ChatbotController extends Controller
{
    public function __construct(private GroqService $groq) {}

    public function index()
    {
        $history = session('chat_history', []);
        return view('chatbot.index', compact('history'));
    }

    public function message(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        $history = session('chat_history', []);
        $history[] = ['role' => 'user', 'content' => $request->message];

        // Limite à 20 messages pour ne pas dépasser les tokens
        $contextMessages = array_slice($history, -20);

        $systemPrompt = 'Tu es un assistant médical francophone pour Vestige Carelink, une plateforme de santé au Cameroun. ' .
                        'Réponds toujours en français, de manière claire, empathique et professionnelle. ' .
                        'Donne des informations médicales générales utiles, des conseils de prévention et des orientations. ' .
                        'Rappelle toujours que tu ne remplaces pas un médecin et encourage à consulter un professionnel pour tout diagnostic. ' .
                        'Sois concis (3-5 phrases maximum sauf si la question est complexe). ' .
                        'En cas de symptôme urgent (douleur thoracique, difficultés respiratoires, perte de conscience), oriente immédiatement vers les urgences.';

        $response = $this->groq->chat($contextMessages, $systemPrompt);

        $history[] = ['role' => 'assistant', 'content' => $response];
        session(['chat_history' => $history]);

        return redirect()->route('chatbot.index');
    }

    public function clear()
    {
        session()->forget('chat_history');
        return redirect()->route('chatbot.index');
    }
}
