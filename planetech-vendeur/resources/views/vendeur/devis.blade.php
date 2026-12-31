<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Devis & messages · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">

    <style>
        .conv-list .ci {
            min-width: 0;
            overflow: hidden;
        }
        .msg-stream {
            height: 280px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .client-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e2e8f0;
            color: #334155;
            font-weight: 700;
            font-size: .85rem;
        }
    </style>
</head>
<body>
    @php
        $conversations = $conversations ?? collect();
        $messages = $messages ?? collect();
        $activeProduct = $activeConversation?->product;
        $produitsBoutique = collect();

        if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('products')) {
            $query = \App\Models\Product::query();
            $boutiqueIds = \App\Models\Boutique::where('user_id', auth()->id())->pluck('id');

            if (\Illuminate\Support\Facades\Schema::hasColumn('products', 'boutique_id') && $boutiqueIds->isNotEmpty()) {
                $query->whereIn('boutique_id', $boutiqueIds);
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'vendeur_id')) {
                $query->where('vendeur_id', auth()->id());
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('products', 'user_id')) {
                $query->where('user_id', auth()->id());
            }

            $produitsBoutique = $query->orderBy('nom')->get(['id', 'nom']);
        }
    @endphp

    <div class="shell">

        @include('partials.sidebar')

        <div class="main">

            @include('partials.topbar')

            <div class="content">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Devis & messages</h3>
                        <small class="text-muted">Négociez avec vos acheteurs et créez des devis sur-mesure</small>
                    </div>
                </div>

                <div class="row g-3 align-items-start">
                    {{-- Colonne 1 : Conversations entrantes --}}
                    <div class="col-lg-3">
                        <div class="ca conv-list">
                            @forelse($conversations as $conv)
                                @php
                                    $clientName = $conv->client?->name ?? 'Client';
                                    $initials = collect(explode(' ', trim($clientName)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
                                        ->implode('');
                                    $lastBody = trim((string) ($conv->lastMessage?->body ?? ''));
                                    if ($lastBody !== '') {
                                        $preview = \Illuminate\Support\Str::limit($lastBody, 40, '…');
                                    } elseif ($conv->lastMessage?->attachment_name) {
                                        $preview = '📎 ' . \Illuminate\Support\Str::limit($conv->lastMessage->attachment_name, 34, '…');
                                    } else {
                                        $preview = $conv->boutique?->nom ?? 'Nouvelle discussion';
                                    }
                                    $isActive = $activeConversation && $activeConversation->id === $conv->id;
                                @endphp
                                <a class="ci {{ $isActive ? 'on' : '' }}"
                                   href="{{ route('vendeur.devis', ['conversation' => $conv->id]) }}">
                                    <span class="client-avatar">{{ $initials ?: 'C' }}</span>
                                    <span class="flex-grow-1 min-w-0 lh-sm">
                                        <span class="d-flex justify-content-between align-items-center gap-1">
                                            <b class="text-truncate">{{ $clientName }}</b>
                                            @if(($conv->unread_count ?? 0) > 0)
                                                <span class="badge rounded-pill bg-danger">{{ $conv->unread_count }}</span>
                                            @endif
                                        </span>
                                        <small class="text-muted d-block text-truncate" title="{{ $lastBody ?: $preview }}">
                                            {{ $preview }}
                                        </small>
                                    </span>
                                </a>
                            @empty
                                <div class="small text-muted py-2">
                                    Aucune conversation reçue pour le moment.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Colonne 2 : Fil de discussion --}}
                    <div class="col-lg-5">
                        <div class="ca">
                            @if($activeConversation)
                                <div class="p-2 rounded mb-3 d-flex justify-content-between align-items-center gap-2"
                                     style="background:var(--mint)">
                                    <div class="min-w-0 text-truncate">
                                        <i class="bi bi-person"></i>
                                        <b>{{ $activeConversation->client?->name ?? 'Client' }}</b>
                                        @if($activeProduct)
                                            · <span class="small">{{ $activeProduct->nom }}</span>
                                        @endif
                                    </div>
                                    <span class="badge text-bg-light border flex-shrink-0">
                                        {{ $activeConversation->boutique?->nom ?? 'Boutique' }}
                                    </span>
                                </div>

                                <div class="msg-stream" id="vendeurMessages">
                                    @forelse($messages as $msg)
                                        @php $dir = (int) $msg->sender_id === auth()->id() ? 'out' : 'in'; @endphp
                                        <div class="bb {{ $dir }}" data-message-id="{{ $msg->id }}">
                                            @if($msg->product)
                                                <div class="small fw-semibold mb-1">
                                                    <i class="bi bi-box-seam"></i> {{ $msg->product->nom }}
                                                </div>
                                            @endif
                                            @if($msg->body)
                                                <div style="white-space:pre-line">{{ $msg->body }}</div>
                                            @endif
                                            @if($msg->attachment_path)
                                                <div class="mt-1 small">
                                                    <a href="http://127.0.0.1:{{ $msg->acheteur_id ? 8000 : 8012 }}/storage/{{ $msg->attachment_path }}"
                                                       target="_blank" rel="noopener">
                                                        <i class="bi bi-paperclip"></i> {{ $msg->attachment_name ?: 'Pièce jointe' }}
                                                    </a>
                                                </div>
                                            @endif
                                            <div class="small opacity-75 mt-1" style="font-size:.7rem;">
                                                {{ $msg->created_at?->format('H:i') }}
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted small my-auto" id="vendeurEmptyState">
                                            Aucun message dans cette conversation.
                                        </div>
                                    @endforelse
                                </div>

                                <form class="d-flex gap-2 mt-2" id="vendeurChatForm" enctype="multipart/form-data">
                                    <input type="hidden" name="conversation_id" id="vendeurConvId" value="{{ $activeConversation->id }}">
                                    <input type="hidden" name="product_id" id="vendeurProductId" value="{{ $activeProduct?->id ?? '' }}">

                                    <label class="btn btn-outline-secondary mb-0" title="Joindre un fichier">
                                        <i class="bi bi-paperclip"></i>
                                        <input type="file" name="attachment" id="vendeurFile" hidden>
                                    </label>

                                    <input id="vendeurInput" name="body" class="form-control" placeholder="Écrire une réponse…">

                                    <button class="btn btn-g" type="submit">
                                        <i class="bi bi-send"></i>
                                    </button>
                                </form>
                                <div id="vendeurFilePreview" class="small text-muted mt-1 d-none"></div>
                            @else
                                <div class="text-center py-4 text-muted">
                                    <i class="bi bi-chat-dots fs-2"></i>
                                    <p class="small mb-0 mt-2">Sélectionnez une conversation à gauche pour répondre.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Colonne 3 : Devis sur-mesure --}}
                    <div class="col-lg-4">
                        <div class="ca">
                            <h6>Créer un devis sur-mesure</h6>

                            <form id="devisForm">
                                <label class="form-label">Produit</label>
                                <select class="form-select mb-2" id="devisProduct">
                                    @forelse($produitsBoutique as $prod)
                                        <option value="{{ $prod->id }}"
                                                data-name="{{ $prod->nom }}"
                                                @selected($activeProduct && $activeProduct->id === $prod->id)>
                                            {{ $prod->nom }}
                                        </option>
                                    @empty
                                        <option value="">{{ $activeProduct?->nom ?? 'Produit de la boutique' }}</option>
                                    @endforelse
                                </select>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Quantité</label>
                                            <input type="number" min="1" class="form-control" id="devisQty" value="50">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Prix unitaire (F)</label>
                                            <input type="number" min="1" class="form-control" id="devisPrice" value="54000">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Délai (jours)</label>
                                            <input type="number" min="1" class="form-control" id="devisDelay" value="5">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="mb-3">
                                            <label class="form-label">Valable (jours)</label>
                                            <input type="number" min="1" class="form-control" id="devisValid" value="7">
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-g w-100" type="submit" @disabled(! $activeConversation)>
                                    Envoyer le devis
                                </button>
                            </form>

                            <small class="text-muted d-block mt-2">
                                Accepté par l'acheteur, il devient une commande au prix négocié.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const form = document.getElementById('vendeurChatForm');
            const convId = document.getElementById('vendeurConvId')?.value;
            if (!form || !convId) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const msgsEl = document.getElementById('vendeurMessages');
            const input = document.getElementById('vendeurInput');
            const fileInput = document.getElementById('vendeurFile');
            const filePreview = document.getElementById('vendeurFilePreview');
            const productIdInput = document.getElementById('vendeurProductId');

            let lastId = Array.from(msgsEl?.querySelectorAll('[data-message-id]') || [])
                .reduce((max, el) => Math.max(max, Number(el.dataset.messageId) || 0), 0);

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
                document.getElementById('vendeurEmptyState')?.remove();

                const bubble = document.createElement('div');
                bubble.className = `bb ${msg.direction === 'out' ? 'out' : 'in'}`;
                bubble.dataset.messageId = msg.id;

                if (msg.product) {
                    const p = document.createElement('div');
                    p.className = 'small fw-semibold mb-1';
                    p.textContent = `📦 ${msg.product.nom}`;
                    bubble.appendChild(p);
                }
                if (msg.body) {
                    const b = document.createElement('div');
                    b.style.whiteSpace = 'pre-line';
                    b.textContent = msg.body;
                    bubble.appendChild(b);
                }
                if (msg.attachment_url) {
                    const aWrap = document.createElement('div');
                    aWrap.className = 'mt-1 small';
                    const a = document.createElement('a');
                    a.href = msg.attachment_url;
                    a.target = '_blank';
                    a.rel = 'noopener';
                    a.textContent = `📎 ${msg.attachment_name || 'Pièce jointe'}`;
                    aWrap.appendChild(a);
                    bubble.appendChild(aWrap);
                }
                const t = document.createElement('div');
                t.className = 'small opacity-75 mt-1';
                t.style.fontSize = '.7rem';
                t.textContent = msg.created_at || '';
                bubble.appendChild(t);

                msgsEl.appendChild(bubble);
                msgsEl.scrollTop = msgsEl.scrollHeight;
                lastId = Math.max(lastId, Number(msg.id) || 0);
            }

            async function sendPayload(bodyText) {
                const fd = new FormData(form);
                if (bodyText !== undefined) {
                    fd.set('body', bodyText);
                }
                const res = await fetch(@json(route('vendeur.devis.messages.store')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: fd,
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.message) appendMessage(data.message);
            }

            if (msgsEl) msgsEl.scrollTop = msgsEl.scrollHeight;

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const hasText = Boolean(input.value.trim());
                const hasFile = Boolean(fileInput.files?.length);
                if (!hasText && !hasFile) return;

                await sendPayload(input.value.trim());
                input.value = '';
                fileInput.value = '';
                if (filePreview) {
                    filePreview.textContent = '';
                    filePreview.classList.add('d-none');
                }
            });

            document.getElementById('devisForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const select = document.getElementById('devisProduct');
                const prodName = select?.selectedOptions?.[0]?.dataset?.name || select?.selectedOptions?.[0]?.textContent?.trim() || 'Produit';
                const qty = Number(document.getElementById('devisQty')?.value || 1);
                const price = Number(document.getElementById('devisPrice')?.value || 0);
                const delay = Number(document.getElementById('devisDelay')?.value || 1);
                const valid = Number(document.getElementById('devisValid')?.value || 7);
                const total = qty * price;

                if (select?.value && productIdInput) {
                    productIdInput.value = select.value;
                }

                const quoteText = [
                    `📄 Devis sur-mesure — ${prodName}`,
                    `Quantité : ${qty} · Prix unitaire : ${price.toLocaleString('fr-FR')} F CFA`,
                    `Total : ${total.toLocaleString('fr-FR')} F CFA · Délai : ${delay} j · Valable : ${valid} j`,
                ].join('\n');

                await sendPayload(quoteText);
            });

            setInterval(async () => {
                try {
                    const res = await fetch(`/vendeur/devis/${convId}/messages?after_id=${lastId}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    (data.messages || []).forEach(appendMessage);
                } catch (_) {}
            }, 4000);
        })();
    </script>
</body>
</html>