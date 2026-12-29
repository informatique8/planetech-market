@php $moyenne = $b->avis->avg('note'); $m = round($moyenne * 2) / 2; @endphp
<span style="color:#f5a623">
    @for ($i = 1; $i <= 5; $i++)
        <i class="bi {{ $m >= $i ? 'bi-star-fill' : ($m >= $i - 0.5 ? 'bi-star-half' : 'bi-star') }}"></i>
    @endfor
</span>
{{ $moyenne ? number_format($moyenne, 1) . ' (' . $b->avis->count() . ' avis)' : 'Aucun avis' }}
