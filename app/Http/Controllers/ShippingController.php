<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class ShippingController extends Controller
{
    private function api()
    {
        $key = config('services.rajaongkir.key');
        abort_unless($key, 503, 'Layanan ongkir belum dikonfigurasi.');
        return Http::baseUrl(rtrim(config('services.rajaongkir.base_url'), '/'))
            ->withHeaders(['key' => $key])->timeout(15);
    }

    public function rates(Request $request)
    {
        $request->validate([
            'province_code' => ['required', 'regex:/^\d{2}$/'], 'province_name' => 'required|string|max:100',
            'regency_code' => ['required', 'regex:/^\d{2}\.\d{2}$/'], 'regency_name' => 'required|string|max:150',
            'district_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}$/'], 'district_name' => 'required|string|max:150',
            'village_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'], 'village_name' => 'required|string|max:150',
            'courier' => 'required|string|in:jne,pos,tiki,jnt,sicepat',
        ]);
        $origin = config('services.rajaongkir.origin');
        if (!is_scalar($origin) || !ctype_digit((string) $origin) || (int) $origin < 1) {
            return response()->json(['message' => 'ID asal pengiriman RajaOngkir belum valid. Isi RAJAONGKIR_ORIGIN_ID dengan ID wilayah asal toko berupa angka.'], 503);
        }

        // Wilayah.id and RajaOngkir use separate IDs. Resolve the selected village
        // to RajaOngkir's ID server-side so the customer never has to search twice.
        $normalize = static function ($value) {
            $value = mb_strtolower(trim((string) $value));
            $value = preg_replace('/^(kabupaten|kab\.|kota administrasi|kota)\s+/u', '', $value);
            return preg_replace('/[^a-z0-9]+/u', '', $value);
        };
        $regionKey = implode('|', [$request->province_code, $request->regency_code, $request->district_code, $request->village_code]);
        $cacheKey = 'rajaongkir.destination.'.hash('sha256', $regionKey);
        $destination = Cache::get($cacheKey);
        if (!$destination) {
            $destinationResponse = $this->api()->get('/destination/domestic-destination', [
                'search' => $request->village_name, 'limit' => 100, 'offset' => 0,
            ]);
            if (!$destinationResponse->successful()) {
                $apiMessage = data_get($destinationResponse->json(), 'meta.message');
                return response()->json([
                    'message' => $destinationResponse->status() === 429
                        ? 'Pencarian tujuan sedang dibatasi RajaOngkir. Tunggu sebentar lalu pilih kurir kembali.'
                        : ($apiMessage ? 'RajaOngkir: '.$apiMessage : 'Tujuan kurir gagal dimuat.'),
                ], 422);
            }
            $destination = collect($destinationResponse->json('data', []))->first(function ($row) use ($request, $normalize) {
                return $normalize($row['province_name'] ?? '') === $normalize($request->province_name)
                    && $normalize($row['city_name'] ?? '') === $normalize($request->regency_name)
                    && $normalize($row['district_name'] ?? '') === $normalize($request->district_name)
                    && $normalize($row['subdistrict_name'] ?? '') === $normalize($request->village_name);
            });
            if ($destination) {
                Cache::put($cacheKey, $destination, now()->addDays(30));
            }
        }
        if (!$destination) {
            return response()->json(['message' => 'Kelurahan/desa ini belum tersedia pada layanan RajaOngkir. Silakan pilih wilayah lain atau hubungi admin.'], 422);
        }

        $weight = (int) ceil(Cart::instance('cart')->content()->sum(fn ($item) => $item->qty * max(1, (int) ($item->model->weight ?? 1000))));
        $weight = max(1, $weight);
        $ratesCacheKey = 'rajaongkir.rates.'.hash('sha256', implode('|', [$origin, $destination['id'], $weight, $request->courier]));
        $results = Cache::get($ratesCacheKey);
        if ($results === null) {
            $response = $this->api()->asForm()->post('/calculate/domestic-cost', [
                'origin' => $origin, 'destination' => (int) $destination['id'],
                'weight' => $weight, 'courier' => $request->courier,
            ]);
            if (!$response->successful()) {
                $apiMessage = data_get($response->json(), 'meta.message');
                return response()->json([
                    'message' => $apiMessage
                        ? 'RajaOngkir: '.$apiMessage
                        : 'Tarif ongkir tidak tersedia untuk wilayah dan kurir ini.',
                ], 422);
            }
            $results = $response->json('data', []);
            Cache::put($ratesCacheKey, $results, now()->addMinutes(10));
        }

        $rates = collect($results)->flatMap(function ($row) {
            if (isset($row['cost'])) {
                return [[
                    'courier' => $row['code'] ?? '', 'courier_name' => $row['name'] ?? ($row['code'] ?? ''),
                    'service' => $row['service'] ?? '', 'description' => $row['description'] ?? '',
                    'cost' => (int) $row['cost'], 'etd' => $row['etd'] ?? '',
                ]];
            }
            return collect($row['costs'] ?? [])->map(fn ($cost) => [
                'courier' => $row['code'] ?? '', 'courier_name' => $row['name'] ?? ($row['code'] ?? ''),
                'service' => $cost['service'] ?? '', 'description' => $cost['description'] ?? '',
                'cost' => (int) ($cost['cost'][0]['value'] ?? 0), 'etd' => $cost['cost'][0]['etd'] ?? '',
            ]);
        })->filter(fn ($rate) => $rate['cost'] > 0)->values();

        $cartFingerprint = hash('sha256', Cart::instance('cart')->content()
            ->map(fn ($item) => $item->id.':'.$item->qty.':'.$item->price.':'.($item->options->color ?? '').':'.($item->options->size ?? ''))->sort()->implode('|'));
        $region = $request->only(['province_code', 'province_name', 'regency_code', 'regency_name', 'district_code', 'district_name', 'village_code', 'village_name']);

        return response()->json($rates->map(function ($rate) use ($request, $cartFingerprint, $destination, $region) {
            $payload = json_encode($rate + [
                'user_id' => $request->user()->id,
                'destination_id' => (int) $destination['id'],
                'destination' => $region + ['zip_code' => $destination['zip_code'] ?? ''],
                'cart' => $cartFingerprint,
                'expires' => now()->addMinutes(20)->timestamp,
            ]);
            return $rate + ['quote' => base64_encode($payload).'.'.hash_hmac('sha256', $payload, config('app.key'))];
        }));
    }
}
