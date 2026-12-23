@php
  $compact = $compact ?? false;
  $mini = $mini ?? false;
  $headEyebrow = $headEyebrow ?? null;
  $headTitle = $headTitle ?? 'Rantai Pasok Produk';
  $headDescription = $headDescription ?? null;
  $lot = $product->lot ?? null;
  $processing = $product->processing ?? null;
  $sourceLot = $processing?->sourceLot ?? null;
  $originLand = $lot?->originLand ?? $sourceLot?->originLand ?? null;
  $farmer = $originLand?->farmer ?? $sourceLot?->owner ?? $lot?->owner ?? null;
  $farmerProfile = $farmer?->farmerProfile ?? null;
  $group = $farmerProfile?->group ?? null;
  $intake = $product->cooperativeIntake ?? null;
  $cooperative = $intake?->cooperative ?? $processing?->cooperative;
  $warehouseLocation = $intake?->location ?? $processing?->location;
  $hasChain = $lot || $processing || $intake;

  $steps = [
      [
          'step' => '01',
          'label' => 'Lahan',
          'icon' => 'ri-map-pin-line',
          'value' => $originLand?->name ?? $originLand?->land_code ?? '-',
          'meta' => [$originLand?->address],
          'status' => $originLand?->status_label,
          'side' => 'top',
      ],
      [
          'step' => '02',
          'label' => 'Petani',
          'icon' => 'ri-user-line',
          'value' => $farmer?->name ?? '-',
          'meta' => [$originLand?->altitude_label],
          'status' => null,
          'side' => 'bottom',
      ],
      [
          'step' => '03',
          'label' => 'Kelompok',
          'icon' => 'ri-team-line',
          'value' => $group?->name ?? '-',
          'meta' => [$group?->locationLabel(), $group?->address],
          'status' => null,
          'side' => 'top',
      ],
      [
          'step' => '04',
          'label' => 'Prosesor',
          'icon' => 'ri-flask-line',
          'value' => $processing?->processor?->name ?? '-',
          'meta' => [$processing ? collect([
              $processing->process_type_label,
              $processing->method ? ucfirst(str_replace('-', ' ', (string) $processing->method)) : null,
          ])->filter()->implode(' · ') : null],
          'status' => $processing?->status_label,
          'side' => 'bottom',
      ],
      [
          'step' => '05',
          'label' => 'Gudang Koperasi',
          'icon' => 'ri-store-3-line',
          'value' => $cooperative?->name ?? $warehouseLocation ?? '-',
          'meta' => [$warehouseLocation, $intake?->received_at?->format('d M Y')],
          'status' => $intake ? 'Diterima' : null,
          'side' => 'top',
      ],
  ];

  $latestInspection = $lot?->inspections?->sortByDesc('inspected_at')->first();
  $gradeName = $lot?->grade?->name
      ?? $processing?->qcGrade?->name
      ?? $latestInspection?->grade?->name;

  $summaryItems = array_values(array_filter([
      $lot?->code ? ['icon' => 'ri-archive-2-line', 'label' => 'Lot Hasil Olahan', 'short' => 'Lot', 'value' => $lot->code] : null,
      $processing?->code ? ['icon' => 'ri-flask-line', 'label' => 'Kode Proses', 'short' => 'Proses', 'value' => $processing->code] : null,
      $processing?->qc_score !== null ? ['icon' => 'ri-shield-check-line', 'label' => 'Skor QC', 'short' => 'QC', 'value' => number_format((float) $processing->qc_score, 2) . ($processing->qcGrade?->code ? ' (' . $processing->qcGrade->code . ')' : '')] : null,
      $gradeName ? ['icon' => 'ri-award-line', 'label' => 'Grade Kualitas', 'short' => 'Mutu', 'value' => $gradeName] : null,
      $intake?->code ? ['icon' => 'ri-inbox-archive-line', 'label' => 'Nomor Penerimaan Gudang', 'short' => 'Penerimaan', 'value' => $intake->code] : null,
  ]));

  $metaFilter = fn ($value) => filled($value) && $value !== '-';
  $uid = 'scj' . substr(md5((string) $product->id), 0, 6);
  $routePath = 'M 100 208 C 170 208, 230 312, 300 312 C 370 312, 430 208, 500 208 C 570 208, 630 312, 700 312 C 770 312, 830 208, 900 208';

  // Mini journey: lima milestone dalam satu jalur horizontal bergelombang.
  $miniYs = [45, 30, 48, 30, 45];
  $miniPath = 'M 100 ' . $miniYs[0];
  for ($i = 1; $i < count($miniYs); $i++) {
      $x = 100 + $i * 200;
      $mid = $x - 100;
      $miniPath .= ' C ' . $mid . ' ' . $miniYs[$i - 1] . ', ' . $mid . ' ' . $miniYs[$i] . ', ' . $x . ' ' . $miniYs[$i];
  }

  // Ikon Lucide untuk mini journey (inline agar tidak menambah dependency).
  $miniIcons = [
      '01' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>',
      '02' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
      '03' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
      '04' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 2v6a2 2 0 0 0 .245.96l5.51 10.08A2 2 0 0 1 18 22H6a2 2 0 0 1-1.755-2.96l5.51-10.08A2 2 0 0 0 10 8V2"/><path d="M6.453 15h11.094"/><path d="M8.5 2h7"/></svg>',
      '05' => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><path d="M10 22v-6h4v6"/></svg>',
  ];

  // Status milestone dihitung dari ketersediaan data nyata produk ini.
  $miniPresence = [
      filled($originLand?->name) || filled($originLand?->land_code) || filled($originLand?->address),
      filled($farmer?->name),
      filled($group?->name),
      filled($processing?->processor?->name) || filled($processing?->code),
      filled($cooperative?->name) || filled($warehouseLocation) || $intake !== null,
  ];
  $miniActiveIndex = -1;
  foreach ($miniPresence as $i => $present) {
      if ($present) {
          $miniActiveIndex = $i;
      }
  }
  $miniSteps = [];
  foreach ($steps as $i => $step) {
      if (! $miniPresence[$i]) {
          $step['state'] = 'pending';
      } elseif ($i === $miniActiveIndex) {
          $step['state'] = 'active';
      } else {
          $step['state'] = 'completed';
      }
      $step['display_value'] = $metaFilter($step['value']) ? $step['value'] : 'Informasi belum tersedia';
      $miniSteps[] = $step;
  }
@endphp

@if ($hasChain || $mini)
  @once
  <style>
    .supply-chain-journey {
      --scj-forest: #183D2B;
      --scj-forest-2: #24543d;
      --scj-coffee: #6F4E37;
      --scj-cream: #F5F0E8;
      --scj-bg: #FAF9F6;
      --scj-muted: #6b7a71;
      --scj-line: rgba(24, 61, 43, .14);
      position: relative;
      overflow: hidden;
      padding: clamp(1.1rem, 2.4vw, 2rem);
      border: 1px solid var(--scj-line);
      border-radius: 20px;
      background: linear-gradient(180deg, var(--scj-bg) 0%, #fff 52%, var(--scj-bg) 100%);
      margin-bottom: 1.5rem;
    }
    .supply-chain-journey *,
    .supply-chain-journey *::before,
    .supply-chain-journey *::after { box-sizing: border-box; }

    .supply-chain-journey .scj-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.1rem; }
    .supply-chain-journey .scj-title { display: flex; align-items: center; gap: .5rem; margin: 0 0 .35rem; font-size: 1.05rem; font-weight: 700; color: var(--scj-forest); letter-spacing: -.01em; }
    .supply-chain-journey .scj-title i { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 8px; background: var(--scj-cream); color: var(--scj-coffee); font-size: 1rem; }
    .supply-chain-journey .scj-head-eyebrow { display: inline-block; margin-bottom: .4rem; font-size: .64rem; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--scj-coffee); }
    .supply-chain-journey .scj-subtitle { max-width: 68ch; margin: 0; font-size: .855rem; line-height: 1.5; color: var(--scj-muted); }
    .supply-chain-journey .scj-subtitle strong { color: var(--scj-forest); font-weight: 600; }
    .supply-chain-journey .scj-legend { display: inline-flex; align-items: center; gap: .4rem; padding: .35rem .65rem; border: 1px solid var(--scj-line); border-radius: 999px; background: #fff; font-size: .68rem; font-weight: 600; color: var(--scj-forest); white-space: nowrap; }
    .supply-chain-journey .scj-legend-dot { width: 8px; height: 8px; border-radius: 50%; background: linear-gradient(135deg, var(--scj-forest), var(--scj-coffee)); box-shadow: 0 0 0 3px rgba(24, 61, 43, .08); }

    /* ============ Desktop / tablet: horizontal map journey ============ */
    .supply-chain-journey .scj-stage { position: relative; height: 540px; }
    .supply-chain-journey .scj-route { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; pointer-events: none; }
    .supply-chain-journey .scj-route-base { stroke-width: 3.5; stroke-linecap: round; vector-effect: non-scaling-stroke; }
    .supply-chain-journey .scj-route-shadow { stroke: rgba(24, 61, 43, .07); stroke-width: 11; stroke-linecap: round; vector-effect: non-scaling-stroke; }
    .supply-chain-journey .scj-route-dots { stroke: #fdfbf7; stroke-width: 4.5; stroke-linecap: round; stroke-dasharray: .1 17; vector-effect: non-scaling-stroke; animation: scj-flow 3.2s linear infinite; }
    @keyframes scj-flow { to { stroke-dashoffset: -51; } }

    .supply-chain-journey .scj-milestones { position: absolute; inset: 0; display: flex; margin: 0; padding: 0; list-style: none; }
    .supply-chain-journey .scj-milestone { position: relative; flex: 1 1 20%; height: 100%; }
    .supply-chain-journey .scj-node {
      position: absolute; left: 50%; top: var(--scj-y); z-index: 3;
      display: flex; align-items: center; justify-content: center;
      width: 52px; height: 52px; transform: translate(-50%, -50%);
      border: 2px solid var(--scj-forest); border-radius: 50%;
      background: #fff; color: var(--scj-forest); font-size: 1.3rem;
      box-shadow: 0 0 0 6px rgba(24, 61, 43, .07), 0 10px 20px rgba(24, 61, 43, .12);
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .supply-chain-journey .scj-node-index {
      position: absolute; top: -7px; right: -11px;
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 23px; height: 23px; padding: 0 5px;
      border-radius: 999px; background: var(--scj-forest); color: #fff;
      font-size: .62rem; font-weight: 700; letter-spacing: .02em;
      box-shadow: 0 2px 6px rgba(24, 61, 43, .28);
    }
    .supply-chain-journey .scj-milestone:last-child .scj-node {
      border-color: var(--scj-coffee); color: var(--scj-coffee);
      box-shadow: 0 0 0 8px rgba(111, 78, 55, .08), 0 0 28px rgba(111, 78, 55, .32), 0 10px 22px rgba(111, 78, 55, .16);
    }
    .supply-chain-journey .scj-milestone:last-child .scj-node-index { background: var(--scj-coffee); }

    .supply-chain-journey .scj-connector { position: absolute; left: 50%; width: 1px; transform: translateX(-50%); background: linear-gradient(180deg, rgba(24, 61, 43, .45), rgba(24, 61, 43, .05)); }
    .supply-chain-journey .scj-connector--top { bottom: calc(100% - var(--scj-y) + 8px); height: 26px; background: linear-gradient(0deg, rgba(24, 61, 43, .45), rgba(24, 61, 43, .05)); }
    .supply-chain-journey .scj-connector--bottom { top: calc(var(--scj-y) + 8px); height: 26px; }

    .supply-chain-journey .scj-card {
      position: absolute; left: 50%; z-index: 2;
      width: min(210px, calc(100% - 10px));
      transform: translateX(-50%);
      padding: .8rem .85rem;
      border: 1px solid var(--scj-line); border-radius: 14px;
      background: #fff;
      box-shadow: 0 10px 24px rgba(24, 61, 43, .07);
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .supply-chain-journey .scj-card--top { bottom: calc(100% - var(--scj-y) + 34px); }
    .supply-chain-journey .scj-card--bottom { top: calc(var(--scj-y) + 34px); }
    .supply-chain-journey .scj-card-label { display: flex; align-items: center; gap: .4rem; margin-bottom: .3rem; font-size: .62rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; color: var(--scj-muted); }
    .supply-chain-journey .scj-card-label::before { content: ""; width: 14px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, var(--scj-forest), var(--scj-coffee)); }
    .supply-chain-journey .scj-card-title { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; margin: 0 0 .3rem; font-size: .88rem; font-weight: 700; line-height: 1.35; color: var(--scj-forest); }
    .supply-chain-journey .scj-card-meta { display: flex; align-items: flex-start; gap: .35rem; margin: .12rem 0 0; font-size: .7rem; line-height: 1.4; color: var(--scj-muted); }
    .supply-chain-journey .scj-card-meta::before { content: ""; flex: 0 0 auto; width: 4px; height: 4px; margin-top: .38rem; border-radius: 50%; background: rgba(111, 78, 55, .55); }
    .supply-chain-journey .scj-card-meta span { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .supply-chain-journey .scj-card-status { display: inline-flex; align-items: center; gap: .3rem; margin-top: .45rem; padding: .16rem .5rem; border-radius: 999px; background: var(--scj-cream); color: var(--scj-forest); font-size: .62rem; font-weight: 600; }
    .supply-chain-journey .scj-status-dot { width: 5px; height: 5px; border-radius: 50%; background: var(--scj-forest); }

    @media (hover: hover) {
      .supply-chain-journey .scj-milestone:hover .scj-card { transform: translateX(-50%) translateY(-4px); border-color: rgba(24, 61, 43, .3); box-shadow: 0 16px 34px rgba(24, 61, 43, .12); }
      .supply-chain-journey .scj-milestone:hover .scj-node { transform: translate(-50%, -50%) scale(1.06); box-shadow: 0 0 0 8px rgba(24, 61, 43, .09), 0 12px 24px rgba(24, 61, 43, .16); }
    }

    /* ============ Metadata summary ============ */
    .supply-chain-journey .scj-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: .6rem; margin-top: 1.4rem; padding-top: 1.2rem; border-top: 1px dashed var(--scj-line); }
    .supply-chain-journey .scj-summary-item { display: flex; align-items: center; gap: .6rem; padding: .55rem .65rem; border: 1px solid var(--scj-line); border-radius: 10px; background: #fff; }
    .supply-chain-journey .scj-summary-icon { display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto; width: 30px; height: 30px; border-radius: 8px; background: var(--scj-cream); color: var(--scj-coffee); font-size: .95rem; }
    .supply-chain-journey .scj-summary-label { display: block; font-size: .6rem; font-weight: 700; letter-spacing: .09em; text-transform: uppercase; color: var(--scj-muted); }
    .supply-chain-journey .scj-summary-value { display: block; font-size: .78rem; font-weight: 600; color: var(--scj-forest); line-height: 1.3; overflow-wrap: anywhere; }

    /* ============ Mobile: vertical map journey ============ */
    .supply-chain-journey .scj-mobile { display: none; }
    .supply-chain-journey .scj-m-rail { position: absolute; left: 0; top: 6px; width: 44px; height: calc(100% - 12px); pointer-events: none; }
    .supply-chain-journey .scj-m-rail path { stroke-width: 2.5; fill: none; stroke-linecap: round; vector-effect: non-scaling-stroke; }
    .supply-chain-journey .scj-m-rail-dots { stroke: rgba(255, 255, 255, .85); stroke-width: 3; stroke-dasharray: .1 13; animation: scj-flow 3.6s linear infinite; }
    .supply-chain-journey .scj-m-item { position: relative; display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: .7rem; align-items: start; padding-bottom: 1rem; }
    .supply-chain-journey .scj-m-item:last-child { padding-bottom: 0; }
    .supply-chain-journey .scj-m-node {
      position: relative; z-index: 2; display: flex; align-items: center; justify-content: center;
      width: 40px; height: 40px; margin: 2px auto 0;
      border: 2px solid var(--scj-forest); border-radius: 50%;
      background: #fff; color: var(--scj-forest); font-size: 1rem;
      box-shadow: 0 0 0 5px rgba(24, 61, 43, .06), 0 6px 14px rgba(24, 61, 43, .12);
    }
    .supply-chain-journey .scj-m-item:last-child .scj-m-node { border-color: var(--scj-coffee); color: var(--scj-coffee); box-shadow: 0 0 0 6px rgba(111, 78, 55, .08), 0 0 20px rgba(111, 78, 55, .28); }
    .supply-chain-journey .scj-m-index {
      position: absolute; top: -6px; right: -8px;
      display: inline-flex; align-items: center; justify-content: center;
      min-width: 20px; height: 20px; padding: 0 4px;
      border-radius: 999px; background: var(--scj-forest); color: #fff;
      font-size: .55rem; font-weight: 700;
    }
    .supply-chain-journey .scj-m-item:last-child .scj-m-index { background: var(--scj-coffee); }
    .supply-chain-journey .scj-m-card { position: relative; padding: .7rem .8rem; border: 1px solid var(--scj-line); border-radius: 12px; background: #fff; box-shadow: 0 6px 16px rgba(24, 61, 43, .06); }
    .supply-chain-journey .scj-m-card::before { content: ""; position: absolute; left: -10px; top: 20px; width: 10px; height: 1px; background: rgba(24, 61, 43, .3); }

    @media (max-width: 1199.98px) {
      .supply-chain-journey .scj-stage { height: 580px; }
      .supply-chain-journey .scj-card { padding: .7rem .75rem; }
      .supply-chain-journey .scj-card-title { font-size: .82rem; }
      .supply-chain-journey .scj-card-meta { font-size: .66rem; }
    }
    @media (max-width: 991.98px) {
      .supply-chain-journey .scj-stage { height: 620px; }
      .supply-chain-journey .scj-card { width: min(170px, calc(100% - 4px)); }
      .supply-chain-journey .scj-node { width: 46px; height: 46px; font-size: 1.15rem; }
      .supply-chain-journey .scj-card-title { -webkit-line-clamp: 2; }
    }
    @media (max-width: 767.98px) {
      .supply-chain-journey .scj-stage { display: none; }
      .supply-chain-journey .scj-mobile { position: relative; display: block; margin: 0; padding: 0 0 0 0; list-style: none; }
      .supply-chain-journey .scj-summary { margin-top: 1.1rem; }
    }
    @media (prefers-reduced-motion: reduce) {
      .supply-chain-journey .scj-route-dots,
      .supply-chain-journey .scj-m-rail-dots,
      .supply-chain-journey.scj-mini .scj-mini-dots { animation: none; }
      .supply-chain-journey .scj-card,
      .supply-chain-journey .scj-node,
      .supply-chain-journey.scj-mini .scj-mini-node,
      .supply-chain-journey.scj-mini .scj-mini-detail { transition: none; }
    }

    /* ============ Compact variant (embedded beside product detail) ============ */
    .supply-chain-journey.scj-compact { display: flex; flex-direction: column; flex: 1 1 auto; margin: 1.25rem 0 0; padding: 1rem; border-radius: 16px; }
    .supply-chain-journey.scj-compact .scj-head { margin-bottom: .8rem; }
    .supply-chain-journey.scj-compact .scj-title { font-size: .9rem; margin-bottom: .25rem; }
    .supply-chain-journey.scj-compact .scj-title i { width: 24px; height: 24px; border-radius: 6px; font-size: .85rem; }
    .supply-chain-journey.scj-compact .scj-subtitle { font-size: .74rem; line-height: 1.45; }
    .supply-chain-journey.scj-compact .scj-mobile { display: flex; flex-direction: column; justify-content: space-between; flex: 1 1 auto; padding: .15rem 0; }
    .supply-chain-journey.scj-compact .scj-m-rail { width: 38px; }
    .supply-chain-journey.scj-compact .scj-m-rail-dots { stroke: rgba(255, 255, 255, .85); stroke-width: 3; stroke-dasharray: .1 13; animation: scj-flow 3.6s linear infinite; }
    .supply-chain-journey.scj-compact .scj-m-item { grid-template-columns: 38px minmax(0, 1fr); gap: .55rem; padding-bottom: 0; }
    .supply-chain-journey.scj-compact .scj-m-node { width: 34px; height: 34px; font-size: .88rem; box-shadow: 0 0 0 4px rgba(24, 61, 43, .06), 0 5px 12px rgba(24, 61, 43, .1); }
    .supply-chain-journey.scj-compact .scj-m-index { min-width: 18px; height: 18px; font-size: .5rem; top: -5px; right: -7px; }
    .supply-chain-journey.scj-compact .scj-m-card { padding: .5rem .6rem; border-radius: 10px; }
    .supply-chain-journey.scj-compact .scj-m-card::before { top: 17px; }
    .supply-chain-journey.scj-compact .scj-card-label { font-size: .55rem; margin-bottom: .2rem; }
    .supply-chain-journey.scj-compact .scj-card-title { font-size: .78rem; margin-bottom: .18rem; }
    .supply-chain-journey.scj-compact .scj-card-meta { font-size: .64rem; }
    .supply-chain-journey.scj-compact .scj-card-status { margin-top: .3rem; font-size: .55rem; }
    .supply-chain-journey.scj-compact .scj-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .45rem; margin-top: .9rem; padding-top: .85rem; }
    .supply-chain-journey.scj-compact .scj-summary-item { padding: .4rem .5rem; gap: .45rem; border-radius: 8px; }
    .supply-chain-journey.scj-compact .scj-summary-icon { width: 26px; height: 26px; border-radius: 6px; font-size: .78rem; }
    .supply-chain-journey.scj-compact .scj-summary-label { font-size: .52rem; letter-spacing: .06em; }
    .supply-chain-journey.scj-compact .scj-summary-value { font-size: .68rem; }
    @media (max-width: 575.98px) {
      .supply-chain-journey.scj-compact .scj-summary { grid-template-columns: 1fr; }
    }

    /* ============ Mini journey (showcase produk unggulan) ============ */
    .supply-chain-journey.scj-mini { margin: 1.15rem 0 0; padding: .9rem .95rem .85rem; border: 1px solid rgba(24, 61, 43, .1); border-radius: 16px; background: linear-gradient(180deg, rgba(245, 240, 232, .72) 0%, rgba(255, 255, 255, .72) 100%); overflow: visible; }
    .supply-chain-journey.scj-mini .scj-mini-head { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-bottom: .45rem; }
    .supply-chain-journey.scj-mini .scj-mini-heading { display: flex; align-items: center; gap: .5rem; flex-wrap: wrap; min-width: 0; }
    .supply-chain-journey.scj-mini .scj-mini-title { display: inline-flex; align-items: center; gap: .4rem; font-size: .74rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--scj-forest); }
    .supply-chain-journey.scj-mini .scj-mini-title i { color: var(--scj-coffee); font-size: 1rem; }
    .supply-chain-journey.scj-mini .scj-mini-hint { display: none; font-size: .68rem; color: var(--scj-muted); }
    .supply-chain-journey.scj-mini .scj-mini-lot { max-width: 48%; overflow: hidden; padding: .2rem .6rem; border: 1px solid rgba(111, 78, 55, .16); border-radius: 999px; background: #fff; color: var(--scj-coffee); font-size: .68rem; font-weight: 700; letter-spacing: .02em; text-overflow: ellipsis; white-space: nowrap; }
    .supply-chain-journey.scj-mini .scj-mini-stage { position: relative; }
    .supply-chain-journey.scj-mini .scj-mini-route { position: absolute; left: 0; right: 0; top: 0; width: 100%; height: 92px; overflow: visible; pointer-events: none; }
    .supply-chain-journey.scj-mini .scj-mini-shadow { fill: none; stroke: rgba(24, 61, 43, .07); stroke-width: 9; stroke-linecap: round; vector-effect: non-scaling-stroke; }
    .supply-chain-journey.scj-mini .scj-mini-line { fill: none; stroke-width: 2; stroke-linecap: round; vector-effect: non-scaling-stroke; opacity: .85; }
    .supply-chain-journey.scj-mini .scj-mini-dots { fill: none; stroke: rgba(255, 255, 255, .85); stroke-width: 2.5; stroke-dasharray: .1 12; stroke-linecap: round; vector-effect: non-scaling-stroke; animation: scj-flow 3.8s linear infinite; }
    .supply-chain-journey.scj-mini .scj-mini-steps { position: relative; display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: .2rem; margin: 0; padding: 0; list-style: none; }
    .supply-chain-journey.scj-mini .scj-mini-step { position: relative; min-width: 0; padding-top: 92px; text-align: center; }
    .supply-chain-journey.scj-mini .scj-mini-node { position: absolute; left: 50%; top: var(--scj-mini-y, 45px); z-index: 2; display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; padding: 0; transform: translate(-50%, -50%); border: 1.5px solid var(--scj-forest); border-radius: 50%; background: #fff; color: var(--scj-forest); cursor: pointer; box-shadow: 0 0 0 5px rgba(24, 61, 43, .06), 0 6px 14px rgba(24, 61, 43, .1); transition: background .2s ease, color .2s ease, border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
    .supply-chain-journey.scj-mini .scj-mini-node svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
    .supply-chain-journey.scj-mini .scj-mini-index { position: absolute; top: -5px; right: -7px; display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 18px; padding: 0 4px; border-radius: 999px; background: var(--scj-forest); color: #fff; font-size: .52rem; font-weight: 700; letter-spacing: .02em; box-shadow: 0 2px 5px rgba(24, 61, 43, .2); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-completed .scj-mini-node { border-color: var(--scj-coffee); background: var(--scj-cream); color: var(--scj-coffee); box-shadow: 0 0 0 4px rgba(111, 78, 55, .08), 0 5px 12px rgba(111, 78, 55, .1); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-completed .scj-mini-index { background: var(--scj-coffee); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-active .scj-mini-node { border-color: var(--scj-forest); background: var(--scj-forest); color: #fff; box-shadow: 0 0 0 6px rgba(24, 61, 43, .12), 0 9px 18px rgba(24, 61, 43, .2); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-active .scj-mini-index { background: var(--scj-coffee); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-pending .scj-mini-node { border-style: dashed; border-color: rgba(24, 61, 43, .35); background: #fff; color: var(--scj-muted); box-shadow: none; }
    .supply-chain-journey.scj-mini .scj-mini-step.is-pending .scj-mini-index { background: #9aa79a; }
    .supply-chain-journey.scj-mini .scj-mini-node:focus-visible { outline: none; box-shadow: 0 0 0 5px rgba(24, 61, 43, .28), 0 6px 14px rgba(24, 61, 43, .12); }
    .supply-chain-journey.scj-mini .scj-mini-label { display: flex; align-items: flex-end; justify-content: center; min-height: 2.35em; padding: 0 .1rem; font-size: .68rem; font-weight: 700; letter-spacing: .07em; line-height: 1.25; text-transform: uppercase; color: var(--scj-muted); }
    .supply-chain-journey.scj-mini .scj-mini-value { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em; margin-top: .14rem; padding: 0 .25rem; font-size: .8rem; font-weight: 600; line-height: 1.4; color: var(--scj-forest); }
    .supply-chain-journey.scj-mini .scj-mini-step.is-pending .scj-mini-value { color: var(--scj-muted); font-weight: 500; }
    .supply-chain-journey.scj-mini .scj-mini-detail { position: absolute; left: 50%; top: calc(100% + .5rem); z-index: 20; display: flex; flex-direction: column; gap: .2rem; width: max-content; max-width: 228px; padding: .65rem .75rem; transform: translate(-50%, 4px); border-radius: 12px; background: rgba(20, 48, 34, .98); color: #fff; font-size: .76rem; line-height: 1.45; text-align: left; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .16s ease, transform .16s ease; box-shadow: 0 14px 30px rgba(0, 0, 0, .25); }
    .supply-chain-journey.scj-mini .scj-mini-detail-label { font-size: .62rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: #bfd4c3; }
    .supply-chain-journey.scj-mini .scj-mini-detail strong { font-size: .82rem; font-weight: 700; }
    .supply-chain-journey.scj-mini .scj-mini-detail > span:not(.scj-mini-detail-label) { color: #e4ece5; }
    .supply-chain-journey.scj-mini .scj-mini-detail em { align-self: flex-start; margin-top: .14rem; padding: .14rem .45rem; border-radius: 999px; background: rgba(245, 240, 232, .16); color: #f5f0e8; font-style: normal; font-size: .68rem; font-weight: 600; }
    .supply-chain-journey.scj-mini .scj-mini-meta { display: flex; flex-wrap: wrap; gap: .38rem; margin-top: .65rem; padding-top: .6rem; border-top: 1px dashed rgba(24, 61, 43, .14); }
    .supply-chain-journey.scj-mini .scj-mini-chip { display: inline-flex; align-items: center; gap: .3rem; max-width: 100%; padding: .24rem .55rem; border: 1px solid rgba(24, 61, 43, .12); border-radius: 999px; background: rgba(255, 255, 255, .88); font-size: .68rem; line-height: 1.25; color: var(--scj-muted); }
    .supply-chain-journey.scj-mini .scj-mini-chip i { flex: 0 0 auto; color: var(--scj-coffee); font-size: .8rem; }
    .supply-chain-journey.scj-mini .scj-mini-chip-label { font-size: .58rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: var(--scj-muted); white-space: nowrap; }
    .supply-chain-journey.scj-mini .scj-mini-chip strong { min-width: 0; overflow: hidden; font-size: .68rem; font-weight: 700; color: var(--scj-forest); text-overflow: ellipsis; white-space: nowrap; }
    .supply-chain-journey.scj-mini .scj-mini-empty { display: flex; align-items: center; gap: .35rem; margin: .6rem 0 0; font-size: .72rem; line-height: 1.5; color: var(--scj-muted); }
    .supply-chain-journey.scj-mini .scj-mini-empty i { color: var(--scj-coffee); }
    @media (min-width: 768px) {
      .supply-chain-journey.scj-mini .scj-mini-step:hover .scj-mini-detail,
      .supply-chain-journey.scj-mini .scj-mini-step:focus-within .scj-mini-detail,
      .supply-chain-journey.scj-mini .scj-mini-step.is-open .scj-mini-detail { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
      .supply-chain-journey.scj-mini .scj-mini-step:hover .scj-mini-node,
      .supply-chain-journey.scj-mini .scj-mini-step.is-open .scj-mini-node { transform: translate(-50%, -50%) scale(1.08); }
    }
    @media (max-width: 767.98px) {
      .supply-chain-journey.scj-mini { padding: .85rem .8rem; }
      .supply-chain-journey.scj-mini .scj-mini-hint { display: inline; }
      .supply-chain-journey.scj-mini .scj-mini-route { display: none; }
      .supply-chain-journey.scj-mini .scj-mini-steps { display: flex; flex-direction: column; gap: 0; }
      .supply-chain-journey.scj-mini .scj-mini-steps::before { content: ""; position: absolute; left: 18px; top: 22px; bottom: 24px; width: 2px; border-radius: 2px; background: linear-gradient(180deg, rgba(24, 61, 43, .35), rgba(111, 78, 55, .4)); }
      .supply-chain-journey.scj-mini .scj-mini-step { display: grid; grid-template-columns: 38px minmax(0, 1fr); column-gap: .7rem; align-items: center; padding: 0 0 .7rem; text-align: left; }
      .supply-chain-journey.scj-mini .scj-mini-step:last-child { padding-bottom: 0; }
      .supply-chain-journey.scj-mini .scj-mini-node { position: relative; left: auto; top: auto; grid-column: 1; grid-row: 1 / span 2; margin: 0 auto; transform: none; }
      .supply-chain-journey.scj-mini .scj-mini-node { width: 38px; height: 38px; }
      .supply-chain-journey.scj-mini .scj-mini-node svg { width: 18px; height: 18px; }
      .supply-chain-journey.scj-mini .scj-mini-label { display: block; grid-column: 2; grid-row: 1; min-height: 0; padding: 0; font-size: .68rem; text-align: left; }
      .supply-chain-journey.scj-mini .scj-mini-value { display: block; grid-column: 2; grid-row: 2; min-height: 0; margin-top: .06rem; padding: 0; font-size: .82rem; -webkit-line-clamp: unset; }
      .supply-chain-journey.scj-mini .scj-mini-detail { position: static; display: none; grid-column: 2; grid-row: 3; width: auto; max-width: none; margin-top: .35rem; padding: .5rem .55rem; transform: none; }
      .supply-chain-journey.scj-mini .scj-mini-step.is-open .scj-mini-detail { display: flex; opacity: 1; visibility: visible; transform: none; }
      .supply-chain-journey.scj-mini .scj-mini-meta { margin-top: .7rem; padding-top: .65rem; }
    }
  </style>
  @endonce

  <div class="supply-chain-journey{{ $compact ? ' scj-compact' : '' }}{{ $mini ? ' scj-mini' : '' }}">
    @if ($mini)
      <div class="scj-mini-head">
        <div class="scj-mini-heading">
          <span class="scj-mini-title"><i class="ri-git-merge-line" aria-hidden="true"></i> Rantai Pasok Produk</span>
          <span class="scj-mini-hint">Ketuk tahap untuk detail</span>
        </div>
        @if ($lot?->code)
          <span class="scj-mini-lot">{{ $lot->code }}</span>
        @endif
      </div>

      <div class="scj-mini-stage">
        <svg class="scj-mini-route" viewBox="0 0 1000 92" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <defs>
            <linearGradient id="{{ $uid }}-mini-grad" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#183D2B" />
              <stop offset="100%" stop-color="#6F4E37" />
            </linearGradient>
          </defs>
          <path class="scj-mini-shadow" d="{{ $miniPath }}" />
          <path class="scj-mini-line" d="{{ $miniPath }}" stroke="url(#{{ $uid }}-mini-grad)" />
          <path class="scj-mini-dots" d="{{ $miniPath }}" />
        </svg>
        <ol class="scj-mini-steps" aria-label="Perjalanan produk dari lahan hingga gudang koperasi">
          @foreach ($miniSteps as $step)
            @php
              $tipLines = array_values(array_filter($step['meta'], $metaFilter));
              $detailId = $uid . '-step-' . $step['step'];
            @endphp
            <li class="scj-mini-step is-{{ $step['state'] }}" style="--scj-mini-y: {{ $miniYs[$loop->index] }}px;" data-step="{{ $step['step'] }}">
              <button type="button" class="scj-mini-node" aria-expanded="false" aria-controls="{{ $detailId }}" aria-label="Tahap {{ $step['step'] }} {{ $step['label'] }}: {{ $step['display_value'] }}. Klik untuk detail.">
                {!! $miniIcons[$step['step']] ?? '' !!}
                <span class="scj-mini-index">{{ $step['step'] }}</span>
              </button>
              <span class="scj-mini-label">{{ $step['label'] }}</span>
              <span class="scj-mini-value">{{ $step['display_value'] }}</span>
              <div class="scj-mini-detail" id="{{ $detailId }}" role="tooltip">
                <span class="scj-mini-detail-label">{{ $step['label'] }}</span>
                <strong>{{ $step['display_value'] }}</strong>
                @foreach ($tipLines as $line)
                  <span>{{ $line }}</span>
                @endforeach
                @if ($step['status'])
                  <em>{{ $step['status'] }}</em>
                @endif
              </div>
            </li>
          @endforeach
        </ol>
      </div>

      @unless ($hasChain)
        <p class="scj-mini-empty">
          <i class="ri-information-line" aria-hidden="true"></i>
          Data rantai pasok belum tersedia untuk produk ini.
        </p>
      @endunless

      @if ($summaryItems !== [])
        <div class="scj-mini-meta" aria-label="Metadata traceability produk">
          @foreach ($summaryItems as $item)
            <span class="scj-mini-chip" title="{{ $item['label'] }}: {{ $item['value'] }}" aria-label="{{ $item['label'] }}: {{ $item['value'] }}">
              <i class="{{ $item['icon'] }}" aria-hidden="true"></i>
              <span class="scj-mini-chip-label">{{ $item['short'] ?? $item['label'] }}</span>
              <strong>{{ $item['value'] }}</strong>
            </span>
          @endforeach
        </div>
      @endif
    @else
    <div class="scj-head">
      <div>
        @if ($headEyebrow)
          <span class="scj-head-eyebrow">{{ $headEyebrow }}</span>
        @endif
        <h2 class="scj-title">
          <i class="ri-git-merge-line" aria-hidden="true"></i> {{ $headTitle }}
        </h2>
        @if ($headDescription)
          <p class="scj-subtitle">{{ $headDescription }}</p>
        @else
          <p class="scj-subtitle">
            Jejak perjalanan stok produk ini: <strong>Lahan → Petani → Kelompok → Prosesor → Gudang Koperasi</strong>.
            @if ($lot)
              Lot hasil olahan: <strong>{{ $lot->code }}</strong>.
            @endif
          </p>
        @endif
      </div>
      @unless ($compact)
        <span class="scj-legend"><span class="scj-legend-dot"></span> Terlacak</span>
      @endunless
    </div>

    {{-- Desktop / tablet: horizontal curved route --}}
    @unless ($compact)
    <div class="scj-stage" role="list" aria-label="Rantai pasok produk dari lahan hingga gudang koperasi">
      <svg class="scj-route" viewBox="0 0 1000 520" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="{{ $uid }}-route" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#183D2B" />
            <stop offset="55%" stop-color="#3c5a40" />
            <stop offset="100%" stop-color="#6F4E37" />
          </linearGradient>
        </defs>
        <path class="scj-route-shadow" d="{{ $routePath }}" fill="none" />
        <path class="scj-route-base" d="{{ $routePath }}" fill="none" stroke="url(#{{ $uid }}-route)" />
        <path class="scj-route-dots" d="{{ $routePath }}" fill="none" />
      </svg>

      <ol class="scj-milestones">
        @foreach ($steps as $step)
          <li class="scj-milestone" style="--scj-y: {{ $step['side'] === 'top' ? '40%' : '60%' }};" role="listitem">
            <span class="scj-connector scj-connector--{{ $step['side'] }}" aria-hidden="true"></span>
            <span class="scj-node" aria-hidden="true">
              <i class="{{ $step['icon'] }}"></i>
              <span class="scj-node-index">{{ $step['step'] }}</span>
            </span>
            <article class="scj-card scj-card--{{ $step['side'] }}">
              <span class="scj-card-label">{{ $step['label'] }}</span>
              <h3 class="scj-card-title">{{ $step['value'] }}</h3>
              @foreach (array_filter($step['meta'], $metaFilter) as $meta)
                <p class="scj-card-meta"><span>{{ $meta }}</span></p>
              @endforeach
              @if ($step['status'])
                <span class="scj-card-status"><span class="scj-status-dot"></span>{{ $step['status'] }}</span>
              @endif
            </article>
          </li>
        @endforeach
      </ol>
    </div>
    @endunless

    {{-- Mobile: vertical map journey --}}
    <div class="scj-mobile" role="list" aria-label="Rantai pasok produk dari lahan hingga gudang koperasi">
      <svg class="scj-m-rail" viewBox="0 0 44 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="{{ $uid }}-rail" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#183D2B" />
            <stop offset="100%" stop-color="#6F4E37" />
          </linearGradient>
        </defs>
        <path d="M 22 0 C 32 12, 12 24, 22 36 C 32 48, 12 60, 22 72 C 32 84, 12 96, 22 100" stroke="url(#{{ $uid }}-rail)" />
        <path class="scj-m-rail-dots" d="M 22 0 C 32 12, 12 24, 22 36 C 32 48, 12 60, 22 72 C 32 84, 12 96, 22 100" />
      </svg>

      @foreach ($steps as $step)
        <div class="scj-m-item" role="listitem">
          <span class="scj-m-node" aria-hidden="true">
            <i class="{{ $step['icon'] }}"></i>
            <span class="scj-m-index">{{ $step['step'] }}</span>
          </span>
          <article class="scj-m-card">
            <span class="scj-card-label">{{ $step['label'] }}</span>
            <h3 class="scj-card-title">{{ $step['value'] }}</h3>
            @foreach (array_filter($step['meta'], $metaFilter) as $meta)
              <p class="scj-card-meta"><span>{{ $meta }}</span></p>
            @endforeach
            @if ($step['status'])
              <span class="scj-card-status"><span class="scj-status-dot"></span>{{ $step['status'] }}</span>
            @endif
          </article>
        </div>
      @endforeach
    </div>

    @if ($summaryItems !== [])
      <div class="scj-summary" aria-label="Metadata proses dan QC">
        @foreach ($summaryItems as $item)
          <div class="scj-summary-item">
            <span class="scj-summary-icon"><i class="{{ $item['icon'] }}" aria-hidden="true"></i></span>
            <div>
              <span class="scj-summary-label">{{ $item['label'] }}</span>
              <span class="scj-summary-value">{{ $item['value'] }}</span>
            </div>
          </div>
        @endforeach
      </div>
    @endif
    @endif
  </div>
@endif
