<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Order extends Model
{
    /** @var array<string, int> */
    public const SERVICE_PRICES = [
        'Cuci Kering Lipat' => 7000,
        'Cuci Setrika' => 9000,
        'Setrika Saja' => 5000,
        'Cuci Express' => 12000,
    ];

    /** @var array<string, int> */
    public const PACKAGE_EXTRAS = [
        'Reguler' => 0,
        'Express' => 3000,
        'Kilat' => 5000,
    ];

    /** @var list<string> */
    public const STATUSES = [
        'Menunggu',
        'Diproses',
        'Siap Diambil',
        'Selesai',
    ];

    protected $fillable = [
        'invoice_code',
        'customer_name',
        'customer_phone',
        'service_name',
        'quantity',
        'package_type',
        'total_amount',
        'status',
        'is_paid',
        'due_at',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'quantity' => 'float',
            'total_amount' => 'integer',
            'is_paid' => 'boolean',
            'due_at' => 'datetime',
        ];
    }

    public static function generateInvoiceCode(): string
    {
        return 'INV-'.now()->format('ymdHis').'-'.strtoupper(Str::random(4));
    }

    public static function normalizePackage(?string $package): string
    {
        return match (strtolower((string) $package)) {
            'kilat' => 'Kilat',
            'express' => 'Express',
            'reguler', 'regular', '' => 'Reguler',
            default => (string) $package,
        };
    }

    public static function calculateTotal(string $service, string $package, float $weight): int
    {
        $servicePrice = self::SERVICE_PRICES[$service] ?? 0;
        $packageExtra = self::PACKAGE_EXTRAS[self::normalizePackage($package)] ?? 0;

        return (int) round(($servicePrice + $packageExtra) * $weight);
    }

    public static function calculateDueAt(string $package): Carbon
    {
        return match (self::normalizePackage($package)) {
            'Kilat' => now()->addHours(6),
            'Express' => now()->addDay(),
            default => now()->addDays(3),
        };
    }

    /**
     * @return array{totalOrders: int, processingOrders: int, readyOrders: int, revenue: int}
     */
    public static function dashboardStats(): array
    {
        return [
            'totalOrders' => self::count(),
            'processingOrders' => self::where('status', 'Diproses')->count(),
            'readyOrders' => self::where('status', 'Siap Diambil')->count(),
            'revenue' => (int) self::where('is_paid', true)->sum('total_amount'),
        ];
    }

    public function displayPackage(): string
    {
        return self::normalizePackage($this->package_type);
    }

    public function displayStatus(): string
    {
        if ($this->status === 'queued') {
            return 'Menunggu';
        }

        return $this->status;
    }
}
