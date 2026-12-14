<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class RegionController extends Controller
{
    private function data(string $endpoint): array
    {
        return Cache::remember('wilayah.'.str_replace('/', '.', $endpoint), now()->addHours(24), function () use ($endpoint) {
            $response = Http::timeout(10)->get('https://wilayah.id/api/'.$endpoint.'.json');
            abort_unless($response->successful(), 502, 'Data wilayah.id sedang tidak dapat diakses.');
            return $response->json('data', []);
        });
    }

    public function provinces() { return response()->json($this->data('provinces')); }

    public function regencies(string $province)
    {
        abort_unless(preg_match('/^\d{2}$/', $province), 404);
        return response()->json($this->data('regencies/'.$province));
    }

    public function districts(string $regency)
    {
        abort_unless(preg_match('/^\d{2}\.\d{2}$/', $regency), 404);
        return response()->json($this->data('districts/'.$regency));
    }

    public function villages(string $district)
    {
        abort_unless(preg_match('/^\d{2}\.\d{2}\.\d{2}$/', $district), 404);
        return response()->json($this->data('villages/'.$district));
    }
}
