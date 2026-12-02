@props([
    'eyebrow' => '',
    'title' => '',
    'lead' => '',
    'centered' => false,
    'background' => false,
])
<section class="lp-section{{ $background ? ' lp-section-alt' : '' }}">
  <div class="container">
    <div class="lp-section-head{{ $centered ? ' center' : '' }}">
      <span class="lp-eyebrow">{{ $eyebrow }}</span>
      <h2 class="lp-title">{{ $title }}</h2>
      <p class="lp-lead">{{ $lead }}</p>
    </div>
  </div>
</section>
