<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'gstin',
        'pan',
        'address',
        'city',
        'state',
        'postal_code',
        'phone',
        'email',
        'financial_year_start',
        'financial_year_end',
        'default_currency',
        'is_active',
    ];

    protected $casts = [
        'financial_year_start' => 'date',
        'financial_year_end' => 'date',
        'is_active' => 'boolean',
    ];

    public function accountGroups()
    {
        return $this->hasMany(AccountGroup::class);
    }

    public function accounts()
    {
        return $this->hasMany(Account::class);
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function costCenters()
    {
        return $this->hasMany(CostCenter::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
