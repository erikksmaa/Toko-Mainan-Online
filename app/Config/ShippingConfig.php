<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Konfigurasi Shipping Omah Nini
 *
 * Berisi daftar kurir, layanan, dan harga ongkos kirim statis.
 * Mudah diubah tanpa menyentuh controller atau model.
 */
class ShippingConfig extends BaseConfig
{
    /**
     * Biaya admin tetap (dalam rupiah)
     */
    public int $adminFee = 2500;

    /**
     * Daftar kurir dan layanan dengan harga ongkir
     *
     * Format:
     * 'courier_key' => [
     *     'label'    => 'Nama Kurir (tampil di UI)',
     *     'icon'     => 'font-awesome-class',
     *     'services' => [
     *         'service_key' => ['label' => '...', 'cost' => 0],
     *     ],
     * ]
     */
    public array $couriers = [
        'jne' => [
            'label' => 'JNE',
            'icon' => 'fa-solid fa-truck-fast',
            'services' => [
                'regular' => ['label' => 'JNE Regular (2-3 hari)', 'cost' => 12000],
                'express' => ['label' => 'JNE Express (1-2 hari)', 'cost' => 20000],
            ],
        ],
        'pickup' => [
            'label' => 'Ambil di Toko',
            'icon' => 'fa-solid fa-store',
            'services' => [
                'pickup' => ['label' => 'Ambil Sendiri (Gratis)', 'cost' => 0],
            ],
        ],
    ];

    /**
     * Daftar metode pembayaran
     */
    public array $paymentMethods = [
        'bank_transfer' => [
            'label' => 'Transfer Bank',
            'icon' => 'fa-solid fa-building-columns',
            'channels' => [
                'mandiri' => [
                    'label' => 'Bank BNI',
                    'norek' => '1803028336',
                    'atas_nama' => 'Erik Kusuma Rais',
                ],
            ],
        ],
        'ewallet' => [
            'label' => 'E-Wallet',
            'icon' => 'fa-solid fa-wallet',
            'channels' => [
                'dana' => [
                    'label' => 'DANA',
                    'norek' => '0895422473134',
                    'atas_nama' => 'Erik Kusuma Rais',
                ],

            ],
        ],
        'cod' => [
            'label' => 'Bayar di Tempat (COD)',
            'icon' => 'fa-solid fa-hand-holding-dollar',
            'channels' => [],
        ],
    ];

    /**
     * Dapatkan info payment channel
     *
     * @param string $channel  nilai payment_channel (bca, bri, dana, dst.)
     * @return array|null
     */
    public function getChannelInfo(string $channel): ?array
    {
        foreach ($this->paymentMethods as $methodKey => $method) {
            if (isset($method['channels'][$channel])) {
                return array_merge($method['channels'][$channel], [
                    'method_key' => $methodKey,
                    'channel_key' => $channel,
                ]);
            }
        }
        return null;
    }

    /**
     * Dapatkan info shipping cost berdasarkan kurir + layanan
     *
     * @param string $courier  key kurir (jne, jnt, dst.)
     * @param string $service  key layanan (regular, express, dst.)
     * @return int  harga ongkir dalam rupiah (0 jika tidak ditemukan)
     */
    public function getShippingCost(string $courier, string $service): int
    {
        return $this->couriers[$courier]['services'][$service]['cost'] ?? 0;
    }

    /**
     * Tentukan tipe payment method berdasarkan channel
     *
     * @param string $channel
     * @return string  'bank_transfer' | 'ewallet' | 'cod'
     */
    public function getPaymentType(string $channel): string
    {
        if ($channel === 'cod') {
            return 'cod';
        }

        foreach ($this->paymentMethods as $methodKey => $method) {
            if (isset($method['channels'][$channel])) {
                return $methodKey;
            }
        }

        return 'bank_transfer';
    }

    // ─── Koordinat Toko ───────────────────────────────────────────────────────

    /** Latitude toko Omah Nini (Tasikmalaya) */
    public float $storeLat = -6.8606;
    /** Longitude toko Omah Nini */
    public float $storeLng = 109.5700;

    /** Rate ongkir per km (rupiah) */
    public int $ratePerKm = 3000;
    /** Ongkir minimum */
    public int $minShipping = 8000;
    /** Ongkir maksimum */
    public int $maxShipping = 50000;
    /** Radius gratis ongkir (km) */
    public float $freeRadius = 5.0;
    /** Subtotal minimum untuk gratis ongkir */
    public int $freeShippingMinSubtotal = 150000;

    /**
     * Hitung jarak (km) antara dua koordinat menggunakan Haversine formula
     */
    public function haversineDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /**
     * Hitung ongkir dinamis berdasarkan jarak dari toko ke user
     *
     * @param float|null $userLat   Latitude user (null = gunakan flat rate)
     * @param float|null $userLng   Longitude user
     * @param int        $subtotal  Subtotal order (untuk cek gratis ongkir)
     * @return array ['cost'=>int, 'distance'=>float, 'note'=>string]
     */
    public function calculateDistanceCost(?float $userLat, ?float $userLng, int $subtotal = 0): array
    {
        // Belum set lokasi
        if ($userLat === null || $userLng === null) {
            return ['cost' => 0, 'distance' => null, 'note' => 'Lokasi belum diset'];
        }

        $distance = $this->haversineDistance($this->storeLat, $this->storeLng, $userLat, $userLng);

        // Gratis ongkir: dalam radius DAN subtotal cukup
        if ($distance <= $this->freeRadius && $subtotal >= $this->freeShippingMinSubtotal) {
            return [
                'cost' => 0,
                'distance' => $distance,
                'note' => "Gratis (belanja ≥ Rp " . number_format($this->freeShippingMinSubtotal, 0, ',', '.') . " & jarak ≤ {$this->freeRadius}km)",
            ];
        }

        $raw = (int) round($distance * $this->ratePerKm);
        $cost = max($this->minShipping, min($this->maxShipping, $raw));

        return [
            'cost' => $cost,
            'distance' => $distance,
            'note' => number_format($distance, 1) . ' km dari toko',
        ];
    }
}
