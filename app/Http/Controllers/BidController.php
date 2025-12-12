<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function store(Request $request, Item $item){
        $validate = $request->validate([
            'amount'=>'required|numeric|min:0',
        ]);

        if($item->status !== 'open'){
            return response()->json([
                'message'=>'Penawaran Sedang Tidak Dibuka.',
            ], 400);
        }

        if(!$item->isActive()){
            return response()->json([
                'message'=>'Penawaran Tidak Aktif Berdasarkan waktu.',
            ], 400);
        }

        $bidAmount = $validate['amount'];

        if($bidAmount <= $item->current_price){
            response()->json([
                'message'=>'Penawaran harus lebih tinggi dari harga saat ini.',
            ], 400);
        }

        $bid = Bid::create([
            'item_id'=>$item->id,
            'user_id'=>$request->user()->id,
            'amount'=>$bidAmount,
        ]);

        $item->current_price = $bidAmount;
        $item->save();

        return response()->json([
            'message'=>'Penawaran Berhasil Diajukan.',
            'bid'=>$bid,
        ], 201);
    }


}
