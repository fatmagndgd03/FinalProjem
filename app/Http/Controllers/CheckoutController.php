<?php

namespace App\Http\Controllers;

use App\Models\Cicek;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $sepet = session()->get('sepet', []);
        if (empty($sepet)) {
            return redirect()->route('sepet.index')->with('error', 'Sepetiniz boş. Sipariş vermek için ürün ekleyin.');
        }

        $toplamFiyat = 0;
        foreach ($sepet as $urun) {
            $toplamFiyat += $urun['fiyat'] * $urun['adet'];
        }

        $addresses = Auth::user()->addresses;

        return view('odeme', compact('sepet', 'toplamFiyat', 'addresses'));
    }

    public function store(Request $request)
    {
        $sepet = session()->get('sepet', []);
        if (empty($sepet)) {
            return redirect()->route('sepet.index')->with('error', 'Sepetiniz boş.');
        }

        $user = Auth::user();

        if ($request->filled('address_id') && $request->address_id !== 'new') {
            $address = $user->addresses()->findOrFail($request->address_id);
            $shippingTitle = $address->title;
            $shippingCity = $address->city;
            $shippingAddress = $address->address;
        } else {
            $validated = $request->validate([
                'shipping_title' => ['required', 'string', 'max:50'],
                'shipping_city' => ['required', 'string', 'max:50'],
                'shipping_address' => ['required', 'string', 'max:500'],
                'payment_method' => ['required', 'in:Kapıda Ödeme,Kredi Kartı'],
            ], [
                'shipping_title.required' => 'Adres başlığı zorunludur.',
                'shipping_city.required' => 'Şehir zorunludur.',
                'shipping_address.required' => 'Açık adres zorunludur.',
            ]);

            $shippingTitle = $validated['shipping_title'];
            $shippingCity = $validated['shipping_city'];
            $shippingAddress = $validated['shipping_address'];

            if ($request->boolean('save_address')) {
                $user->addresses()->create([
                    'title' => $shippingTitle,
                    'city' => $shippingCity,
                    'address' => $shippingAddress,
                ]);
            }
        }

        $paymentMethod = in_array($request->payment_method, ['Kapıda Ödeme', 'Kredi Kartı'])
            ? $request->payment_method
            : 'Kapıda Ödeme';

        try {
            $order = DB::transaction(function () use ($user, $sepet, $shippingTitle, $shippingCity, $shippingAddress, $paymentMethod) {
                $total = 0;
                $itemsData = [];

                foreach ($sepet as $id => $details) {
                    $product = Cicek::lockForUpdate()->find($id);
                    if (!$product || !$product->aktif_mi) {
                        throw new \RuntimeException($details['ad'] . ' artık satışta değil.');
                    }
                    $qty = max(1, (int) $details['adet']);
                    if ($product->stok < $qty) {
                        throw new \RuntimeException($product->ad . ' için yeterli stok yok (Kalan: ' . $product->stok . ').');
                    }

                    $product->decrement('stok', $qty);
                    $total += $product->fiyat * $qty;

                    $itemsData[] = [
                        'cicek_id' => $product->id,
                        'product_name' => $product->ad,
                        'price' => $product->fiyat,
                        'quantity' => $qty,
                    ];
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'total_price' => $total,
                    'status' => 'Hazırlanıyor',
                    'order_number' => 'GF-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                    'shipping_title' => $shippingTitle,
                    'shipping_city' => $shippingCity,
                    'shipping_address' => $shippingAddress,
                    'payment_method' => $paymentMethod,
                ]);

                foreach ($itemsData as $item) {
                    $order->items()->create($item);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('sepet.index')->with('error', $e->getMessage());
        }

        session()->forget('sepet');

        return redirect()->route('profile')->with('success', 'Siparişiniz alındı! Sipariş No: #' . $order->order_number);
    }
}
