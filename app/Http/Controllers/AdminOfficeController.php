<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Office;

class AdminOfficeController extends Controller
{
    public function store(Request $request)
    {
        try {
            $attributes = $request->all();
            Office::createNewOffice($attributes);
            return redirect()->route('offices')->with('message', 'Added Successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
      
    }

    public function edit($id)
    {
        $decrypted_id=decrypt($id);
        $offices = Office::find($decrypted_id);
        return response()->json([
            'status'=>200,
            'encrypted_id'=>$id,
            'offices'=>$offices,
        ]);
    }

    public function update(Request $request)
    {
        try {
            $attributes = $request->all();
            $attributes['office_id'] = $request->office_id;
            Office::updateOffice($attributes);
            return redirect()->route('offices')->with('message', 'Updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete($id){
        $decrypted_id=decrypt($id);
        $offices = Office::find($decrypted_id);
        $offices->delete();

        return response()->json([
            'status'=>200,
            'id'=>$decrypted_id,
            'message'=>'Deleted Successfully.',
        ]);
    }

}
