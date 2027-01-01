<div class="pickerLine"><button type="button" data-pick="{{$field}}">Choose from library</button><img hidden alt="Selected image"></div>
@push('media')
<dialog id="mediaPicker" aria-label="Choose image" data-filter-grid>
<div class="row"><h2>Choose image</h2><button type="button" data-close>Close ×</button></div>
<div class="mediaTools"><input type="search" placeholder="Search images" aria-label="Search images"><a href="/admin/media" target="_blank">Upload ↗</a><button type="button" data-reload>Refresh</button></div>
<div class="mediaGrid"></div></dialog>
@endpush
