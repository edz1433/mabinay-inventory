<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Item;

class AdminItemController extends Controller
{
    public function store(Request $request)
    {
           $validator = Validator::make($request->all(), [
                'item_description'=>'unique:items',
           ]);

            if($validator->fails()){
                return redirect()->route('items')->with('error', 'Item Already Exist!');
            }
            else{
                $data = $request->only([
                    'item_description'
                ]);

                $data['item_description'] = ucfirst($request->item_description);

                DB::table('items')->insert($data);

                return redirect()->route('items')->with('message', 'Added Successfully.');
            }
    }

    public function edit($id)
    {
        $items = Item::find($id);
        return response()->json([
            'status'=>200,
            'items'=>$items,
        ]);
    }

    public function update(Request $request)
    {
        $select = Item::where('item_description', $request->item_description)->where('id', '!=', $request->items_id)->exists();
        if($select){
            return redirect()->route('items')->with('error', 'Item Already Exist!');
        }
        else{
            $update = [
                'item_description'=>$request->input('item_description'),
            ];
            DB::table('items')->where('id', $request->items_id)->update($update);

            return redirect()->route('items')->with('message', 'Updated Successfully!');
        }
    }



    
}
