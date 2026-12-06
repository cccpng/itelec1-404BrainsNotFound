<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BorrowRequest extends Model
{
    public const STATUSES = ['Pending', 'Ready', 'Completed'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reference_no',
        'borrower_name',
        'student_no',
        'email',
        'purpose',
        'date_needed',
        'return_date',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_needed' => 'date',
            'return_date' => 'date',
        ];
    }

    /**
     * Get the line items for this borrow request.
     */
    public function items(): HasMany
    {
        return $this->hasMany(BorrowRequestItem::class, 'borrow_request_id');
    }
}
