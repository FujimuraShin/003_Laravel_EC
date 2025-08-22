<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ECInitController extends Controller
{
    //
    public function index(){

        $items = Item::all();

        return view('ECInit',compact('items'));
    }


     public function show($id){

        $item = Item::find($id);

        return view('show',compact('item'));
    }
}
