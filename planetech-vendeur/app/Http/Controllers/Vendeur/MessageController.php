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
        $conversations = Conversation::whereIn('boutique_id', $this->boutiques($request))
            ->whereNotNull('acheteur_id')
            ->with(['client', 'boutique', 'product', 'lastMessage'])
            // non lus = messages des acheteurs pas encore ouverts
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNotNull('acheteur_id')->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $active = $conversations->firstWhere('id', $request->integer('conversation')) ?? $conversations->first();

        $messages = collect();
        if ($active) {
            $this->marquerLus($active);
            $messages = $active->messages()->with('product')->orderBy('id')->get();
        }

        return view('vendeur.devis', [
            'conversations' => $conversations,
            'activeConversation' => $active,
            'messages' => $messages,
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->autoriser($request, $conversation);
        $this->marquerLus($conversation);

        $messages = $conversation->messages()->with('product')
            ->where('id', '>', $request->integer('after_id'))
            ->orderBy('id')->get()
            ->map(fn (Message $m) => $this->formater($m));

        return response()->json(['conversation_id' => $conversation->id, 'messages' => $messages]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'conversation_id' => ['required', 'integer', 'exists:conversations,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        if (blank($data['body'] ?? null) && ! $request->hasFile('attachment')) {
            return response()->json(['message' => 'Veuillez saisir un message ou joindre un fichier.'], 422);
        }

        $conversation = Conversation::findOrFail($data['conversation_id']);
        $this->autoriser($request, $conversation);

        // un vendeur ne peut joindre que ses propres produits
        $produitId = empty($data['product_id'])
            ? $conversation->product_id
            : Product::where('user_id', $request->user()->id)->whereKey($data['product_id'])->value('id');

        $message = DB::transaction(function () use ($request, $data, $conversation, $produitId) {
            $fichier = $request->file('attachment');

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $request->user()->id,
                'product_id' => $produitId,
                'body' => $data['body'] ?? null,
                'attachment_path' => $fichier?->store("chat/{$conversation->id}", 'public'),
                'attachment_name' => $fichier?->getClientOriginalName(),
            ]);
            $conversation->update(['last_message_at' => now()]);

            return $message;
        });

        return response()->json(['conversation_id' => $conversation->id, 'message' => $this->formater($message)], 201);
    }

    private function boutiques(Request $request)
    {
        return Boutique::where('user_id', $request->user()->id)->pluck('id');
    }

    private function autoriser(Request $request, Conversation $conversation): void
    {
        abort_unless($this->boutiques($request)->contains($conversation->boutique_id), 403);
    }

    private function marquerLus(Conversation $conversation): void
    {
        $conversation->messages()->whereNotNull('acheteur_id')->whereNull('read_at')->update(['read_at' => now()]);
    }

    private function formater(Message $m): array
    {
        // la pièce jointe est stockée dans le projet de celui qui l'a envoyée
        $base = $m->acheteur_id ? 'http://127.0.0.1:8000' : 'http://127.0.0.1:8012';

        return [
            'id' => $m->id,
            'conversation_id' => $m->conversation_id,
            'direction' => $m->acheteur_id ? 'in' : 'out',
            'body' => $m->body,
            'attachment_url' => $m->attachment_path ? "$base/storage/{$m->attachment_path}" : null,
            'attachment_name' => $m->attachment_name,
            'product' => $m->product ? [
                'id' => $m->product->id,
                'nom' => $m->product->nom,
                'url' => 'http://127.0.0.1:8000/produit-' . $m->product->id,
            ] : null,
            'created_at' => $m->created_at?->format('H:i'),
        ];
    }
}