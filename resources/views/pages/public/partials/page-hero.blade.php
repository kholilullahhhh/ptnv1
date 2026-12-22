@php
  $eyebrowStyle = $eyebrowStyle ?? 'light';
  $journey = $journey ?? [];
  $branch = $journeyBranch ?? null;
  $branchItems = is_array($branch) && isset($branch['items']) && is_array($branch['items']) ? $branch['items'] : [];
  $isTree = $journey !== [] && $branchItems !== [];

  $wavePattern = [75, 52, 78, 52];
  $journeyCount = count($journey);
  $journeyYs = [];
  for ($i = 0; $i < $journeyCount; $i++) {
      $journeyYs[] = $wavePattern[$i % count($wavePattern)];
  }

  $journeyPath = '';
  if ($journeyCount > 0) {
      $step = 1000 / $journeyCount;
      $points = [];
      foreach ($journeyYs as $i => $y) {
          $points[] = [round($step * ($i + 0.5), 2), $y];
      }
      $journeyPath = 'M ' . $points[0][0] . ' ' . $points[0][1];
      for ($i = 1; $i < count($points); $i++) {
          $mid = round(($points[$i - 1][0] + $points[$i][0]) / 2, 2);
          $journeyPath .= ' C ' . $mid . ' ' . $points[$i - 1][1] . ', ' . $mid . ' ' . $points[$i][1] . ', ' . $points[$i][0] . ' ' . $points[$i][1];
      }
  }

  /*
   * Downstream network setelah Koperasi:
   * KOPERASI -> DISTRIBUSI/KONSUMEN (hub) -> 4 saluran pasar.
   * Semua koordinat mengikuti viewBox 1000 x 420 agar sejajar dengan node HTML.
   */
  $hubX = 500;
  $hubY = 210;
  $branchNodeY = 350;
  $branchTopY = $branchNodeY - 23;

  $downstreamMain = '';
  $downstreamBranches = '';
  if ($isTree) {
      $lastX = round((1000 / $journeyCount) * ($journeyCount - 0.5), 2);
      $lastY = $journeyYs[$journeyCount - 1];

      $downstreamMain = 'M ' . $lastX . ' ' . $lastY
          . ' C ' . $lastX . ' ' . ($lastY + 90)
          . ', ' . $hubX . ' ' . ($hubY - 80)
          . ', ' . $hubX . ' ' . $hubY;

      $branchStep = 1000 / count($branchItems);
      $curves = [];
      foreach ($branchItems as $i => $item) {
          $targetX = round($branchStep * ($i + 0.5), 2);
          $curves[] = 'M ' . $hubX . ' ' . $hubY
              . ' C ' . $hubX . ' ' . ($hubY + 70)
              . ', ' . $targetX . ' ' . ($hubY + 55)
              . ', ' . $targetX . ' ' . $branchTopY;
      }
      $downstreamBranches = implode(' ', $curves);
  }
@endphp
<section class="lp-page-hero{{ isset($class) && $class ? ' ' . $class : '' }}{{ $journeyCount > 0 ? ' lp-page-hero--journey' : '' }}">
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

      @if($journeyCount > 0)
        <div class="lp-hero-journey{{ $isTree ? ' lp-hero-journey-tree' : '' }}">
          <svg class="lp-hero-journey-route{{ $isTree ? ' lp-hero-tree-route' : '' }}" viewBox="0 0 1000 {{ $isTree ? 420 : 150 }}" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="lpHeroJourneyGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#F5F0E8" />
                <stop offset="55%" stop-color="#e8d9c6" />
                <stop offset="100%" stop-color="#d9b99a" />
              </linearGradient>
            </defs>

            {{-- Upstream: Lahan -> Koperasi --}}
            <path class="lp-hero-journey-line" d="{{ $journeyPath }}" />
            <path class="lp-hero-journey-dots" d="{{ $journeyPath }}" />

            @if($isTree)
              {{-- Downstream: Koperasi -> Distribution hub -> 4 saluran --}}
              <path class="lp-hero-branch-line" d="{{ $downstreamMain }}" />
              <path class="lp-hero-branch-line" d="{{ $downstreamBranches }}" />
              <path class="lp-hero-branch-dots" d="{{ $downstreamMain }} {{ $downstreamBranches }}" />
            @endif
          </svg>

          <ol class="lp-hero-journey-steps" aria-label="Alur rantai pasok kopi COFTRACE">
            @foreach($journey as $stage)
              <li style="--journey-y: {{ $journeyYs[$loop->index] }}px;" @if(!empty($stage['tip'])) tabindex="0" @endif>
                <span class="lp-hero-journey-node" aria-hidden="true">
                  <i class="{{ $stage['icon'] ?? 'ri-circle-line' }}"></i>
                  <span class="lp-hero-journey-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                </span>
                <span class="lp-hero-journey-label">{{ $stage['label'] }}</span>
                @if(!empty($stage['tip']))
                  <span class="lp-hero-journey-tip" role="tooltip">
                    <strong>{{ $stage['label'] }}</strong>
                    <span>{{ $stage['tip'] }}</span>
                  </span>
                @endif
              </li>
            @endforeach
          </ol>

          @if($isTree)
            <span class="lp-hero-hub" aria-hidden="true">
              <i class="ri-node-tree"></i>
            </span>
            <span class="lp-hero-hub-label">{{ $branch['label'] ?? 'Distribusi / Konsumen' }}</span>

            <ol class="lp-hero-branch-steps" aria-label="Saluran distribusi konsumen">
              @foreach($branchItems as $stage)
                <li>
                  <span class="lp-hero-branch-node" aria-hidden="true">
                    <i class="{{ $stage['icon'] ?? 'ri-circle-line' }}"></i>
                    <span class="lp-hero-branch-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                  </span>
                  <span class="lp-hero-branch-name">{{ $stage['label'] }}</span>
                  @if(!empty($stage['description']))
                    <span class="lp-hero-branch-desc">{{ $stage['description'] }}</span>
                  @endif
                </li>
              @endforeach
            </ol>
          @endif
        </div>
      @endif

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
