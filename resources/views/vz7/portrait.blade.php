@if(!empty($d['photo']))
<img class="photo" loading="lazy" src="{{ $d['photo'] }}" alt="{{ $d['name'] }}">
@else
<span class="photo placeholder">{{ mb_strtoupper(mb_substr($d['name'],0,1)) }}</span>
@endif
