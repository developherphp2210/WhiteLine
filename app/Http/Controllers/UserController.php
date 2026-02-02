<?php

namespace App\Http\Controllers;

use App\Mail\RegistrazioneUtente;
use App\Models\Clienti;
use App\Models\Tordini;
use App\Models\User;
use App\MyClass\Utility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{

    public function login()
    {        
        return redirect('/dashboard');
        
    }

    public function logout(Request $request)
    {                
        Auth::logout(); 
        $request->session()->invalidate(); 
        $request->session()->regenerateToken();
        return redirect('/index');                
    }

    public function dash(Request $request){                   
        $user = session('user');        
                              
        $title['titolo'] = 'DashBoard';
        $title['index'] = 1;                
        return view('dashboard')->with(['title' => $title,'index' => '1']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dati['dati'] = User::GetList();        
        $title['titolo'] = 'Lista Accessi';
        $title['index'] = 51;                
        return view('listautenti')->with(['title' => $title,'index' => '51','dati' => $dati]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $psw = Utility::create_password();        
        $result = User::CreateUser($request,$psw);
        $result['password'] = $psw;
        $result['title'] = 'Inserimento Cliente';                    
        if ($result['error'] == 'false')
        {                            
            Mail::to($result['data'])->send(new RegistrazioneUtente($result));             
            session()->flash('result',$result);               
            return redirect()->back();
        } else {
            session()->flash('result',$result); 
            return redirect()->back();
        }  
    }

    public function resetpassword(Request $request)
    {
        $user = User::GetMyUser($request->email);
        if ($user <> ''){
            User::RecoveryPassword($user->id);
            return redirect('/index')->withErrors(['errors' => 'Ti abbiamo inviato una mail con una nuova password !!']);
        } else {
            return redirect()->back()->withErrors(['errors' => 'Indirizzo EMail non presente in anagrafica']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $page,string $id)
    {
        $dati['user'] = User::GetMyUserID($id);
        $dati['page'] = $page;
        $dati['clienti'] = Clienti::GetListUser(session('user')->id);
        $dati['ordini'] = Tordini::GetListUser(session('user')->id);
        $title['titolo'] = 'Il mio Account';
        $title['index'] = 0;                
        return view('account_page')->with(['title' => $title,'index' => '0','dati' => $dati]);
    }

    public function showUser(string $id)
    {
        $dati['user'] = User::GetMyUserID($id);        
        $title['titolo'] = 'Scheda Utente';
        $title['index'] = 51;                
        return view('schedautente')->with(['title' => $title,'index' => '51','dati' => $dati]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tmp = User::UpdateUser($request,$id);      
        $user = User::where('id',$id)->first(); 
        if ($request->email === session('user')->email)
        {
            session()->put('user',$user);          
        }
        $result['title'] = 'Aggiornamento Anagrafica';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    public function cambioPsw(Request $request,string $id)
    {
        $tmp = User::UpdatePassword($request,$id);                            
        $result['title'] = 'Aggiornamento Anagrafica';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tmp = User::DeleteUser($id);                            
        $result['title'] = 'Aggiornamento Anagrafica';        
        $result['message'] = $tmp['message'];
        $result['error'] = $tmp['error'];
        session()->flash('result',$result);
        return redirect()->back();
    }
}
