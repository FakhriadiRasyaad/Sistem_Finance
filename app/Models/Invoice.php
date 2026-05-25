<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number', 'client_id', 'user_id', 'issue_date', 'due_date',
        'status', 'subtotal', 'tax_rate', 'tax_amount', 'discount', 'total',
        'notes', 'terms', 'attachment',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'due_date'    => 'date',
        'subtotal'    => 'decimal:2',
        'tax_rate'    => 'decimal:2',
        'tax_amount'  => 'decimal:2',
        'discount'    => 'decimal:2',
        'total'       => 'decimal:2',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    public function payments()
    {
        return $this->hasMany(InvoicePayment::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'badge-secondary',
            'sent'      => 'badge-info',
            'paid'      => 'badge-success',
            'overdue'   => 'badge-danger',
            'cancelled' => 'badge-warning',
            default     => 'badge-secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'draft'     => 'Draft',
            'sent'      => 'Terkirim',
            'paid'      => 'Lunas',
            'overdue'   => 'Jatuh Tempo',
            'cancelled' => 'Dibatalkan',
            default     => 'Draft',
        };
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->payments->sum('amount');
    }

    public function getRemainingAmountAttribute(): float
    {
        return $this->total - $this->total_paid;
    }

    public static function generateInvoiceNumber(): string
    {
        $year  = now()->format('Y');
        $month = now()->format('m');
        $count = self::whereYear('created_at', $year)->whereMonth('created_at', $month)->count() + 1;
        return "INV/{$year}/{$month}/" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
