@extends('admin.layout')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Blog Yazısı Onayları
                @if($pendingCount > 0)
                    <span class="badge bg-warning text-dark ms-2">{{ $pendingCount }} Bekleyen</span>
                @endif
            </h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="lni lni-users"></i> Yönetici Paneli
                </a>
                <a href="{{ route('blog') }}" class="btn btn-outline-secondary btn-sm" target="_blank">
                    <i class="lni lni-website"></i> Blogu Görüntüle
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Başlık</th>
                            <th>Yazar</th>
                            <th>Tarih</th>
                            <th>Durum</th>
                            <th class="text-end pe-4">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $post)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold">{{ $post->title }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($post->summary, 80) }}</div>
                                </td>
                                <td>{{ $post->user->name ?? 'Bilinmiyor' }}</td>
                                <td>{{ $post->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    @if($post->status === 'pending')
                                        <span class="badge bg-warning text-dark">Onay Bekliyor</span>
                                    @elseif($post->status === 'approved')
                                        <span class="badge bg-success">Yayında</span>
                                    @else
                                        <span class="badge bg-danger">Reddedildi</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1"
                                        data-bs-toggle="modal" data-bs-target="#blogModal-{{ $post->id }}">
                                        İncele
                                    </button>

                                    @if($post->status !== 'approved')
                                        <form action="{{ route('admin.blogs.approve', $post) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success me-1">Onayla</button>
                                        </form>
                                    @endif

                                    @if($post->status !== 'rejected')
                                        <form action="{{ route('admin.blogs.reject', $post) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-warning me-1">Reddet</button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.blogs.destroy', $post) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Bu blog yazısını kalıcı olarak silmek istediğinize emin misiniz?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- İnceleme Modalı -->
                            <div class="modal fade" id="blogModal-{{ $post->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ $post->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="text-muted small mb-3">
                                                <strong>Yazar:</strong> {{ $post->user->name ?? 'Bilinmiyor' }} &middot;
                                                <strong>Tarih:</strong> {{ $post->created_at->format('d.m.Y H:i') }}
                                            </div>
                                            <div class="p-3 bg-light rounded mb-3">
                                                <strong>Özet:</strong> {{ $post->summary }}
                                            </div>
                                            <div style="line-height: 1.7;">
                                                {!! nl2br(e($post->content)) !!}
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            @if($post->status !== 'approved')
                                                <form action="{{ route('admin.blogs.approve', $post) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-success">Onayla ve Yayınla</button>
                                                </form>
                                            @endif
                                            @if($post->status !== 'rejected')
                                                <form action="{{ route('admin.blogs.reject', $post) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-warning">Reddet</button>
                                                </form>
                                            @endif
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    Henüz kullanıcı tarafından gönderilmiş blog yazısı yok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
