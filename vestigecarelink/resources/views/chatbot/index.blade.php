@extends('layouts.app')
@section('title', 'Assistant IA')
@section('page-title', 'Assistant IA')

@section('styles')
<style>
    .chat-bubble-wrap { display:flex; align-items:flex-end; gap:8px; }
    .chat-bubble-wrap.user { flex-direction:row-reverse; }
    .avatar { width:32px; height:32px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
    .avatar.bot { background:var(--vc-primary); color:#fff; }
    .avatar.user { background:#e2e8f0; color:#1e293b; }
    .chat-bubble { max-width:68%; padding:12px 16px; border-radius:16px; font-size:14px; line-height:1.7; }
    .chat-bubble.bot { background:#fff; border:1px solid var(--vc-border); border-bottom-left-radius:4px; }
    .chat-bubble.user { background:var(--vc-primary); color:#fff; border-bottom-right-radius:4px; }
    .chat-bubble .ts { font-size:10px; margin-top:4px; opacity:.45; }
    .chat-bubble.bot .ts { color:#64748b; }
    .chat-messages { flex:1; overflow-y:auto; padding:24px; display:flex; flex-direction:column; gap:16px; scroll-behavior:smooth; }
    .chat-input-area { border-top:1px solid var(--vc-border); padding:16px 24px; background:#fff; }
    .typing-dot { display:inline-block; width:6px; height:6px; border-radius:50%; background:var(--vc-primary); animation:bounce .8s infinite; }
    .typing-dot:nth-child(2) { animation-delay:.15s; }
    .typing-dot:nth-child(3) { animation-delay:.3s; }
    @keyframes bounce { 0%,60%,100% { transform:translateY(0); } 30% { transform:translateY(-6px); } }
    .quick-chip { display:inline-block; padding:6px 14px; border-radius:20px; border:1px solid var(--vc-border); background:#fff; font-size:12px; cursor:pointer; transition:all .15s; }
    .quick-chip:hover { background:var(--vc-primary); color:#fff; border-color:var(--vc-primary); }
</style>
@endsection

@section('content')
<div class="row g-0" style="margin:-28px;height:calc(100vh - 64px);">
    <!-- Panneau chat -->
    <div class="col-lg-8 d-flex flex-column" style="border-right:1px solid var(--vc-border);height:100%;">

        <!-- Header chat -->
        <div style="padding:16px 24px;border-bottom:1px solid var(--vc-border);background:#fff;flex-shrink:0;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,var(--vc-primary),#7c3aed);border-radius:12px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-robot text-white fs-5"></i>
                </div>
                <div>
                    <div class="fw-bold">Dr. IA Vestige</div>
                    <div class="d-flex align-items-center gap-1">
                        <div style="width:8px;height:8px;background:#22c55e;border-radius:50%;"></div>
                        <span class="text-muted small">Assistant médical disponible 24h/24</span>
                    </div>
                </div>
                <div class="ms-auto d-flex align-items-center gap-2">
                    @if(count($history) > 0)
                    <form method="POST" action="{{ route('chatbot.clear') }}" onsubmit="return confirm('Effacer la conversation ?')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Effacer la conversation">
                            <i class="bi bi-trash3 me-1"></i>Effacer
                        </button>
                    </form>
                    @endif
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-stars me-1"></i>Groq AI
                    </span>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="chat-messages" id="chatMessages">
            <!-- Message de bienvenue (toujours affiché) -->
            <div class="chat-bubble-wrap">
                <div class="avatar bot"><i class="bi bi-robot"></i></div>
                <div class="chat-bubble bot">
                    <div>Bonjour ! Je suis l'assistant médical IA de Vestige Carelink. Je peux vous aider à :</div>
                    <ul class="mt-2 mb-1 ps-3" style="font-size:13px;">
                        <li>Répondre à vos questions de santé</li>
                        <li>Expliquer des symptômes courants</li>
                        <li>Donner des conseils de prévention</li>
                        <li>Vous orienter vers le bon spécialiste</li>
                    </ul>
                    <div style="font-size:12px;color:#94a3b8;margin-top:6px;">Je ne remplace pas un médecin. En cas d'urgence, appelez le 15.</div>
                </div>
            </div>

            <!-- Historique de la conversation -->
            @foreach($history as $msg)
            @if($msg['role'] === 'user')
            <div class="chat-bubble-wrap user">
                <div class="avatar user">
                    @auth
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @else
                    <i class="bi bi-person"></i>
                    @endauth
                </div>
                <div class="chat-bubble user">
                    {{ $msg['content'] }}
                </div>
            </div>
            @elseif($msg['role'] === 'assistant')
            <div class="chat-bubble-wrap">
                <div class="avatar bot"><i class="bi bi-robot"></i></div>
                <div class="chat-bubble bot">
                    <div style="white-space:pre-line;">{{ $msg['content'] }}</div>
                </div>
            </div>
            @endif
            @endforeach

            <!-- Ancre pour scroll automatique -->
            <div id="chatEnd"></div>
        </div>

        <!-- Zone de saisie -->
        <div class="chat-input-area" style="flex-shrink:0;">
            @if(count($history) === 0)
            <div class="mb-3">
                <div class="text-muted small mb-2">Questions fréquentes :</div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="quick-chip" onclick="setMessage('J\'ai de la fièvre depuis 2 jours, que faire ?')">Fièvre persistante</span>
                    <span class="quick-chip" onclick="setMessage('Comment prévenir l\'hypertension ?')">Prévention HTA</span>
                    <span class="quick-chip" onclick="setMessage('Quels sont les symptômes du diabète ?')">Symptômes diabète</span>
                    <span class="quick-chip" onclick="setMessage('J\'ai des maux de tête fréquents')">Maux de tête</span>
                    <span class="quick-chip" onclick="setMessage('Comment me protéger du paludisme ?')">Paludisme</span>
                </div>
            </div>
            @endif
            <form method="POST" action="{{ route('chatbot.message') }}" id="chatForm">
                @csrf
                <div class="input-group">
                    <input type="text" name="message" id="messageInput"
                           class="form-control"
                           style="border-radius:12px 0 0 12px;padding:12px 16px;font-size:14px;"
                           placeholder="Posez votre question médicale..."
                           maxlength="1000" required autocomplete="off" autofocus>
                    <button type="submit" class="btn btn-primary" style="border-radius:0 12px 12px 0;padding:0 20px;" id="sendBtn">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="text-muted" style="font-size:11px;">
                        <i class="bi bi-shield-check me-1"></i>Questions traitées de manière confidentielle.
                    </div>
                    @if(count($history) > 0)
                    <div class="text-muted" style="font-size:11px;">
                        <i class="bi bi-chat-dots me-1"></i>{{ intdiv(count($history), 2) }} échange(s) dans cette session
                    </div>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Panneau latéral droit -->
    <div class="col-lg-4 d-none d-lg-flex flex-column" style="padding:24px;overflow-y:auto;">
        <h6 class="fw-semibold mb-3">À propos de l'assistant</h6>

        <div class="vc-card mb-3">
            <div class="card-body" style="font-size:13px;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:36px;height:36px;background:linear-gradient(135deg,var(--vc-primary),#7c3aed);
                                border-radius:10px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-stars text-white"></i>
                    </div>
                    <div>
                        <div class="fw-semibold">Groq LLaMA 3</div>
                        <div class="text-muted" style="font-size:11px;">Modèle IA de dernière génération</div>
                    </div>
                </div>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check-circle-fill text-success" style="flex-shrink:0;"></i><span>Répond en français naturellement</span></li>
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check-circle-fill text-success" style="flex-shrink:0;"></i><span>Mémorise le contexte de la conversation</span></li>
                    <li class="d-flex gap-2 mb-2"><i class="bi bi-check-circle-fill text-success" style="flex-shrink:0;"></i><span>Disponible 24h/24, 7j/7</span></li>
                    <li class="d-flex gap-2"><i class="bi bi-exclamation-circle text-warning" style="flex-shrink:0;"></i><span class="text-muted">Ne remplace pas un médecin</span></li>
                </ul>
            </div>
        </div>

        <!-- Outils IA supplémentaires -->
        <h6 class="fw-semibold mb-3 mt-1">Autres outils IA</h6>
        <div class="vc-card mb-3">
            <div class="card-body p-0">
                <a href="{{ route('ai.symptoms') }}"
                   class="d-flex align-items-center gap-3 px-4 py-3 text-decoration-none border-bottom">
                    <div style="width:36px;height:36px;background:#e0f2fe;border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--vc-primary);flex-shrink:0;">
                        <i class="bi bi-stethoscope"></i>
                    </div>
                    <div>
                        <div class="fw-semibold small">Analyse de symptômes</div>
                        <div class="text-muted" style="font-size:11px;">Diagnostics différentiels pour médecins</div>
                    </div>
                    <i class="bi bi-chevron-right text-muted ms-auto small"></i>
                </a>
                <a href="{{ route('ai.ordonnance') }}"
                   class="d-flex align-items-center gap-3 px-4 py-3 text-decoration-none">
                    <div style="width:36px;height:36px;background:#f0fdf4;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#16a34a;flex-shrink:0;">
                        <i class="bi bi-file-medical"></i>
                    </div>
                    <div>
                        <div class="fw-semibold small">Résumé d'ordonnance</div>
                        <div class="text-muted" style="font-size:11px;">Explication en langage simple</div>
                    </div>
                    <i class="bi bi-chevron-right text-muted ms-auto small"></i>
                </a>
            </div>
        </div>

        @auth
        <div class="vc-card">
            <div class="card-body" style="font-size:13px;">
                <div class="fw-semibold mb-2">Besoin d'une consultation ?</div>
                <p class="text-muted mb-3">Si votre état nécessite un avis médical professionnel, prenez rendez-vous dès maintenant.</p>
                <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary w-100 btn-sm">
                    <i class="bi bi-calendar-plus me-1"></i>Prendre un rendez-vous
                </a>
            </div>
        </div>
        @endauth
    </div>
</div>
@endsection

@section('scripts')
<script>
function setMessage(text) {
    document.getElementById('messageInput').value = text;
    document.getElementById('messageInput').focus();
}

document.getElementById('chatForm').addEventListener('submit', function() {
    const btn = document.getElementById('sendBtn');
    btn.innerHTML = '<span class="typing-dot"></span><span class="typing-dot"></span><span class="typing-dot"></span>';
    btn.disabled = true;
});

// Scroll automatique en bas à chaque chargement
document.getElementById('chatEnd').scrollIntoView({ behavior: 'instant' });
</script>
@endsection
