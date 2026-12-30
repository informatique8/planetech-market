<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $boutiqueIds = Boutique::where('user_id', $user->id)->pluck('id');

        $conversations = Conversation::whereIn('boutique_id', $boutiqueIds)
            ->with(['client', 'boutique', 'product', 'lastMessage'])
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
        if (! $activeConversation) {
            $activeConversation = $conversations->first();
        }

        $messages = collect();
        if ($activeConversation) {
            $this->authorizeOwner($activeConversation, $boutiqueIds);

            Message::where('conversation_id', $activeConversation->id)
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $messages = $activeConversation->messages()
                ->with(['sender', 'product'])
                ->orderBy('id')
                ->get();
        }

        return view('vendeur.devis', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'messages' => $messages,
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        $boutiqueIds = Boutique::where('user_id', $user->id)->pluck('id');
        $this->authorizeOwner($conversation, $boutiqueIds);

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
        $boutiqueIds = Boutique::where('user_id', $user->id)->pluck('id');

        $validated = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        if (blank($validated['body'] ?? null) && ! $request->hasFile('attachment')) {
            return response()->json([
                'message' => 'Veuillez saisir un message ou joindre un fichier.',
            ], 422);
        }

        $conversation = Conversation::findOrFail($validated['conversation_id']);
        $this->authorizeOwner($conversation, $boutiqueIds);

        $product = ! empty($validated['product_id'])
            ? Product::find($validated['product_id'])
            : $conversation->product;

        $message = DB::transaction(function () use ($request, $validated, $user, $conversation, $product) {
            $attachmentPath = null;
            $attachmentName = null;

            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentName = $file->getClientOriginalName();
                $attachmentPath = $file->store("chat/{$conversation->id}", 'public');
            }

            $msg = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'product_id' => $product?->id,
                'body' => $validated['body'] ?? null,
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
            ]);

            $conversation->update(['last_message_at' => $msg->created_at ?? now()]);

            return $msg->load(['sender', 'product']);
        });

        return response()->json([
            'conversation_id' => $conversation->id,
            'message' => $this->formatMessage($message, $user->id),
        ], 201);
    }

    private function authorizeOwner(Conversation $conversation, $boutiqueIds): void
    {
        abort_unless($boutiqueIds->contains($conversation->boutique_id), 403);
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
            'attachment_url' => $message->attachment_path
                ? 'http://127.0.0.1:8000/storage/' . $message->attachment_path
                : null,
            'attachment_name' => $message->attachment_name,
            'product' => $message->product ? [
                'id' => $message->product->id,
                'nom' => $message->product->nom,
                'url' => 'http://127.0.0.1:8000/produit-' . $message->product->id,
            ] : null,
            'created_at' => $message->created_at?->format('H:i'),
            'read_at' => $message->read_at?->toIso8601String(),
        ];
    }
}