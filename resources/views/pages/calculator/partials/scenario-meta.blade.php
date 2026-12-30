@php
    $selectedFarmer = old('farmer_id', $links['farmer_id'] ?? null);
    $selectedLand = old('land_id', $links['land_id'] ?? null);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="calc_name">Nama Skenario</label>
        <input type="text" id="calc_name" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $scenario->name ?? '') }}"
               placeholder="Contoh: Robusta Lampung 5:1 — Petik Merah" maxlength="255">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label" for="calc_description">Catatan Skenario</label>
        <input type="text" id="calc_description" name="description" class="form-control @error('description') is-invalid @enderror"
               value="{{ old('description', $scenario->description ?? '') }}"
               placeholder="Opsional — tujuan atau asumsi skenario" maxlength="2000">
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-1">
            <span class="calc-note"><i class="ri-links-line me-1"></i>Integrasi data master (opsional) — tautkan skenario ke komoditas, lahan, LOT, atau harga acuan tanpa mengubah data sumber.</span>
        </div>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="calc_farmer_id">Petani (prefill lahan)</label>
        <select id="calc_farmer_id" name="farmer_id" class="form-select">
            <option value="">— Tidak ditautkan —</option>
            @foreach($farmers as $farmer)
                <option value="{{ $farmer->id }}" @selected((string) $selectedFarmer === (string) $farmer->id)>{{ $farmer->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_land_id">Lahan (prefill luas & populasi)</label>
        <select id="calc_land_id" name="land_id" class="form-select">
            <option value="">— Tidak ditautkan —</option>
            @foreach($lands as $land)
                <option value="{{ $land->id }}" @selected((string) $selectedLand === (string) $land->id)>
                    {{ $land->name }} — {{ calc_num($land->area_hectares, 2) }} ha {{ $land->farmer ? '(' . $land->farmer->name . ')' : '' }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_lot_id">LOT Traceability</label>
        <select id="calc_lot_id" name="lot_id" class="form-select">
            <option value="">— Tidak ditautkan —</option>
            @foreach($lots as $lot)
                <option value="{{ $lot->id }}" @selected((string) old('lot_id', $links['lot_id'] ?? '') === (string) $lot->id)>
                    {{ $lot->code }} — {{ calc_num($lot->remaining_kg ?? $lot->quantity_kg, 2) }} kg {{ $lot->owner ? '· ' . $lot->owner->name : '' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="calc_commodity_id">Komoditas</label>
        <select id="calc_commodity_id" name="commodity_id" class="form-select">
            <option value="">— Umum —</option>
            @foreach($commodities as $commodity)
                <option value="{{ $commodity->id }}" @selected((string) old('commodity_id', $links['commodity_id'] ?? '') === (string) $commodity->id)>{{ $commodity->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_variety_id">Klon / Varietas</label>
        <select id="calc_variety_id" name="variety_id" class="form-select">
            <option value="">— Umum —</option>
            @foreach($varieties as $variety)
                <option value="{{ $variety->id }}" @selected((string) old('variety_id', $links['variety_id'] ?? '') === (string) $variety->id)>{{ $variety->klon ?? $variety->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_grade_id">Grade</label>
        <select id="calc_grade_id" name="grade_id" class="form-select">
            <option value="">— Umum —</option>
            @foreach($grades as $grade)
                <option value="{{ $grade->id }}" @selected((string) old('grade_id', $links['grade_id'] ?? '') === (string) $grade->id)>{{ $grade->code }} — {{ $grade->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label" for="calc_global_price_id">Harga Acuan Global (indikatif)</label>
        <select id="calc_global_price_id" name="global_price_id" class="form-select">
            <option value="">— Otomatis / parameter pasar —</option>
            @foreach($globalPrices as $price)
                <option value="{{ $price->id }}" @selected((string) old('global_price_id', $links['global_price_id'] ?? '') === (string) $price->id)>
                    {{ $price->source }} — {{ calc_num($price->price, 2) }} {{ $price->currency }}/{{ $price->unit }} ({{ $price->effective_date?->format('d/m/Y') }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_exchange_rate_id">Kurs</label>
        <select id="calc_exchange_rate_id" name="exchange_rate_id" class="form-select">
            <option value="">— Otomatis / parameter pasar —</option>
            @foreach($exchangeRates as $rate)
                <option value="{{ $rate->id }}" @selected((string) old('exchange_rate_id', $links['exchange_rate_id'] ?? '') === (string) $rate->id)>
                    {{ $rate->currency }} {{ calc_num($rate->rate, 2) }} ({{ $rate->rate_date?->format('d/m/Y') }}) — {{ $rate->source }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label" for="calc_price_formula_id">Formula Harga Acuan</label>
        <select id="calc_price_formula_id" name="price_formula_id" class="form-select">
            <option value="">— Tidak ditautkan —</option>
            @foreach($priceFormulas as $formula)
                <option value="{{ $formula->id }}" @selected((string) old('price_formula_id', $links['price_formula_id'] ?? '') === (string) $formula->id)>
                    {{ $formula->name }} (+{{ calc_num($formula->margin_percent, 1) }}%)
                </option>
            @endforeach
        </select>
    </div>
</div>

<script type="application/json" id="calc-prefill-data">@json($lands->mapWithKeys(fn ($land) => [$land->id => ['farmer_id' => $land->farmer_id, 'area_hectares' => (float) $land->area_hectares, 'plant_count' => $land->plant_count]]))</script>
