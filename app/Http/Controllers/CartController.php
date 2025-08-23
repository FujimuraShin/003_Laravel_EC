<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Item;
use App\Models\Cart;

class CartController extends Controller
{
    //

   

    function index($id){

        //商品詳細からの、カート情報を、テーブルに登録
        
        Cart::create([
            'itemID' => $id,
        ]);
        

        //$cart = Cart::truncate();

        //テーブル情報を全件、取得
        $carts = Cart::all();

        //カート情報より、商品情報を取得
        $num=0;
        foreach($carts as $cart){
            $data = Item::where('id',$cart -> itemID)->first();
            //array_push($selects,$data);
            $selects[$num] = $data;
            $num++;
        }


        return view('cart',compact('selects'));
    
    }
}
