<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Properties;
use Illuminate\Http\Request;

class AdminPopertiesController extends Controller
{
    public function store(Request $request)
    {
        try {
            $attributes = $request->all();
            Properties::createNewProperty($attributes);
            return redirect()->back()->with('message', 'Added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
      
    }

    public function edit($id)
    {
        $properties = Properties::find($id);
        $catid = $properties->category_id;
        $catcode = Category::find($catid);
        return response()->json([
            'status'=>200,
            'properties'=>$properties,
            'catcode'=>$catcode->cat_code,
        ]);
    }

    public function update(Request $request)
    {
        try {
            $attributes = $request->all();
            $properties = Properties::find($request->property_id);
            $id = $properties->property_id;

            Properties::updateProperties($attributes);
            return redirect()->route('property', ['id' => $id])->with('message', 'Updated Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete($id){
        $properties = Properties::find($id);
        $properties->delete();

        return response()->json([
            'status'=>200,
            'message'=>'Deleted Successfully',
        ]);
    }
}
