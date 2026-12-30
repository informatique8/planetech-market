<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $produit = null;
        if ($request->filled('produit')) {
            $produit = Product::with('boutique')->find($request->integer('produit'));
        }

        $conversations = $this->conversationsQuery($user->id)
            ->with([
                'boutique',
                'client',
                'product',
                'lastMessage',
            ])
            ->withCount([
                'messages as unread_count' => fn ($q) => $q
                    ->where('sender_id', '!=', $user->id)
                    ->whereNull('read_at'),
            ])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $activeConversation = null;

        if ($request->filled('conversation')) {
            $activeConversation = $conversations->firstWhere('id', $request->integer('conversation'));
        }

        if (! $activeConversation && $produit && $produit->boutique_id) {
            $activeConversation = $conversations->firstWhere('boutique_id', $produit->boutique_id);

            if (! $activeConversation) {
                $activeConversation = Conversation::create([
                    'client_id' => $user->id,
                    'boutique_id' => $produit->boutique_id,
                    'product_id' => $produit->id,
                ]);
                $activeConversation->load(['boutique', 'client', 'product', 'lastMessage']);
                $activeConversation->unread_count = 0;
                $conversations->prepend($activeConversation);
            } elseif ($produit->id && $activeConversation->product_id !== $produit->id) {
                $activeConversation->update(['product_id' => $produit->id]);
                $activeConversation->setRelation('product', $produit);
            }
        }

        if (! $activeConversation) {
            $activeConversation = $conversations->first();
        }

        $messages = collect();
        if ($activeConversation) {
            $this->authorizeParticipant($activeConversation, $user->id);

            Message::where('conversation_id', $activeConversation->id)
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $messages = $activeConversation->messages()
                ->with(['sender', 'product'])
                ->orderBy('id')
                ->get();
        }

        $boutiquesDisponibles = Boutique::where('statut', 'actif')
            ->orderBy('nom')
            ->get(['id', 'nom', 'commune', 'logo']);

        return view('chat', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'messages' => $messages,
            'produit' => $produit ?? $activeConversation?->product,
            'boutiquesDisponibles' => $boutiquesDisponibles,
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $this->authorizeParticipant($conversation, $user->id);

        $afterId = $request->integer('after_id', 0);

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()
            ->with(['sender', 'product'])
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->orderBy('id')
            ->get()
            ->map(fn (Message $m) => $this->formatMessage($m, $user->id));

        return response()->json([
            'conversation_id' => $conversation->id,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
            'boutique_id' => ['nullable', 'integer', 'exists:boutiques,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        if (blank($validated['body'] ?? null) && ! $request->hasFile('attachment')) {
            return response()->json([
                'message' => 'Veuillez saisir un message ou joindre un fichier.',
            ], 422);
        }

        $product = ! empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : null;

        $conversation = DB::transaction(function () use ($request, $validated, $user, $product) {
            if (! empty($validated['conversation_id'])) {
                $conv = Conversation::findOrFail($validated['conversation_id']);
                $this->authorizeParticipant($conv, $user->id);
            } else {
                $boutiqueId = $validated['boutique_id'] ?? $product?->boutique_id;
                abort_unless($boutiqueId, 422, 'Boutique introuvable pour cette conversation.');

                $conv = Conversation::firstOrCreate(
                    [
                        'client_id' => $user->id,
                        'boutique_id' => $boutiqueId,
                    ],
                    [
                        'product_id' => $product?->id,
                    ]
                );
            }

            if ($product && $conv->product_id !== $product->id) {
                $conv->update(['product_id' => $product->id]);
            }

            $attachmentPath = null;
            $attachmentName = null;

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentName = $file->getClientOriginalName();
                $attachmentPath = $file->store("chat/{$conv->id}", 'public');
            }

            $message = Message::create([
                'conversation_id' => $conv->id,
                'sender_id' => $user->id,
                'product_id' => $product?->id,
                'body' => $validated['body'] ?? null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
            ]);

            $conv->update(['last_message_at' => $message->created_at ?? now()]);

            return [$conv, $message->load(['sender', 'product'])];
        });

        [$conv, $message] = $conversation;

        return response()->json([
            'conversation_id' => $conv->id,
            'message' => $this->formatMessage($message, $user->id),
        ], 201);
    }

    private function conversationsQuery(int $userId)
    {
        $boutiqueIds = Boutique::where('user_id', $userId)->pluck('id');

        return Conversation::where(function ($q) use ($userId, $boutiqueIds) {
            $q->where('client_id', $userId);
            if ($boutiqueIds->isNotEmpty()) {
                $q->orWhereIn('boutique_id', $boutiqueIds);
            }
        });
    }

    private function authorizeParticipant(Conversation $conversation, int $userId): void
    {
        $isClient = (int) $conversation->client_id === $userId;
        $isOwner = $conversation->boutique && (int) $conversation->boutique->user_id === $userId;

        abort_unless($isClient || $isOwner, 403);
    }

    private function formatMessage(Message $message, int $currentUserId): array
    {
        return [
            'id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'sender_id' => $message->sender_id,
            'direction' => (int) $message->sender_id === $currentUserId ? 'out' : 'in',
            'sender_name' => $message->sender?->name ?? 'Utilisateur',
            'body' => $message->body,
            'attachment_url' => $message->attachment_path ? asset('storage/' . $message->attachment_path) : null,
            'attachment_name' => $message->attachment_name,
            'product' => $message->product ? [
                'id' => $message->product->id,
                'nom' => $message->product->nom,
                'url' => url('/produit-' . $message->product->id),
            ] : null,
            'created_at' => $message->created_at?->format('H:i'),
            'read_at' => $message->read_at?->toIso8601String(),
        ];
    }
}