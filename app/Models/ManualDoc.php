<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManualDoc extends Model
{
    use HasFactory;
    protected $fillable = [
      'id',
      'date',
      'bill_number',
      'document_type',
      'debitor_id',
      'creditor_id',
      'amount',
      'notes',
      'state',
      'user_ins',
      'user_upd',


//       Backend Logic

// If document_type = 'client_to_safe':

// debitor is a client

// creditor is a safe

// If document_type = 'safe_to_supplier':

// debitor is a safe

// creditor is a client

    ];
}
