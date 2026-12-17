<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Address;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Profil sayfasını görüntüler.
     */
    public function show()
    {
        $user = Auth::user();
        $addresses = $user->addresses;
        $orders = $user->orders()->with('items')->latest()->get();

        return view('profil', [
            'user' => $user,
            'addresses' => $addresses,
            'orders' => $orders,
            'photoUrl' => $this->photoUrl($user->id),
        ]);
    }

    /**
     * Profil fotoğrafı yolunu bulur (storage/app/public/profile-photos/user-{id}.*).
     */
    private function existingPhotos(int $userId): array
    {
        return glob(storage_path('app/public/profile-photos/user-' . $userId . '.*')) ?: [];
    }

    private function photoUrl(int $userId): ?string
    {
        $files = $this->existingPhotos($userId);
        if (empty($files)) {
            return null;
        }

        return asset('storage/profile-photos/' . basename($files[0])) . '?v=' . filemtime($files[0]);
    }

    /**
     * Profil fotoğrafı yükler.
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Lütfen bir fotoğraf seçin.',
            'photo.image' => 'Dosya bir resim olmalıdır.',
            'photo.mimes' => 'Fotoğraf jpg, png veya webp olmalıdır.',
            'photo.max' => 'Fotoğraf en fazla 2 MB olabilir.',
        ]);

        $userId = Auth::id();
        foreach ($this->existingPhotos($userId) as $old) {
            @unlink($old);
        }

        $file = $request->file('photo');
        $file->storeAs('profile-photos', 'user-' . $userId . '.' . $file->extension(), 'public');

        return back()->with('success', 'Profil fotoğrafınız güncellendi.');
    }

    /**
     * Profil fotoğrafını kaldırır.
     */
    public function destroyPhoto()
    {
        foreach ($this->existingPhotos(Auth::id()) as $old) {
            @unlink($old);
        }

        return back()->with('success', 'Profil fotoğrafı kaldırıldı.');
    }

    /**
     * Kullanıcı bilgilerini günceller.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        return back()->with('success', 'Profil bilgileriniz güncellendi.');
    }

    /**
     * Kullanıcı şifresini günceller.
     */
    public function updatePassword(Request $request)
    {
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', Password::min(8)->mixedCase()->numbers()],
        ], [
            'current_password.required' => 'Eski şifrenizi giriniz.',
            'current_password.current_password' => 'Eski şifre hatalı.',
            'password.required' => 'Yeni şifre giriniz.',
            'password.confirmed' => 'Yeni şifre ve tekrarı aynı değil.',
            'password.different' => 'Yeni şifre eski şifreyle aynı olamaz.',
            'password.min' => 'Yeni şifre en az 8 karakter olmalıdır.',
            'password.mixed' => 'Yeni şifre en az bir büyük ve bir küçük harf içermelidir.',
            'password.numbers' => 'Yeni şifre en az bir rakam içermelidir.',
        ]);

        Auth::user()->update(['password' => $request->password]);

        return back()->with('success', 'Şifreniz güncellendi.');
    }

    /**
     * Yeni adres ekler.
     */
    public function storeAddress(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:50',
            'address' => 'required|string',
            'city' => 'required|string|max:50',
        ]);

        Auth::user()->addresses()->create($request->all());

        return back()->with('success', 'Yeni adres başarıyla eklendi.');
    }

    /**
     * Adresi siler.
     */
    public function destroyAddress(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }

        $address->delete();

        return back()->with('success', 'Adres silindi.');
    }
}
