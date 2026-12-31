<script>
document.addEventListener('DOMContentLoaded', function () {
    // Loading state untuk semua form kalkulator
    document.querySelectorAll('form[data-calc-form]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[data-primary-submit]');
            if (!btn) return;
            if (btn.dataset.loading === '1') return;
            btn.dataset.loading = '1';
            btn.classList.add('is-loading');
            const label = btn.dataset.loadingText || 'Menghitung...';
            btn.innerHTML = '<span class="calc-spinner"></span>' + label;
        });
    });

    // Pulihkan tombol bila halaman dikembalikan dari cache browser (tombol Back)
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-calc-form] [data-primary-submit]').forEach(function (btn) {
            if (btn.dataset.loading === '1') {
                btn.dataset.loading = '0';
                btn.classList.remove('is-loading');
                btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
            }
        });
    });
    document.querySelectorAll('[data-primary-submit]').forEach(function (btn) {
        btn.dataset.originalHtml = btn.innerHTML;
    });

    // Bila pengguna memilih menyimpan skenario, buka pengaturan nama & data pendukung
    const saveCheckbox = document.getElementById('save_scenario');
    const scenarioDetails = document.getElementById('calcScenarioDetails');
    if (saveCheckbox && scenarioDetails) {
        saveCheckbox.addEventListener('change', function () {
            if (this.checked) {
                scenarioDetails.open = true;
            }
        });
    }

    // Prefill data petani/lahan (hanya mengisi input, pengguna tetap dapat mengubah)
    const dataEl = document.getElementById('calc-prefill-data');
    if (dataEl) {
        let prefill = {};
        try { prefill = JSON.parse(dataEl.textContent || '{}'); } catch (e) { prefill = {}; }

        const landSelect = document.getElementById('calc_land_id');
        const farmerSelect = document.getElementById('calc_farmer_id');
        if (landSelect) {
            landSelect.addEventListener('change', function () {
                const item = prefill[this.value];
                if (!item) return;
                if (farmerSelect && item.farmer_id) {
                    farmerSelect.value = String(item.farmer_id);
                }
                const areaInput = document.querySelector('input[name="inputs[area_ha]"]');
                if (areaInput && item.area_hectares) {
                    areaInput.value = Number(item.area_hectares);
                }
                const treesInput = document.querySelector('input[name="inputs[trees_per_ha]"]');
                if (treesInput && item.plant_count && item.area_hectares > 0) {
                    treesInput.value = Math.round(Number(item.plant_count) / Number(item.area_hectares));
                }
            });
        }
    }
});
</script>
