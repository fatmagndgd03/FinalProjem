@extends('layouts.app')

@section('title', 'Blog')

@section('content-wrapper-style', 'padding-top: 20px; padding-bottom: 40px;')

@section('content')
    <!-- Blog Archive Area -->
    <section class="blog-archive section" style="padding-top: 10px; padding-bottom: 60px;">
        <div class="container">
            <div class="row mb-4 align-items-center">
                <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h2 class="fw-bold mb-0" style="color: #333;">Blog</h2>
                    @auth
                        <button type="button" class="btn btn-primary rounded-pill px-4"
                            style="background-color: #FF6B81; border-color: #FF6B81; color: #ffffff;"
                            data-bs-toggle="collapse" data-bs-target="#blogCreateForm"
                            aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="blogCreateForm">
                            <i class="lni lni-pencil me-1"></i> Yazı Ekle
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-danger rounded-pill px-4">
                            <i class="lni lni-pencil me-1"></i> Yazı Eklemek İçin Giriş Yap
                        </a>
                    @endauth
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success shadow-sm border-0 rounded-3 mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @auth
                <div class="collapse {{ $errors->any() ? 'show' : '' }} mb-5" id="blogCreateForm">
                    <div class="card shadow-sm border-0" style="border-radius: 20px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3" style="color: #333;">Yeni Blog Yazısı Ekle</h5>
                            @if(Auth::user()->role !== 'admin')
                                <p class="text-muted small mb-3">
                                    Gönderdiğiniz yazı önce yönetici onayına düşer, onaylandıktan sonra blog sayfasında yayınlanır.
                                </p>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger rounded-3">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('blog.store') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Başlık</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                        placeholder="Örn: Evde Şönil Çiçek Dekorasyonu" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Kısa Özet <span class="text-muted fw-normal">(İsteğe bağlı)</span></label>
                                    <input type="text" name="summary" class="form-control" value="{{ old('summary') }}"
                                        placeholder="Boş bırakırsanız yazının başlangıç kısmı özet olarak kullanılır">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Yazı İçeriği</label>
                                    <textarea name="content" class="form-control" rows="6"
                                        placeholder="Yazınızı buraya yazın..." required>{{ old('content') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary rounded-pill px-4"
                                    style="background-color: #FF6B81; border-color: #FF6B81; color: #ffffff;">
                                    {{ Auth::user()->role === 'admin' ? 'Yayınla' : 'Gönder' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
            <div class="row">
                @foreach($posts as $post)
                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <!-- Single Blog -->
                        <div class="single-blog h-100 shadow-sm border-0"
                            style="border-radius: 20px; overflow: hidden; background: #fff; transition: transform 0.3s ease;">
                            <div class="blog-content p-4">
                                <div class="meta mb-2" style="font-size: 14px; color: #999;">
                                    <span><i class="lni lni-calendar me-1"></i> {{ $post['date'] }}</span>
                                    <span class="ms-3"><i class="lni lni-user me-1"></i> {{ $post['author'] }}</span>
                                </div>
                                <h4 class="mb-3">
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="text-dark text-decoration-none fw-bold"
                                        style="font-size: 20px;">{{ $post['title'] }}</a>
                                </h4>
                                <p class="text-muted"
                                    style="line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $post['summary'] }}</p>
                                <div class="button mt-4">
                                    <a href="{{ route('blog.show', $post['slug']) }}" class="btn btn-primary rounded-pill px-4"
                                        style="background-color: #FF6B81; border-color: #FF6B81; color: #ffffff;">Devamını Oku</a>
                                </div>
                            </div>
                        </div>
                        <!-- End Single Blog -->
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection