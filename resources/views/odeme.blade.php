@extends('layouts.app')

@section('title', 'Siparişi Tamamla - Garden Flowers')

@section('content-wrapper-style', 'padding-top: 20px; padding-bottom: 50px; min-height: 60vh;')

@section('content')
    <section class="section" style="padding-top: 10px; padding-bottom: 40px;">
        <div class="container">
            <h2 class="fw-bold mb-4" style="color: #333;">Siparişi Tamamla</h2>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-lg-7 col-12 mb-4">
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                            <div class="card-header bg-white py-3 fw-bold">Teslimat Adresi</div>
                            <div class="card-body p-4">
                                @if($addresses->isNotEmpty())
                                    <div class="mb-3">
                                        @foreach($addresses as $index => $address)
                                            <div class="form-check border rounded-3 p-3 mb-2">
                                                <input class="form-check-input address-radio" type="radio" name="address_id"
                                                    id="addr-{{ $address->id }}" value="{{ $address->id }}"
                                                    {{ old('address_id', $index === 0 ? $address->id : '') == $address->id ? 'checked' : '' }}>
                                                <label class="form-check-label w-100" for="addr-{{ $address->id }}">
                                                    <strong>{{ $address->title }}</strong> ({{ $address->city }})<br>
                                                    <span class="text-muted small">{{ $address->address }}</span>
                                                </label>
                                            </div>
                                        @endforeach
                                        <div class="form-check border rounded-3 p-3">
                                            <input class="form-check-input address-radio" type="radio" name="address_id"
                                                id="addr-new" value="new" {{ old('address_id') === 'new' ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="addr-new">Yeni Adres Gir</label>
                                        </div>
                                    </div>
                                @else
                                    <input type="hidden" name="address_id" value="new">
                                @endif

                                <div id="new-address-fields"
                                    style="{{ $addresses->isNotEmpty() && old('address_id') !== 'new' ? 'display:none;' : '' }}">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Adres Başlığı</label>
                                            <input type="text" name="shipping_title" class="form-control"
                                                value="{{ old('shipping_title') }}" placeholder="Örn: Ev, İş">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Şehir</label>
                                            <input type="text" name="shipping_city" class="form-control"
                                                value="{{ old('shipping_city') }}" placeholder="İstanbul">
                                        </div>
                                        <div class="col-12 mb-3">
                                            <label class="form-label">Açık Adres</label>
                                            <textarea name="shipping_address" class="form-control" rows="3"
                                                placeholder="Mahalle, cadde, sokak, bina ve daire no...">{{ old('shipping_address') }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="save_address" value="1"
                                                    id="save_address" checked>
                                                <label class="form-check-label small text-muted" for="save_address">
                                                    Bu adresi profilime kaydet
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-white py-3 fw-bold">Ödeme Yöntemi</div>
                            <div class="card-body p-4">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay-door"
                                        value="Kapıda Ödeme" {{ old('payment_method', 'Kapıda Ödeme') === 'Kapıda Ödeme' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pay-door">Kapıda Ödeme (Nakit / Kart)</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="pay-card"
                                        value="Kredi Kartı" {{ old('payment_method') === 'Kredi Kartı' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pay-card">Kredi / Banka Kartı (Simülasyon)</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
                            <div class="card-header bg-white py-3 fw-bold">Sipariş Özeti</div>
                            <div class="card-body p-4">
                                <ul class="list-unstyled mb-3">
                                    @foreach($sepet as $details)
                                        <li class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                            <div>
                                                <div class="fw-semibold">{{ $details['ad'] }}</div>
                                                <small class="text-muted">{{ $details['adet'] }} x {{ number_format($details['fiyat'], 2) }} ₺</small>
                                            </div>
                                            <span class="fw-bold">{{ number_format($details['fiyat'] * $details['adet'], 2) }} ₺</span>
                                        </li>
                                    @endforeach
                                </ul>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Kargo</span>
                                    <span class="text-success fw-semibold">Ücretsiz</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-4">
                                    <span class="h5 mb-0 fw-bold">Toplam</span>
                                    <span class="h4 mb-0 fw-bold" style="color: #FF6B81;">{{ number_format($toplamFiyat, 2) }} ₺</span>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary py-3 rounded-pill fw-bold"
                                        style="background-color: #FF6B81; border: none;">Siparişi Onayla</button>
                                    <a href="{{ route('sepet.index') }}" class="btn btn-outline-secondary py-2 rounded-pill">Sepete Dön</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.address-radio').forEach(function (radio) {
            radio.addEventListener('change', function () {
                var box = document.getElementById('new-address-fields');
                if (box) {
                    box.style.display = this.value === 'new' ? '' : 'none';
                }
            });
        });
    </script>
@endsection
