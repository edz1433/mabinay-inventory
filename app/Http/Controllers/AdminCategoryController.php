<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Properties; 

class AdminCategoryController extends Controller
{
    public function getAccount($id)
    {
        $accounts = Properties::where('category_id', $id)
            ->select('account_number', 'account_title', 'code', 'id')
            ->get();
        
        $options = "";
        foreach ($accounts as $account) {
            $options .= "<option value='".$account->id."'>".$account->code.' '.$account->account_title."</option>";
        }

        return response()->json([
            "options" => $options,
        ]);

    }

    public function getDescription($id)
    {
        $descriptions = Properties::where('id', $id)
            ->pluck('description')
            ->first();

        $options = "";
        $description_array = explode(", ", $descriptions);
        foreach ($description_array as $description) {
            $options .= "<option value='".$description."'>".$description."</option>";
        }

        return response()->json([
            "options" => $options,
        ]);
    }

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
}
