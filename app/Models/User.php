<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Mail\ResetPassword;
use App\MyClass\MyLog;
use App\MyClass\Utility;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nome',
        'cognome',
        'email',
        'password',
        'indirizzo',
        'citta',
        'cap',
        'cellulare',
        'prov',
        'note',
        'image',
        'type'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    static function GetList()
    {
        return User::all();
    }

    static function GetMyUser($email)
    {
        return User::where('email',$email)->first();
    }

    static function GetMyUserID($id)
    {
        return User::where('id',$id)->first();
    }

    static function CreateUser($data,$psw)
    {
        $result = [];
        try {              
            if (User::where('email',$data->email)->first())
            {
                $result['message'] = 'Indirizzo E-Mail presente in anagrafica';
                $result['error'] = 'true';
            } else {
                $result['data'] = User::create([
                    'nome' => $data->nome,
                    'email' => $data->email,
                    'cellulare' => $data->cellulare,
                    'password' =>  Hash::make($psw),
                    'cognome' => $data->cognome,
                    'indirizzo' => $data->indirizzo,
                    'citta' => $data->citta,
                    'cap' => $data->cap,                
                    'prov' => $data->prov,
                    'type' => $data->type
                ]);
                $result['error'] = 'false';
                $result['message'] = 'Utente Registrato Correttamente';
            }            
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }    
        return $result;
    }

    static function UpdateUser($data,$id)
    {                                
        $result = [];
        try {            
            $upd = [
                'nome' => $data->nome,                
                'cognome' => $data->cognome,
                'indirizzo' => $data->indirizzo,
                'citta' => $data->citta,
                'cap' => $data->cap,
                'cellulare' => $data->cellulare,
                'prov' => $data->prov,
                'note' => $data->note
            ];
            if( $data->hasFile('photo') ) {
                $path = $data->file('photo')->storeAs('image','user'.$id.'.'.$data->photo->extension());
                $upd['image'] = $path;  
            }             
            
            User::where('id',$id)->update($upd);            
            $result['message'] = 'Dati Aggiornati Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }
        return $result;
    }

    static function DeleteUser($id)
    {
        $result = [];
        try {
            $User = User::where('id',$id)->first();
            Utility::deleteIMG($User->image);
            User::where('id',$id)->delete();            
            $result['message'] = 'Utente Eliminato Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            MyLog::WriteLog($th->getMessage(),'0');
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
        }
        return $result;
    }

    static function UpdatePassword($data,$id)
    {                                
        $result = [];
        try {            
            $upd = [
                'password' =>  Hash::make($data->newpassword),
            ];                      
            User::where('id',$id)->update($upd);            
            $result['message'] = 'Dati Aggiornati Correttamente';
            $result['error'] = 'false';
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
            $result['error'] = 'true';
            MyLog::WriteLog($th->getMessage(),'0');
        }
        return $result;
    }

    static function RecoveryPassword($id)
    {
        $psw = Utility::create_password();
        User::where('id',$id)->update([
            'password' => Hash::make($psw)
        ]);
        $user = User::where('id',$id)->first();
        $nome = $user->nome.' '.$user->cognome;
        Mail::to($user)->send(new ResetPassword($psw,$nome));
    }
}
