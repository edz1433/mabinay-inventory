<?php

namespace App\Http\Controllers;

use App\Models\Purchases;
use App\Models\Office;
use App\Models\Property;
use App\Models\Category;
use App\Models\Properties;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminPurchasesController extends Controller
{
    public function store(Request $request)
    {
        $purchase = new Purchases;

        $date = Carbon::now();
        $formattedDate = $date->format('Y-m');

        $purchase->categories_id = 0;
        $purchase->properties_id = 0;
        $purchase->description = 0;
        
        $lastItemNumber = Purchases::where([
            'item_id' => $request->input('item_id'),
            'property_id' => $request->input('property_id'),
        ])->max('item_number');

        $newItemNumber = str_pad($lastItemNumber + 1, 3, '0', STR_PAD_LEFT);

        if($request->property_id == "1" || $request->property_id == "2"){

            $office=Office::find($request->office_id);
            $officeCode = $office->office_code;
            
            $propertyCodeGen = $formattedDate.'-'.$request->serial_number.'-'.$officeCode;
            
            $item_cost = str_replace(',', '', $request->input('item_cost'));
            $total_cost = str_replace(',', '', $request->input('total_cost'));

            $purchase->office_id = $request->input('office_id');
            $purchase->item_id = $request->input('item_id');
            $purchase->item_descrip = $request->input('item_descrip');
            $purchase->serial_number = $request->input('serial_number');
            $purchase->unit = $request->input('unit');
            $purchase->item_cost = $item_cost;
            $purchase->qty = $request->input('qty');
            $purchase->total_cost = $total_cost;
            $purchase->property_id = $request->input('property_id');
            $purchase->item_number = $newItemNumber;
            $purchase->property_no_generated = $propertyCodeGen;
            $purchase->date_acquired = $request->input('date_aquired');
            $purchase->date_stat = $date->format('Y-m-d');
            $purchase->save();

            return redirect()->back()->with('message', 'Added successfully.');
        }

        if($request->property_id == "3"){

            $property=Property::find($request->property_id);
            $propertyCode = "07";

            $categories=Category::find($request->category_id);
            $categoriesCode = $categories->cat_code;

            $properties=Properties::find($request->properties_id);
            $propertiesCode = $properties->code;

            $office=Office::find($request->office_id);
            $officeCode = $office->office_code;
            
            $propertyCodeGen = $formattedDate.'-'.$propertyCode.'-'.$categoriesCode.'-'.$propertiesCode.'-'.$newItemNumber.'-'.$officeCode;

            $item_cost = str_replace(',', '', $request->input('item_cost'));
            $total_cost = str_replace(',', '', $request->input('total_cost'));

            $purchase->office_id = $request->input('office_id');
            $purchase->categories_id = $request->input('category_id');
            $purchase->properties_id = $request->input('properties_id');
            $purchase->item_id = $request->input('item_id');
            $purchase->item_descrip = $request->input('item_descrip');
            $purchase->serial_number = $request->input('serial_number');
            $purchase->unit = $request->input('unit');
            $purchase->item_cost = $item_cost;
            $purchase->qty = $request->input('qty');
            $purchase->total_cost = $total_cost;
            $purchase->property_id = $request->input('property_id');
            $purchase->item_number = $newItemNumber;
            $purchase->property_no_generated = $propertyCodeGen;
            $purchase->date_acquired = $request->input('date_aquired');
            $purchase->date_stat = $date->format('Y-m-d');
           
            if($request->description == "-1"){
                $purchase->description = $request->input('other_description');
            }
            if($request->description !== "-1"){
                $purchase->description = $request->input('description');
            }

            $purchase->save();
              
            return redirect()->back()->with('message', 'Added Successfully.');
        }

      
    }

    public function updateStatus(Request $request){
        $id = $request->input('inventory_id');
        $purchases = Purchases::find($id);
    
        $purchases->date_stat = $request->input('date_stat');
        $purchases->status = $request->input('inventory_stat');
        $purchases->save();
    
        return redirect()->back()->with('message', 'Updated Successfully.');
    }
    

    public function delete($id){
        $purchases = Purchases::find($id);
        $purchases->delete();

        return response()->json([
            'status'=>200,
            'message'=>'Deleted Successfully',
        ]);
    }

    public function inventorySearch(Request $request)
    {
        // Retrieve form input values
        $property = $request->input('property');
        $date1 = $request->input('date1');
        $date2 = $request->input('date2');

        // Store form data in session
        $request->session()->put('property', $property);
        $request->session()->put('date1', $date1);
        $request->session()->put('date2', $date2);

        // Perform your search or further processing here

        // Redirect back or to a different page
        return redirect()->back();
    }
    
    public function printInventory($id)
    {
        $purchase = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
            ->join('items', 'purchases.item_id', '=', 'items.id')
            ->select('purchases.*', 'offices.*', 'items.*')
            ->findOrFail($id);

        // Return a view with the formatted content for printing
        return view('admin.print_purchase', compact('purchase'));
    }

    public function printCheck(Request $request)
    { 
        $id = $request->input('id');
        $purchases = Purchases::find($id);
        $print_stat = $purchases->print_stat;
    
        if ($print_stat == 1) {
            $purchases->print_stat = 0;
        } else {
            $purchases->print_stat = 1;
        }
    
        $purchases->save();
    
        return response()->json([
            'status' => 200,
            'message' => 'Updated Successfully',
        ]);
    }
    

}
