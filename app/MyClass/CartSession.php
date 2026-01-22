<?php
namespace App\MyClass;

use App\Models\Articoli;

class CartSession
{
    static function InsertCart($data,$artid)
    {
        $art = Articoli::ShowArticle($artid);
        if (session('cart') != '')
        {            
            $cart = session('cart');
            $sum = session('cartsum');
            $key = '';
            $key = array_search($artid,array_column($cart,'artid'));
            if ($key != '')
            {
                $tmp = $cart[$key];
                $totnumber = $tmp['quantita'] + $data->items;                
                $cart[$key] = [
                    'artid' => $artid,
                    'nome' => $tmp['nome'],
                    'image' => $art['image'],
                    'prezzo' => $art['prezzo'],
                    'sconto' => $art['sconto'],
                    'quantita' => $totnumber
                ];
            } else {
                array_push($cart,[
                    'artid' => $artid,
                    'nome' => $art->nome,
                    'image' => $art->image,
                    'prezzo' => $art->prezzo,
                    'sconto' => $art->sconto,
                    'quantita' => $data->items
                ]);
            }
            $sum = $sum + $data->items;
            session()->put('cartsum',$sum);
            session()->put('cart',$cart);
        } else {
            $cart[] = [
                'artid' => $artid,
                'nome' => $art->nome,
                'image' => $art->image,
                'prezzo' => $art->prezzo,
                'sconto' => $art->sconto,
                'quantita' => $data->items
            ];
            session()->put('cart',$cart);
            session()->put('cartsum',$data->items);
        }   
    }

    static function InsertCartFast($artid)
    {
        $art = Articoli::ShowArticle($artid);
        if (session('cart') != '')
        {            
            $cart = session('cart');
            $sum = session('cartsum');
            $key = '';
            $key = array_search($artid,array_column($cart,'artid'));
            if ($key != '')
            {
                $tmp = $cart[$key];
                $totnumber = $tmp['number'] + 1;                
                $cart[$key] = [
                    'artid' => $artid,
                    'name' => $tmp['name'],
                    'image' => $art['image'],
                    'price' => $art['price'],
                    'discount' => $art['discount'],
                    'number' => $totnumber
                ];
            } else {
                array_push($cart,[
                    'artid' => $artid,
                    'name' => $art->name,
                    'image' => $art->image,
                    'price' => $art->price,
                    'discount' => $art->discount,
                    'number' => '1'
                ]);
            }
            $sum = $sum + 1;
            session()->put('cartsum',$sum);
            session()->put('cart',$cart);
        } else {
            $cart[] = [
                'artid' => $artid,
                'name' => $art->name,
                'image' => $art->image,
                'price' => $art->price,
                'discount' => $art->discount,
                'number' => '1'
            ];
            session()->put('cart',$cart);
            session()->put('cartsum',1);
        }   
    }

    static function CartDeleteSession($key)
    {
        $cart = session('cart');
        $sum = session('cartsum');
        if (count($cart) > 1){        
            // $key = array_search($artid,array_column($cart,'artid'));
            $sum = $sum - $cart[$key]['quantita'];
            unset($cart[$key]);            
            session()->put('cartsum',$sum);
            session()->put('cart',$cart);
        } else {
            unset($cart);
            session()->forget('cartsum');
            session()->forget('cart');
        }    
        
    }

    static function CardAddItems($key)
    {
        $cart = session('cart');        
        $sum = session('cartsum');
        // dd($cart);
        // $key = array_search($artid,array_column($cart,'artid'));
        $sum = $sum + 1;
        $cart[$key]['quantita'] = $cart[$key]['quantita'] + 1;
        // $totnumber = $tmp['number'] + 1;                
        // $cart[$key] = [
        //     'artid' => $artid,
        //     'name' => $tmp['name'],
        //     'image' => $tmp['image'],
        //     'price' => $tmp['price'],
        //     'discount' => $tmp['discount'],
        //     'number' => $totnumber
        // ];
        session()->put('cart',$cart);
        session()->put('cartsum',$sum);
    }

    static function CardDelItems($key)
    {
        $cart = session('cart');        
        $sum = session('cartsum');
        // $key = array_search($artid,array_column($cart,'artid'));
        $sum = $sum - 1;
        
        
        if ($cart[$key]['quantita'] == '0'){
            unset($cart[$key]);
        } else {        
            $cart[$key]['quantita'] = $cart[$key]['quantita'] - 1;
            // $totnumber = $tmp['number'] - 1;                
            // $cart[$key] = [
            //     'artid' => $artid,
            //     'name' => $tmp['name'],
            //     'image' => $tmp['image'],
            //     'price' => $tmp['price'],
            //     'discount' => $tmp['discount'],
            //     'number' => $totnumber
            // ];
        }
        session()->put('cart',$cart);
        session()->put('cartsum',$sum);
    }

    

}