@php
  $eyebrowStyle = $eyebrowStyle ?? 'light';
@endphp
<section class="lp-page-hero{{ isset($class) && $class ? ' ' . $class : '' }}">
  @if(isset($image) && $image)
    <div class="lp-page-hero-bg" role="img" aria-label="{{ $imageAlt ?? $title }}" style="background-image: url('{{ $image }}');"></div>
  @else
    <div class="lp-page-hero-bg lp-page-hero-bg-gradient" aria-hidden="true"></div>
  @endif
  <div class="lp-page-hero-overlay"></div>
  <div class="container">
    <div class="lp-page-hero-content">
      <span class="lp-eyebrow lp-eyebrow-{{ $eyebrowStyle }}"><i class="{{ $eyebrowIcon }}" aria-hidden="true"></i> {{ $eyebrow }}</span>
      <h1 class="lp-page-hero-title">{{ $title }}</h1>
      <p class="lp-page-hero-lead">{{ $lead }}</p>
      @if(isset($meta) && is_array($meta) && $meta !== [])
        <ul class="lp-page-hero-meta">
          @foreach($meta as $metaItem)
            <li><span>{{ $metaItem['label'] }}</span><strong>{{ $metaItem['value'] }}</strong></li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</section>
