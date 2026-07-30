<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    private string $apiKey;
    private string $model = 'llama-3.3-70b-versatile';
    private bool $hasKey;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key', '');
        $this->hasKey = !empty($this->apiKey) && $this->apiKey !== 'your_groq_api_key_here';
    }

    public function isAvailable(): bool
    {
        return $this->hasKey;
    }

    /**
     * Chat multi-tours : passe tout l'historique de messages pour maintenir le contexte.
     */
    public function chat(array $messages, string $systemPrompt = null, int $maxTokens = 500): string
    {
        if (!$this->hasKey) {
            $last = collect($messages)->last(fn($m) => $m['role'] === 'user');
            return $this->fallbackChat($last['content'] ?? '');
        }

        $payload = [];
        if ($systemPrompt) {
            $payload[] = ['role' => 'system', 'content' => $systemPrompt];
        }
        $payload = array_merge($payload, $messages);

        return $this->call($payload, $maxTokens)
            ?? $this->fallbackChat(collect($messages)->last(fn($m) => $m['role'] === 'user')['content'] ?? '');
    }

    /**
     * Analyse différentielle de symptômes (usage médecin).
     */
    public function analyzeSymptoms(string $symptoms, string $patientContext = ''): string
    {
        if (!$this->hasKey) {
            return "⚠️ L'analyse IA n'est pas disponible : aucune clé API Groq configurée dans le fichier .env.";
        }

        $system = 'Tu es un assistant médical expert destiné aux médecins. On te soumet des symptômes d\'un patient pour obtenir des pistes de diagnostic différentiel. ' .
                  'Réponds en français, de façon structurée : liste les 3 à 5 diagnostics différentiels les plus probables. ' .
                  'Pour chacun, donne : (1) le nom du diagnostic, (2) les arguments en faveur, (3) les examens complémentaires recommandés. ' .
                  'Termine par une note de prudence rappelant que le diagnostic final appartient au médecin.';

        $userContent = "Symptômes décrits : {$symptoms}";
        if ($patientContext) {
            $userContent .= "\n\nContexte patient : {$patientContext}";
        }

        return $this->call([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user',   'content' => $userContent],
        ], 700) ?? "Impossible d'analyser les symptômes pour le moment. Veuillez réessayer.";
    }

    /**
     * Explique une ordonnance en langage clair pour le patient.
     */
    public function summarizeOrdonnance(string $ordonnanceText, string $patientName = ''): string
    {
        if (!$this->hasKey) {
            return "⚠️ Le résumé IA de l'ordonnance n'est pas disponible : aucune clé API Groq configurée.";
        }

        $system = 'Tu es un assistant médical qui aide les patients à comprendre leur ordonnance. ' .
                  'Pour chaque médicament prescrit, explique en langage simple et accessible : ' .
                  '(1) à quoi il sert, (2) comment et quand le prendre, (3) les effets secondaires courants, (4) les précautions importantes. ' .
                  'Sois rassurant, clair et bienveillant. Rappelle au patient de suivre scrupuleusement les instructions de son médecin. Réponds en français.';

        $intro = $patientName ? "Ordonnance pour {$patientName} :" : 'Ordonnance :';

        return $this->call([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user',   'content' => "{$intro}\n\n{$ordonnanceText}"],
        ], 600) ?? "Impossible de résumer l'ordonnance pour le moment.";
    }

    /**
     * Résumé narratif du dossier médical d'un patient.
     */
    public function summarizeDossier(string $dossierTexte): ?string
    {
        if (!$this->hasKey) {
            return null;
        }

        return $this->call([
            ['role' => 'system', 'content' => 'Tu es un assistant médical. Génère un résumé concis et clair du dossier médical d\'un patient en français. Mets en avant les tendances, les diagnostics récurrents et les points d\'attention. 3-4 phrases maximum.'],
            ['role' => 'user',   'content' => "Historique des consultations :\n{$dossierTexte}"],
        ], 300);
    }

    /**
     * Rapport narratif d'activité pour l'administrateur.
     */
    public function generateAdminReport(array $stats, string $periode = 'ce mois'): string
    {
        if (!$this->hasKey) {
            return "⚠️ Le rapport IA n'est pas disponible : aucune clé API Groq configurée dans le fichier .env.";
        }

        $statsText = collect($stats)->map(fn($v, $k) => "- {$k} : {$v}")->implode("\n");

        $system = 'Tu es un assistant de gestion pour une plateforme médicale au Cameroun (Vestige Carelink). ' .
                  'Génère un rapport d\'activité narratif et professionnel en français à partir de statistiques. ' .
                  'Structure le rapport en 3 parties : (1) Bilan global, (2) Points positifs et indicateurs en hausse, (3) Points d\'attention et recommandations. ' .
                  'Sois analytique, précis et constructif.';

        return $this->call([
            ['role' => 'system', 'content' => $system],
            ['role' => 'user',   'content' => "Statistiques de la plateforme pour {$periode} :\n{$statsText}\n\nGénère le rapport d'activité."],
        ], 800) ?? "Impossible de générer le rapport pour le moment. Veuillez réessayer.";
    }

    private function call(array $messages, int $maxTokens = 500): ?string
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type'  => 'application/json',
            ])->timeout(20)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => $this->model,
                'messages'    => $messages,
                'temperature' => 0.7,
                'max_tokens'  => $maxTokens,
            ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content');
            }

            Log::warning('Groq API error: ' . $response->status() . ' — ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('Groq request failed: ' . $e->getMessage());
            return null;
        }
    }

    private function fallbackChat(string $message): string
    {
        $msg = strtolower($message);
        $keywords = [
            'fievre'       => 'La fièvre peut être causée par une infection. Prenez votre température et consultez un médecin si elle dépasse 38,5°C ou persiste plus de 48h.',
            'toux'         => 'Une toux persistante au-delà de 3 jours, surtout accompagnée de fièvre, mérite une consultation médicale.',
            'douleur'      => 'Pour toute douleur persistante ou intense, il est important de consulter un professionnel de santé rapidement.',
            'mal de tete'  => 'Les maux de tête fréquents peuvent avoir plusieurs causes. Hydratez-vous bien et consultez si la douleur est intense ou récurrente.',
            'diabete'      => 'Le diabète se manifeste par une soif intense, des urines fréquentes et une fatigue. Un bilan sanguin permet de le diagnostiquer.',
            'tension'      => "L'hypertension ne présente souvent pas de symptômes. Un contrôle régulier de votre tension est recommandé.",
            'rendez'       => 'Vous pouvez prendre rendez-vous directement sur la plateforme Vestige Carelink.',
            'paludisme'    => 'Le paludisme est fréquent au Cameroun. Fièvre, frissons et maux de tête après une exposition aux moustiques nécessitent un test rapide urgement.',
            'grossesse'    => 'Tout suivi de grossesse doit être assuré par un médecin ou sage-femme. Consultez dès que possible pour un suivi prénatal adapté.',
        ];

        foreach ($keywords as $keyword => $response) {
            if (str_contains($msg, $keyword)) {
                return $response . "\n\nPour un diagnostic précis, je vous recommande de prendre rendez-vous avec l'un de nos médecins.";
            }
        }

        return "Merci pour votre question. Pour vous apporter une réponse précise et adaptée à votre situation, je vous recommande de consulter l'un de nos médecins via la plateforme.\n\nSi vous avez une urgence médicale, appelez le 15 ou rendez-vous aux urgences les plus proches.";
    }
}
