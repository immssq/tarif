@extends('layouts.app')

@section('content')
<div class="container" style="padding-top:15px;" x-data="tarifApp()" x-init="init()">

    {{-- FILTER BAR --}}
    <div class="box box-success">
        <div class="box-body">
            <div class="row">

                {{-- Layanan --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Layanan</label>
                        <select class="form-control" x-model="selectedService" @change="onServiceChange">
                            <option value="">Silahkan pilih layanan yang dibutuhkan</option>
                            <template x-for="s in services" :key="s.code">
                                <option :value="s.code" x-text="s.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                {{-- Lab (hanya PK) --}}
                <div class="col-md-4" x-show="selectedService === 'PK'">
                    <div class="form-group">
                        <label>Laboratorium</label>
                        <select class="form-control" x-model="selectedLab" @change="loadCommodities">
                            <option value="">-- Pilih Lab --</option>
                            <template x-for="l in labs" :key="l.id">
                                <option :value="l.id" x-text="l.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                {{-- Search --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Pencarian</label>
                        <input type="text" class="form-control" placeholder="Cari komoditi / tarif..."
                            x-model.debounce.300ms="search"
                            @input="onSearch">
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- ================== PENGUJIAN & KALIBRASI ================== --}}
    <div class="row" x-show="selectedService === 'PK'">

        {{-- LIST KOMODITI --}}
        <div class="col-md-7">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Daftar Komoditi</h3>
                </div>

                <div class="box-body" style="padding:0;">
                    <table class="table table-hover" style="margin-bottom:0;">
                        <tbody>
                            <tr x-show="!selectedLab">
                                <td class="text-muted" style="padding:12px;">Silakan pilih laboratorium.</td>
                            </tr>

                            <tr x-show="selectedLab && filteredCommodities.length === 0">
                                <td class="text-muted" style="padding:12px;">Komoditi tidak ditemukan.</td>
                            </tr>

                            <template x-for="c in filteredCommodities" :key="c.id">
                                <tr>
                                    <td style="padding:12px;">
                                        <a href="javascript:void(0)" @click="openCommodity(c)" style="font-weight:600;">
                                            <span x-text="c.name"></span>
                                        </a>
                                        <div class="text-muted" style="font-size:12px;" x-text="c.note ?? ''"></div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        {{-- PARAMETER + RINGKASAN --}}
        <div class="col-md-5">

            {{-- Empty state --}}
            <div class="box box-default" x-show="!activeCommodity">
                <div class="box-body text-muted">
                    Pilih komoditi untuk melihat parameter.
                </div>
            </div>

            {{-- Detail komoditi --}}
            <div class="box box-warning" x-show="activeCommodity">
                <div class="box-header with-border">
                    <h3 class="box-title">
                        <span x-text="activeCommodity ? activeCommodity.name : ''"></span>
                    </h3>
                    <div class="text-muted" style="font-size:12px;">Pilih parameter uji</div>
                </div>

                <div class="box-body">

                    {{-- List parameter --}}
                    <div class="well well-sm" style="max-height:260px; overflow:auto; margin-bottom:12px;">
                        <template x-for="p in parameters" :key="p.id">
                            <div class="checkbox" style="margin:6px 0;">
                                <label style="width:100%; display:block;">
                                    <input type="checkbox"
                                        :value="p.id"
                                        x-model="selectedParameters"
                                        @change="recalculate">
                                    <span x-text="p.name"></span>
                                    <span class="text-muted" style="font-size:12px;"
                                        x-text="p.preparation_label ? ' · ' + p.preparation_label : ''"></span>

                                    <span class="pull-right" style="font-size:12px;">
                                        Rp <span x-text="format(p.price)"></span>
                                    </span>
                                </label>
                            </div>
                        </template>
                    </div>

                    {{-- Ringkasan --}}
                    <div class="callout callout-info" style="margin-bottom:0;">
                        <div class="row" style="margin-bottom:6px;">
                            <div class="col-xs-6">Subtotal Parameter</div>
                            <div class="col-xs-6 text-right">
                                Rp <span x-text="format(pricing.parameter_total)"></span>
                            </div>
                        </div>

                        <div class="row" style="margin-bottom:6px;">
                            <div class="col-xs-6">
                                Total Preparasi
                                <span class="text-muted" style="font-size:12px;" x-show="pricing.package_applied">
                                    (termasuk paket)
                                </span>
                            </div>
                            <div class="col-xs-6 text-right">
                                Rp <span x-text="format(pricing.preparation_total)"></span>
                            </div>
                        </div>

                        {{-- Breakdown preparasi (hanya kalau bukan paket) --}}
                        <div x-show="!pricing.package_applied && pricing.preparation_breakdown && pricing.preparation_breakdown.length">
                            <hr style="margin:8px 0;">
                            <div class="text-muted" style="font-size:12px; margin-bottom:6px;">
                                Rincian Preparasi
                            </div>

                            <template x-for="b in pricing.preparation_breakdown" :key="b.code">
                                <div class="row" x-show="b.qty > 0" style="font-size:12px; margin-bottom:4px;">
                                    <div class="col-xs-7">
                                        <span x-text="b.label"></span>
                                        <span class="text-muted" x-text="' (' + b.qty + '×' + format(b.price) + ')'"></span>
                                    </div>
                                    <div class="col-xs-5 text-right">
                                        Rp <span x-text="format(b.subtotal)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <hr style="margin:8px 0;">

                        <div class="row" style="font-weight:700;">
                            <div class="col-xs-6">Total</div>
                            <div class="col-xs-6 text-right">
                                Rp <span x-text="format(pricing.grand_total)"></span>
                            </div>
                        </div>

                        <div class="text-success" style="font-size:12px; margin-top:8px;" x-show="pricing.package_applied">
                            Harga paket diterapkan (sudah termasuk preparasi)
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- ================== NON PK ================== --}}
    <div class="box box-primary" x-show="selectedService && selectedService !== 'PK'">
        <div class="box-header with-border">
            <h3 class="box-title">Daftar Tarif</h3>
        </div>

        <div class="box-body" style="padding:0;">
            <table class="table table-hover" style="margin-bottom:0;">
                <tbody>
                    <tr x-show="filteredServiceItems.length === 0">
                        <td class="text-muted" style="padding:12px;">Tidak ada data.</td>
                    </tr>
                    <template x-for="it in filteredServiceItems" :key="it.id">
                        <tr>
                            <td style="padding:12px;">
                                <div style="font-weight:600;" x-text="it.name"></div>
                                <div class="text-muted" style="font-size:12px;" x-text="it.note ?? ''"></div>
                            </td>
                            <td class="text-right" style="padding:12px; width:180px;">
                                Rp <span x-text="format(it.price)"></span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function tarifApp() {
        return {
            services: [],
            labs: [],
            commodities: [],
            parameters: [],
            serviceItems: [],

            selectedService: '',
            selectedLab: '',
            activeCommodity: null,
            selectedParameters: [],
            search: '',

            pricing: {
                parameter_total: 0,
                preparation_total: 0,
                package_applied: false,
                package_price: null,
                package_includes_preparation: null,
                picked_all: false,
                selected_parameter_count: 0,
                all_parameter_count: 0,
                preparation_breakdown: [],
                grand_total: 0
            },

            init() {
                this.fetchServices();
            },

            onServiceChange() {
                this.resetAll();

                if (this.selectedService === 'PK') {
                    this.fetchLabs();
                } else if (this.selectedService) {
                    this.fetchServiceItems();
                }
            },

            onSearch() {
                if (this.selectedService === 'PK') {
                    if (this.selectedLab) this.loadCommodities();
                }
            },

            resetAll() {
                this.labs = [];
                this.commodities = [];
                this.parameters = [];
                this.serviceItems = [];

                this.selectedLab = '';
                this.activeCommodity = null;
                this.selectedParameters = [];
                this.resetPricing();
            },

            resetPricing() {
                this.pricing = {
                    parameter_total: 0,
                    preparation_total: 0,
                    package_applied: false,
                    package_price: null,
                    package_includes_preparation: null,
                    picked_all: false,
                    selected_parameter_count: 0,
                    all_parameter_count: 0,
                    preparation_breakdown: [],
                    grand_total: 0
                };
            },

            fetchServices() {
                fetch('/tarif/services')
                    .then(r => r.json())
                    .then(d => this.services = d);
            },

            fetchLabs() {
                fetch('/tarif/labs')
                    .then(r => r.json())
                    .then(d => this.labs = d);
            },

            loadCommodities() {
                this.activeCommodity = null;
                this.parameters = [];
                this.selectedParameters = [];
                this.resetPricing();

                if (!this.selectedLab) {
                    this.commodities = [];
                    return;
                }

                fetch(`/tarif/labs/${this.selectedLab}/commodities?search=${encodeURIComponent(this.search)}`)
                    .then(r => r.json())
                    .then(d => this.commodities = d);
            },

            openCommodity(c) {
                this.activeCommodity = c;
                this.selectedParameters = [];
                this.resetPricing();

                fetch(`/tarif/commodities/${c.id}`)
                    .then(r => r.json())
                    .then(d => this.parameters = d.parameters || []);
            },

            recalculate() {
                if (!this.activeCommodity) return;

                fetch('/tarif/calculate', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            commodity_id: this.activeCommodity.id,
                            parameter_ids: this.selectedParameters
                        })
                    })
                    .then(r => r.json())
                    .then(d => {
                        this.pricing = Object.assign({}, this.pricing, d);
                    });
            },

            fetchServiceItems() {
                fetch(`/tarif/services/${this.selectedService}`)
                    .then(r => r.json())
                    .then(d => this.serviceItems = d);
            },

            get filteredCommodities() {
                const q = (this.search || '').toLowerCase();
                return (this.commodities || []).filter(c => !q || (c.name || '').toLowerCase().includes(q));
            },

            get filteredServiceItems() {
                const q = (this.search || '').toLowerCase();
                return (this.serviceItems || []).filter(i => !q || (i.name || '').toLowerCase().includes(q));
            },

            format(v) {
                return Number(v || 0).toLocaleString('id-ID');
            }
        }
    }
</script>
@endsection