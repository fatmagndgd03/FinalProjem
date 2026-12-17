<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required' => 'Adınız soyadınız zorunludur.',
            'email.required' => 'E-posta adresi zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi giriniz.',
            'subject.required' => 'Konu zorunludur.',
            'message.required' => 'Mesajınızı giriniz.',
            'message.min' => 'Mesajınız en az 10 karakter olmalıdır.',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('iletisim')->with('success', 'Mesajınız başarıyla gönderildi. En kısa sürede dönüş yapacağız.');
    }
}
