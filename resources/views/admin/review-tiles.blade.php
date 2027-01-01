@php
  $renderStars = function (float $rating, string $prefix) {
    $out = '<div class="review-stars" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 0; $i < 5; $i++) {
      $fill = max(0, min(1, $rating - $i)) * 100;
      $id = $prefix . '-' . $i;
      $out .= '<svg viewBox="0 0 20 20" aria-hidden="true"><defs><linearGradient id="' . $id . '" x1="0" x2="1" y1="0" y2="0"><stop offset="' . $fill . '%" stop-color="#f59e0b"/><stop offset="' . $fill . '%" stop-color="#d8e1f0"/></linearGradient></defs><path d="M10 2.5l2.47 4.73 5.22.76-3.78 3.68.89 5.2L10 14.77l-4.8 2.1.89-5.2L2.31 8l5.22-.77L10 2.5Z" fill="url(#' . $id . ')"/></svg>';
    }
    return $out . '</div>';
  };
@endphp
@foreach($items as $r)
<div class="tile review-card">
<blockquote>“{{$r->summary}}”</blockquote><div class="review-foot">
@if($r->image)<img alt="" loading="lazy" style="width:42px;height:42px;border-radius:50%;object-fit:cover" src="{{$r->image}}">@endif
<div class="review-meta"><div class="review-author">{{$r->title}}</div><strong>{{$r->category}}{{$r->sample?' · Sample':''}}</strong></div>
@if($r->rating){!! $renderStars((float)$r->rating,'review'.$r->id) !!}@endif</div></div>
@endforeach
