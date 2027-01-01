<div class="jobmeta">
@foreach(['department','location','work_mode','employment'] as $field)
@if(!empty($d[$field]))<span>{{ $d[$field] }}</span>@endif
@endforeach
</div>
