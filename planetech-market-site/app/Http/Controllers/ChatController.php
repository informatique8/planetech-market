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
    // côté site, seul un acheteur connecté arrive ici
    private function acheteurId(): int
    {
        return (int) auth('acheteur')->id();
    }

    public function index(Request $request): View
    {
        $moi = $this->acheteurId();

        $produit = $request->filled('produit')
            ? Product::with('boutique')->find($request->integer('produit'))
            : null;

        // la boutique vient du produit, ou du menu « Démarrer avec une boutique »
        $boutique = $produit
            ? $produit->boutique
            : Boutique::where('statut', 'actif')->find($request->integer('boutique'));

        if ($boutique) {
            $conv = Conversation::firstOrCreate(
                ['acheteur_id' => $moi, 'boutique_id' => $boutique->id],
                ['product_id' => $produit?->id]
            );
            if ($produit) {
                $conv->update(['product_id' => $produit->id]);
            }
        }

        $conversations = Conversation::where('acheteur_id', $moi)
            ->with(['boutique', 'product', 'lastMessage'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->whereNull('acheteur_id')->whereNull('read_at')])
            ->orderByDesc('last_message_at')->orderByDesc('id')
            ->get();

        $active = $conversations->firstWhere('id', isset($conv) ? $conv->id : $request->integer('conversation'))
            ?? $conversations->first();

        $messages = collect();
        if ($active) {
            $this->marquerLus($active);
            $messages = $active->messages()->with('product')->orderBy('id')->get();
        }

        return view('chat', [
            'conversations' => $conversations,
            'activeConversation' => $active,
            'messages' => $messages,
            'produit' => $produit ?? $active?->product,
            'boutiquesDisponibles' => Boutique::where('statut', 'actif')->orderBy('nom')->get(['id', 'nom', 'commune', 'logo']),
        ]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $this->autoriser($conversation);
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
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
            'boutique_id' => ['nullable', 'integer', 'exists:boutiques,id'],
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx'],
        ]);

        if (blank($data['body'] ?? null) && ! $request->hasFile('attachment')) {
            return response()->json(['message' => 'Veuillez saisir un message ou joindre un fichier.'], 422);
        }

        $moi = $this->acheteurId();
        $produit = empty($data['product_id']) ? null : Product::with('boutique')->find($data['product_id']);

        if (! empty($data['conversation_id'])) {
            $conv = Conversation::findOrFail($data['conversation_id']);
            $this->autoriser($conv);
        } else {
            $boutiqueId = $data['boutique_id'] ?? $produit?->boutique?->id;
            abort_unless($boutiqueId, 422, 'Boutique introuvable.');
            $conv = Conversation::firstOrCreate(['acheteur_id' => $moi, 'boutique_id' => $boutiqueId]);
        }

        $message = DB::transaction(function () use ($request, $data, $conv, $produit, $moi) {
            $fichier = $request->file('attachment');

            $message = Message::create([
                'conversation_id' => $conv->id,
                'acheteur_id' => $moi,
                'product_id' => $produit?->id,
                'body' => $data['body'] ?? null,
                'attachment_path' => $fichier?->store("chat/{$conv->id}", 'public'),
                'attachment_name' => $fichier?->getClientOriginalName(),
            ]);
            $conv->update(['last_message_at' => now()] + ($produit ? ['product_id' => $produit->id] : []));

            return $message;
        });

        return response()->json(['conversation_id' => $conv->id, 'message' => $this->formater($message)], 201);
    }

    private function autoriser(Conversation $conversation): void
    {
        abort_unless((int) $conversation->acheteur_id === $this->acheteurId(), 403);
    }

    // messages du vendeur = ceux sans acheteur_id
    private function marquerLus(Conversation $conversation): void
    {
        $conversation->messages()->whereNull('acheteur_id')->whereNull('read_at')->update(['read_at' => now()]);
    }

    private function formater(Message $m): array
    {
        return [
            'id' => $m->id,
            'conversation_id' => $m->conversation_id,
            'direction' => $m->acheteur_id ? 'out' : 'in',
            'body' => $m->body,
            'attachment_url' => $m->attachment_path ? ($m->acheteur_id ? asset('storage/' . $m->attachment_path) : Boutique::fichier($m->attachment_path)) : null,
            'attachment_name' => $m->attachment_name,
            'product' => $m->product ? [
                'id' => $m->product->id,
                'nom' => $m->product->nom,
                'url' => url('/produit-' . $m->product->id),
            ] : null,
            'created_at' => $m->created_at?->format('H:i'),
        ];
    }
}