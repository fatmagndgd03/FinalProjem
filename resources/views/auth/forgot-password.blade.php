@extends('layouts.app')

@section('title', 'Şifremi Unuttum')

@section('content')
    <section class="section" style="padding-top: 30px; padding-bottom: 60px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="fw-bold mb-2 text-center" style="color: #333;">Şifremi Unuttum</h3>
                            <p class="text-muted text-center small mb-4">
                                Hesabınıza kayıtlı e-posta adresinizi girin, şifre sıfırlama bağlantısı oluşturalım.
                            </p>

                            @if(session('status'))
                                <div class="alert alert-success rounded-3">
                                    {{ session('status') }}
                                    @if(session('local_reset_url'))
                                        <div class="mt-2">
                                            <a href="{{ session('local_reset_url') }}" class="btn btn-sm btn-success rounded-pill">
                                                Şifre Sıfırlama Sayfasına Git
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger rounded-3">
                                    @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('password.email') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">E-posta Adresi</label>
                                    <input type="email" name="email" class="form-control p-3" style="border-radius: 10px;"
                                        value="{{ old('email') }}" placeholder="isim@ornek.com" required autofocus>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold"
                                    style="background-color: #FF6B81; border: none;">Sıfırlama Bağlantısı Gönder</button>
                            </form>

                            <div class="text-center mt-4">
                                <a href="{{ route('login') }}" class="text-decoration-none" style="color: #FF6B81; font-weight: 600;">
                                    Giriş sayfasına dön
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
