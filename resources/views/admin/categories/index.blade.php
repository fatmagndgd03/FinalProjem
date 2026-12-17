@extends('admin.layout')

@section('content')
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Kategoriler ({{ $categories->count() }})</h5>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="lni lni-users"></i> Yönetici Paneli
                    </a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Kategori Adı</th>
                                <th>Ürün Sayısı</th>
                                <th class="text-end pe-4">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $category->ad }}</div>
                                        @if($category->aciklama)
                                            <div class="small text-muted">{{ $category->aciklama }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light text-dark border">{{ $category->cicekler_count }}</span></td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                            data-bs-toggle="modal" data-bs-target="#editCat-{{ $category->id }}">Düzenle</button>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Bu kategoriyi silmek istediğinize emin misiniz?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Sil</button>
                                        </form>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editCat-{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Kategoriyi Düzenle</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Kategori Adı</label>
                                                        <input type="text" name="ad" class="form-control" value="{{ $category->ad }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Açıklama</label>
                                                        <textarea name="aciklama" class="form-control" rows="3">{{ $category->aciklama }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                                                    <button type="submit" class="btn btn-primary"
                                                        style="background-color: #FF6B81; border: none;">Kaydet</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">Henüz kategori yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Yeni Kategori Ekle</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Kategori Adı</label>
                            <input type="text" name="ad" class="form-control" value="{{ old('ad') }}"
                                placeholder="Örn: Gelin Buketleri" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Açıklama <span class="text-muted small">(İsteğe bağlı)</span></label>
                            <textarea name="aciklama" class="form-control" rows="3">{{ old('aciklama') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"
                            style="background-color: #FF6B81; border: none;">Kategori Ekle</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
