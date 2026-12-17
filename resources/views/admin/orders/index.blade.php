@extends('admin.layout')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Sipariş Yönetimi</h5>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="lni lni-users"></i> Yönetici Paneli
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Sipariş No</th>
                            <th>Müşteri & Adres</th>
                            <th>Ürünler</th>
                            <th>Tutar</th>
                            <th>Tarih</th>
                            <th class="pe-4">Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">#{{ $order->order_number }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $order->user->name ?? 'Silinmiş Kullanıcı' }}</div>
                                    <div class="small text-muted">{{ $order->user->email ?? '' }}</div>
                                    @if($order->shipping_address)
                                        <div class="small text-muted mt-1">
                                            <strong>{{ $order->shipping_title }} ({{ $order->shipping_city }}):</strong>
                                            {{ $order->shipping_address }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @forelse($order->items as $item)
                                        <div class="small">{{ $item->product_name }} &times; {{ $item->quantity }}</div>
                                    @empty
                                        <span class="small text-muted">-</span>
                                    @endforelse
                                </td>
                                <td class="fw-bold">{{ number_format($order->total_price, 2) }} ₺</td>
                                <td class="small">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                                <td class="pe-4">
                                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm" style="min-width: 140px;">
                                            @foreach(['Hazırlanıyor', 'Kargoda', 'Teslim Edildi', 'İptal Edildi'] as $st)
                                                <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary"
                                            style="background-color: #FF6B81; border: none;">Kaydet</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Henüz sipariş bulunmuyor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
