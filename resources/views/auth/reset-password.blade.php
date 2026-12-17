@extends('layouts.app')

@section('title', 'Yeni Şifre Belirle')

@section('content')
    <section class="section" style="padding-top: 30px; padding-bottom: 60px;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
                        <div class="card-body p-4 p-md-5">
                            <h3 class="fw-bold mb-2 text-center" style="color: #333;">Yeni Şifre Belirle</h3>
                            <p class="text-muted text-center small mb-4">Hesabınız için yeni bir şifre belirleyin.</p>

                            @if($errors->any())
                                <div class="alert alert-danger rounded-3">
                                    @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                <input type="hidden" name="token" value="{{ $token }}">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">E-posta Adresi</label>
                                    <input type="email" name="email" class="form-control p-3" style="border-radius: 10px;"
                                        value="{{ old('email', $email) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Yeni Şifre</label>
                                    <input type="password" name="password" class="form-control p-3" style="border-radius: 10px;"
                                        autocomplete="new-password" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Yeni Şifre (Tekrar)</label>
                                    <input type="password" name="password_confirmation" class="form-control p-3" style="border-radius: 10px;"
                                        autocomplete="new-password" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold"
                                    style="background-color: #FF6B81; border: none;">Şifreyi Güncelle</button>
                                <div class="mt-3 small text-muted">
                                    En az 8 karakter, bir büyük harf, bir küçük harf ve bir rakam içermelidir.
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
