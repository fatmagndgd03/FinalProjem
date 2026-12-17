@extends('admin.layout')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">İletişim Mesajları</h5>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="lni lni-users"></i> Yönetici Paneli
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Gönderen</th>
                            <th>Konu</th>
                            <th>Tarih</th>
                            <th>Durum</th>
                            <th class="text-end pe-4">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                            <tr class="{{ !$msg->is_read ? 'table-light' : '' }}">
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $msg->name }}</div>
                                    <div class="small text-muted">{{ $msg->email }}</div>
                                </td>
                                <td>{{ $msg->subject }}</td>
                                <td class="small">{{ $msg->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    @if($msg->is_read)
                                        <span class="badge bg-secondary">Okundu</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Yeni</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                        data-bs-toggle="modal" data-bs-target="#msgModal-{{ $msg->id }}">Oku</button>
                                    @if(!$msg->is_read)
                                        <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success me-1">Okundu</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Bu mesajı silmek istediğinize emin misiniz?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="msgModal-{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ $msg->subject }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="small text-muted mb-3">
                                                <strong>Gönderen:</strong> {{ $msg->name }} ({{ $msg->email }})
                                                @if($msg->phone) &middot; <strong>Tel:</strong> {{ $msg->phone }} @endif
                                                &middot; {{ $msg->created_at->format('d.m.Y H:i') }}
                                            </div>
                                            <div class="p-3 bg-light rounded" style="line-height: 1.7;">
                                                {!! nl2br(e($msg->message)) !!}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            @if(!$msg->is_read)
                                                <form action="{{ route('admin.messages.read', $msg) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-success">Okundu İşaretle</button>
                                                </form>
                                            @endif
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Henüz gelen mesaj yok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
