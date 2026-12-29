<style>
    #fenetreAvis { border:0; border-radius:16px; padding:1.5rem; width:min(460px, 92vw) }
    #fenetreAvis::backdrop { background:rgba(0,0,0,.5) }
    .notes { display:inline-flex; flex-direction:row-reverse; font-size:2.2rem }
    .notes input { position:absolute; opacity:0 }
    .notes label { color:#ccc; cursor:pointer; padding:0 2px }
    .notes input:checked ~ label, .notes label:hover, .notes label:hover ~ label { color:#f5a623 }
    .notes input:focus-visible + label { outline:2px solid }
</style>

<dialog id="fenetreAvis">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold mb-0">Donnez votre avis</h5>
        <button type="button" class="btn-close" aria-label="Fermer" onclick="this.closest('dialog').close()"></button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('boutique.avis', $boutique) }}">
        @csrf
        <div class="text-center">
            <div class="notes">
                @for ($i = 5; $i >= 1; $i--)
                    <input type="radio" name="note" id="n{{ $i }}" value="{{ $i }}" @checked(old('note') == $i) required>
                    <label for="n{{ $i }}" title="{{ $i }} sur 5">★</label>
                @endfor
            </div>
        </div>
        <input name="nom" value="{{ old('nom') }}" class="form-control mb-2" maxlength="60" placeholder="Votre nom (facultatif)">
        <textarea name="commentaire" class="form-control mb-3" maxlength="500" placeholder="Votre commentaire (facultatif)">{{ old('commentaire') }}</textarea>
        <button class="btn btn-or w-100">Publier mon avis</button>
    </form>
</dialog>

@if ($errors->any())
    <script>document.getElementById('fenetreAvis').showModal();</script>
@endif
