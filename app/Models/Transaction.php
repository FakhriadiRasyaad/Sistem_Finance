<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_no', 'type', 'category_id', 'user_id',
        'amount', 'description', 'notes', 'transaction_date',
        'payment_method', 'attachment',
    ];

    protected $casts = [
        'amount'           => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('transaction_date', now()->month)
                     ->whereYear('transaction_date', now()->year);
    }

    public static function generateReferenceNo(string $type): string
{
    $prefix = $type === 'income' ? 'INC' : 'EXP';
    $date   = now()->format('Ymd');
    
    // Pakai withTrashed supaya nomor tidak duplikat meski ada yang dihapus
    $count = self::withTrashed()
                 ->where('type', $type)
                 ->whereDate('created_at', today())
                 ->count() + 1;
    
    // Pastikan tidak duplikat dengan loop
    do {
        $referenceNo = "{$prefix}-{$date}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
        $exists = self::withTrashed()->where('reference_no', $referenceNo)->exists();
        if ($exists) $count++;
    } while ($exists);
    
    return $referenceNo;
}
}
