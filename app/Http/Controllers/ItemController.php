<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('creator','winner')->get();

        return response()->json($items);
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
        $validate = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'starting_price'=>'required|numeric|min:0',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time',
        ]);

        $item = Item::create([
            'title'=>$validate['title'],
            'description'=>$validate['description'] ?? null,
            'starting_price'=>$validate['starting_price'],
            'current_price'=>$validate['starting_price'],
            'start_time'=>$validate['start_time'],
            'end_time'=>$validate['end_time'],
            'status'=> 'open',
            'created_by'=>$request->user()->id,
        ]);

        return response()->json([
            'message' => 'Item Berhasil Ditambahkan',
            'item' => $item,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $item->load('creator','winner','bids.user');

        return response()->json($item);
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
    public function update(Request $request, Item $item)
    {
        $item = Item::findOrFail($item->id);

        if(!$item){
             return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        $validate = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'required|string',
            'starting_price'=>'required|numeric|min:0',
            'start_time'=>'required|date',
            'end_time'=>'required|date|after:start_time',
        ]);

        $item -> update([
            'title'=>$validate['title'],
            'description'=>$validate['description'] ?? null,
            'starting_price'=>$validate['starting_price'],
            'current_price'=>$validate['starting_price'],
            'start_time'=>$validate['start_time'],
            'end_time'=>$validate['end_time'],
            'status'=> 'open',
            'created_by'=>$request->user()->id,
        ]);

        return response()->json([
            'message' => 'Item Berhasil Diperbarui',
            'item' => $item,
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json([
            'message'=>'Item Berhasil Dihapus',
        ]);
    }

    public function close(Item $item){
        if($item->status === 'closed'){
            return response()->json([
                'message'=>'Item sudah ditutup sebelumnya.',
            ], 400);
        }

        $highestBid = $item->bids()->orderBy('amount')->first();

        if(!$highestBid){
            $item->status = 'closed';
            $item->winner_id =null;
            $item->save();

            return response()->json([
                'message'=>'Item ditutup tanpa pemenang karena tidak ada penawaran.',
                'item'=>$item,
            ]);
        }
        
        $item->status = 'closed';
        $item->winner_id = $highestBid->user_id;
        $item->current_price = $highestBid->amount;
        $item->save();

        return response()->json([
            'message'=>'Item ditutup dengan Pemenang.',
            'item'=>$item->load('winner'),
            'winner'=>$highestBid->user,
            'bid'=>$highestBid,
        ]);
    }
}
