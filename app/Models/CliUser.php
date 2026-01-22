<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CliUser extends Model
{
    use HasFactory;

    protected $table = 'clienti_comm';

    protected $fillable = [
        'id',
        'cliente_id',
        'user_id'
    ];

    static function AddUserCli($cliente_id,$user_id)
    {
        return CliUser::create([
            'cliente_id' => $cliente_id,
            'user_id' => $user_id
        ]);
    }
}
