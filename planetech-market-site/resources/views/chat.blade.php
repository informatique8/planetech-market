<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Messagerie · Planetech Market</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    <style>
        .page-fluid {
            max-width: 1720px;
            margin: 0 auto;
        }
        .ptm-body {
            overflow-x: hidden;
        }
        .ptm-body .page-fluid.container-fluid {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }
        @media (min-width: 768px) {
            .ptm-body .page-fluid.container-fluid {
                padding-left: 16px !important;
                padding-right: 16px !important;
            }
        }
        @media (min-width: 1400px) {
            .ptm-body .page-fluid.container-fluid {
                padding-left: 24px !important;
                padding-right: 24px !important;
            }
        }

        /* Même hauteur entre la barre gauche et la zone droite, sans grand bloc vide au départ */
        .chat {
            display: grid;
            grid-template-columns: 320px minmax(0, 1fr);
            gap: 16px;
            align-items: stretch;
        }
        @media (max-width: 767.98px) {
            .chat {
                grid-template-columns: minmax(0, 1fr);
            }
        }
        .chat .box {
            height: 100% !important;
            min-height: 0 !important;
            display: flex;
            flex-direction: column;
        }
        .chat aside.box {
            max-height: 75vh;
            overflow-y: auto;
        }
        .chat .ci {
            min-width: 0;
            overflow: hidden;
        }
        .chat .msgs {
            height: auto !important;
            min-height: 0 !important;
            max-height: 55vh;
            overflow-y: auto;
        }
        .chat .msgs:empty {
            display: none;
        }

        .shop-logo {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1px solid #e5e7eb;
            background: #f8fafc;
        }
        .shop-logo-fallback {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e5e7eb;
            background: #f1f5f9;
            color: #475569;
            font-size: 1.15rem;
        }
    </style>
</head>

<body class="ptm-body">

    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    @include('partials.header')
    @include('partials.category-menu')

    @php
        $conversations = $conversations ?? collect();
        $messages = $messages ?? collect();
        $boutiquesDisponibles = $boutiquesDisponibles ?? collect();
        $activeBoutique = $activeConversation?->boutique ?? $produit?->boutique;
        $activeLogo = $activeBoutique?->logo ? \App\Models\Boutique::fichier($activeBoutique->logo) : null;
        $prixList = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
        $fmt = fn ($v) => number_format((float) $v, 0, ',', ' ');
        $prodImg = $produit ? \App\Models\Boutique::image($produit) : null;
    @endphp

    <main class="container-fluid page-fluid mt-4 px-2 px-md-3 px-xxl-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h3 class="fw-bold mb-0">Messagerie</h3>

            @if($conversations->isNotEmpty())
                <div class="d-md-none w-100">
                    <select id="mobileConvSelect" class="form-select form-select-sm" aria-label="Choisir une conversation">
                        @foreach($conversations as $conv)
                            @php
                                $label = auth()->id() === $conv->client_id
                                    ? ($conv->boutique?->nom ?? 'Boutique')
                                    : ($conv->client?->name ?? 'Client');
                            @endphp
                            <option value="{{ route('chat', ['conversation' => $conv->id]) }}"
                                    @selected($activeConversation && $activeConversation->id === $conv->id)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </div>

        <div class="chat">

            <aside class="box d-none d-md-flex" id="convList">
                @forelse($conversations as $conv)
                    @php
                        $isClient = auth()->id() === $conv->client_id;
                        $title = $isClient ? ($conv->boutique?->nom ?? 'Boutique') : ($conv->client?->name ?? 'Client');
                        $subtitle = $isClient
                            ? ($conv->boutique?->commune ?? 'Boutique vérifiée')
                            : 'Client';
                        $isActive = $activeConversation && $activeConversation->id === $conv->id;
                        $convLogo = ($isClient && $conv->boutique?->logo)
                            ? \App\Models\Boutique::fichier($conv->boutique->logo)
                            : null;

                        $lastBody = trim((string) ($conv->lastMessage?->body ?? ''));
                        if ($lastBody !== '') {
                            $preview = \Illuminate\Support\Str::limit($lastBody, 42, '…');
                        } elseif ($conv->lastMessage?->attachment_name) {
                            $preview = '📎 ' . \Illuminate\Support\Str::limit($conv->lastMessage->attachment_name, 36, '…');
                        } else {
                            $preview = $subtitle;
                        }
                    @endphp
                    <a class="ci {{ $isActive ? 'on' : '' }}"
                       href="{{ route('chat', ['conversation' => $conv->id]) }}">
                        @if($convLogo)
                            <img src="{{ $convLogo }}" alt="{{ $title }}" class="shop-logo">
                        @else
                            <span class="shop-logo-fallback"><i class="bi bi-shop"></i></span>
                        @endif
                        <span class="flex-grow-1 min-w-0">
                            <span class="d-flex justify-content-between align-items-center gap-1">
                                <b class="text-truncate">{{ $title }}</b>
                                @if(($conv->unread_count ?? 0) > 0)
                                    <span class="badge rounded-pill bg-danger">{{ $conv->unread_count }}</span>
                                @endif
                            </span>
                            <small class="meta d-block text-truncate" title="{{ $lastBody ?: $preview }}">
                                {{ $preview }}
                            </small>
                        </span>
                    </a>
                @empty
                    <div class="small text-muted px-1 py-1">
                        Aucune conversation pour le moment.
                    </div>
                @endforelse

                @if($boutiquesDisponibles->isNotEmpty())
                    <div class="mt-2 pt-3 border-top">
                        <div class="small fw-semibold text-muted mb-1">Démarrer avec une boutique</div>
                        <select class="form-select form-select-sm"
                                onchange="if(this.value) window.location.href='{{ route('chat') }}?produit=&boutique='+this.value;">
                            <option value="">Choisir une boutique…</option>
                            @foreach($boutiquesDisponibles as $b)
                                <option value="{{ $b->id }}">{{ $b->nom }} ({{ $b->commune }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </aside>

            <section class="box">

                @if($activeConversation || $activeBoutique)
                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                        @if($activeLogo)
                            <img src="{{ $activeLogo }}" alt="{{ $activeBoutique?->nom ?? 'Boutique' }}" class="shop-logo">
                        @else
                            <span class="shop-logo-fallback"><i class="bi bi-shop"></i></span>
                        @endif

                        <div class="flex-grow-1 min-w-0">
                            <b id="chatShopName">
                                {{ auth()->id() === ($activeConversation?->client_id ?? auth()->id())
                                    ? ($activeBoutique?->nom ?? 'Boutique')
                                    : ($activeConversation?->client?->name ?? 'Client') }}
                            </b>
                            <span class="vb vb-or">Confiance</span><br>
                            <small class="text-success" id="chatShopStatus">
                                ● {{ $activeBoutique?->commune ?? 'Boutique vérifiée' }}
                            </small>
                        </div>

                        @if($activeBoutique)
                            <a href="{{ route('boutique', $activeBoutique) }}" class="btn btn-sm btn-out-or">
                                Voir la boutique
                            </a>
                        @endif
                    </div>

                    @if($messages->isNotEmpty())
                        <div class="msgs mt-3" id="chatMessages">
                            @foreach($messages as $msg)
                                @php $dir = (int) $msg->sender_id === auth()->id() ? 'out' : 'in'; @endphp
                                <div class="bb {{ $dir }}" data-message-id="{{ $msg->id }}">
                                    @if($msg->product)
                                        <div class="small fw-semibold mb-1">
                                            <a href="{{ url('/produit-' . $msg->product->id) }}" class="text-decoration-none text-reset">
                                                <i class="bi bi-box-seam"></i> {{ $msg->product->nom }}
                                            </a>
                                        </div>
                                    @endif
                                    @if($msg->body)
                                        <div>{{ $msg->body }}</div>
                                    @endif
                                    @if($msg->attachment_path)
                                        <div class="mt-1 small">
                                            <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank" rel="noopener">
                                                <i class="bi bi-paperclip"></i> {{ $msg->attachment_name ?: 'Pièce jointe' }}
                                            </a>
                                        </div>
                                    @endif
                                    <div class="small opacity-75 mt-1" style="font-size:.7rem;">
                                        {{ $msg->created_at?->format('H:i') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="msgs" id="chatMessages"></div>
                        <div class="text-center text-muted small py-3" id="chatEmptyState">
                            Aucun message pour l'instant. Envoyez le premier message ci-dessous.
                        </div>
                    @endif

                    <div class="mt-auto">
                        <div id="chatProductContext"
                             class="d-flex align-items-center gap-3 p-2 mt-2 mb-2 rounded-3 border bg-light {{ $produit ? '' : 'd-none' }}"
                             data-product-id="{{ $produit?->id ?? '' }}">
                            <img id="ctxImg"
                                 src="{{ $prodImg ?: '' }}"
                                 alt="{{ $produit?->nom ?? '' }}"
                                 class="rounded border flex-shrink-0 {{ $prodImg ? '' : 'd-none' }}"
                                 style="width:52px;height:52px;object-fit:cover">

                            <div class="flex-grow-1 min-w-0 small">
                                <div class="text-truncate">
                                    <span class="badge text-bg-secondary me-1">Produit</span>
                                    <a id="ctxLink"
                                       href="{{ $produit ? url('/produit-' . $produit->id) : '#' }}"
                                       class="fw-semibold text-decoration-none text-dark">
                                        <span id="ctxTitle">{{ $produit?->nom ?? '' }}</span>
                                    </a>
                                </div>
                                <div class="text-muted mt-1">
                                    <strong id="ctxPrice" class="text-dark">
                                        @if ($produit && $prixList->isNotEmpty())
                                            {{ $fmt($prixList->min()) }}@if ($prixList->min() != $prixList->max())–{{ $fmt($prixList->max()) }}@endif F CFA
                                        @else
                                            Prix sur demande
                                        @endif
                                    </strong>
                                    <span class="mx-1">·</span>
                                    <span id="ctxMoq">Commande min. : {{ $produit?->moq ?? 1 }} pièce(s)</span>
                                </div>
                            </div>

                            <button type="button"
                                    class="btn-close flex-shrink-0"
                                    aria-label="Retirer le produit"
                                    id="clearProductContext"></button>
                        </div>

                        <form class="d-flex gap-2 {{ $produit ? '' : 'mt-2' }}" id="chatForm" enctype="multipart/form-data">
                            <input type="hidden" name="conversation_id" id="chatConversationId" value="{{ $activeConversation?->id ?? '' }}">
                            <input type="hidden" name="boutique_id" id="chatBoutiqueId" value="{{ $activeBoutique?->id ?? '' }}">
                            <input type="hidden" name="product_id" id="chatProductId" value="{{ $produit?->id ?? '' }}">

                            <label class="btn btn-outline-secondary mb-0" title="Joindre un fichier">
                                <i class="bi bi-paperclip"></i>
                                <input type="file" name="attachment" id="chatFile" hidden>
                            </label>

                            <input id="chatInput" name="body" class="form-control fi" placeholder="Écrire un message…">

                            <button class="btn btn-or" type="submit">
                                <i class="bi bi-send"></i> Envoyer
                            </button>
                        </form>

                        <div id="chatFilePreview" class="small text-muted mt-1 d-none"></div>
                    </div>
                @else
                    <div class="text-center py-4 text-muted my-auto">
                        <i class="bi bi-chat-dots fs-2"></i>
                        <h6 class="fw-bold mt-2 mb-1">Aucune conversation active</h6>
                        <p class="small mb-3">Choisissez un produit et cliquez sur « Discuter avec le vendeur ».</p>
                        <a href="{{ route('catalogue') }}" class="btn btn-or btn-sm">Explorer le catalogue</a>
                    </div>
                @endif

                <p class="meta mt-2 mb-0">
                    <i class="bi bi-shield-check"></i>
                    Restez sur Planetech : votre argent est bloqué jusqu'à la réception.
                </p>

            </section>

        </div>
    </main>

    @include('partials.footer')

    <script>
        (() => {
            const mobileSelect = document.getElementById('mobileConvSelect');
            mobileSelect?.addEventListener('change', (e) => {
                if (e.target.value) window.location.href = e.target.value;
            });

            const form = document.getElementById('chatForm');
            if (!form) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const msgsEl = document.getElementById('chatMessages');
            const input = document.getElementById('chatInput');
            const fileInput = document.getElementById('chatFile');
            const filePreview = document.getElementById('chatFilePreview');
            const convIdInput = document.getElementById('chatConversationId');
            const productIdInput = document.getElementById('chatProductId');
            const contextBox = document.getElementById('chatProductContext');
            const clearBtn = document.getElementById('clearProductContext');

            let lastId = Array.from(msgsEl?.querySelectorAll('[data-message-id]') || [])
                .reduce((max, el) => Math.max(max, Number(el.dataset.messageId) || 0), 0);

            clearBtn?.addEventListener('click', () => {
                if (productIdInput) productIdInput.value = '';
                contextBox?.classList.add('d-none');
                form.classList.add('mt-2');
            });

            fileInput?.addEventListener('change', () => {
                const name = fileInput.files?.[0]?.name;
                if (name && filePreview) {
                    filePreview.textContent = `Fichier joint : ${name}`;
                    filePreview.classList.remove('d-none');
                } else if (filePreview) {
                    filePreview.textContent = '';
                    filePreview.classList.add('d-none');
                }
            });

            function appendMessage(msg) {
                if (!msgsEl || msgsEl.querySelector(`[data-message-id="${msg.id}"]`)) return;
                document.getElementById('chatEmptyState')?.remove();
                msgsEl.classList.add('mt-3');

                const bubble = document.createElement('div');
                bubble.className = `bb ${msg.direction === 'out' ? 'out' : 'in'}`;
                bubble.dataset.messageId = msg.id;

                if (msg.product) {
                    const prodDiv = document.createElement('div');
                    prodDiv.className = 'small fw-semibold mb-1';
                    const a = document.createElement('a');
                    a.href = msg.product.url;
                    a.className = 'text-decoration-none text-reset';
                    a.textContent = `📦 ${msg.product.nom}`;
                    prodDiv.appendChild(a);
                    bubble.appendChild(prodDiv);
                }

                if (msg.body) {
                    const bodyDiv = document.createElement('div');
                    bodyDiv.textContent = msg.body;
                    bubble.appendChild(bodyDiv);
                }

                if (msg.attachment_url) {
                    const attDiv = document.createElement('div');
                    attDiv.className = 'mt-1 small';
                    const a = document.createElement('a');
                    a.href = msg.attachment_url;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.textContent = `📎 ${msg.attachment_name || 'Pièce jointe'}`;
                    attDiv.appendChild(a);
                    bubble.appendChild(attDiv);
                }

                const timeDiv = document.createElement('div');
                timeDiv.className = 'small opacity-75 mt-1';
                timeDiv.style.fontSize = '.7rem';
                timeDiv.textContent = msg.created_at || '';
                bubble.appendChild(timeDiv);

                msgsEl.appendChild(bubble);
                msgsEl.scrollTop = msgsEl.scrollHeight;
                lastId = Math.max(lastId, Number(msg.id) || 0);
            }

            if (msgsEl) msgsEl.scrollTop = msgsEl.scrollHeight;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const hasText = Boolean(input.value.trim());
                const hasFile = Boolean(fileInput.files?.length);
                if (!hasText && !hasFile) return;

                const fd = new FormData(form);

                const res = await fetch(@json(route('chat.messages.store')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });

                if (!res.ok) return;
                const data = await res.json();

                if (data.conversation_id && convIdInput) {
                    convIdInput.value = data.conversation_id;
                }
                if (data.message) {
                    appendMessage(data.message);
                }

                input.value = '';
                fileInput.value = '';
                if (filePreview) {
                    filePreview.textContent = '';
                    filePreview.classList.add('d-none');
                }
                if (productIdInput) productIdInput.value = '';
                contextBox?.classList.add('d-none');
                form.classList.add('mt-2');
            });

            const convId = convIdInput?.value;
            if (convId) {
                setInterval(async () => {
                    try {
                        const res = await fetch(`/chat/${convId}/messages?after_id=${lastId}`, {
                            headers: { 'Accept': 'application/json' },
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        (data.messages || []).forEach(appendMessage);
                    } catch (_) {}
                }, 4000);
            }
        })();
    </script>

</body>
</html>