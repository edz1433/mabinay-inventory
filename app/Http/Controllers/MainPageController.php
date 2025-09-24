<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Purchases;

class MainPageController extends Controller
{
    public function dashboard(){
        $property1 = DB::table("property")->where('id', 3)->get();
        $users = DB::table("users")->get();
        $offices = DB::table("offices")->get();
        $items = DB::table("items")->get();
        $purchases = DB::table("purchases")->get();
        
        return view("admin.dashboard")->with('nav', "dashboard")->with('properties', $property1)->with('users', $users)->with('offices', $offices)->with('items', $items)->with('purchases', $purchases);
    }

    public function property($id){
        $categories = DB::table("categories")->where('property_id', $id)->get();

        $properties = DB::table("properties")
                  ->join("categories", "properties.category_id", "=", "categories.id")
                  ->where('properties.property_id', $id)
                  ->orderBy('properties.account_number', 'asc')
                  ->select('properties.*', 'categories.cat_name')
                  ->get();
                     
        $property1 = DB::table("property")->where('id', $id)->get();
        $property = DB::table("property")->where('id', $id)->get();
        return view("admin.property")->with('nav', 'property')->with('properties', $property)->with('properties1', $property1)->with('categories', $categories)->with('pros', $properties);
    }

    public function user(){
        $property1 = DB::table("property")->where('id', 3)->get();
        $user = DB::table('users')->where('role', '!=', 'Super Admin')->get();
        return view("admin.user")->with('nav', 'user')->with('users', $user)->with('properties', $property1);
    }

    public function items(){
        $property = DB::table("property")->where('id', 3)->get();
        $items = DB::table('items')->get();
        return view("admin.items")->with('nav', 'items')->with('items', $items)->with('properties', $property);
    }

    public function inventory(){
        $categories = DB::table("categories")->get();
        $offices = DB::table("offices")->get();
        $items = DB::table("items")->get();
        $property = DB::table("property")->get();
        $property1 = DB::table("property")->where('id', 3)->get();

        // $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
        // ->join('property', 'purchases.property_id', '=', 'property.id')
        // ->join('categories', 'purchases.categories_id', '=', 'categories.id')
        // ->join('properties', 'purchases.properties_id', '=', 'properties.id')
        // ->join('items', 'purchases.item_id', '=', 'items.id')
        // ->select('purchases.*', 'property.property_name', 'offices.office_code', 'categories.cat_name', 'properties.code', 'items.item_description')
        // ->get();

        $propertyId = session('property'); // Assuming 'property' is the session key for the property ID
        $date1 = session('date1');
        $date2 = session('date2');

        $propertyId = session('property'); // Assuming 'property' is the session key for the property ID
        $date1 = session('date1');
        $date2 = session('date2');

        if($propertyId != "" && $date1 != "" && $date2 != ""){

            if($propertyId != "All"){
                $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
                ->join('property', 'purchases.property_id', '=', 'property.id')
                ->join('items', 'purchases.item_id', '=', 'items.id')
                ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
                ->where('purchases.property_id', $propertyId)
                ->whereBetween('purchases.date_acquired', [$date1, $date2])
                ->latest('purchases.id')
                ->get();
            }
            else{
                $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
                ->join('property', 'purchases.property_id', '=', 'property.id')
                ->join('items', 'purchases.item_id', '=', 'items.id')
                ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
                ->whereBetween('purchases.date_acquired', [$date1, $date2])
                ->latest('purchases.id')
                ->get();
            }
        }

        elseif($propertyId == "" && $date1 != "" && $date2 != ""){
            $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
            ->join('property', 'purchases.property_id', '=', 'property.id')
            ->join('items', 'purchases.item_id', '=', 'items.id')
            ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
            ->whereBetween('purchases.date_acquired', [$date1, $date2])
            ->latest('purchases.id')
            ->get();
        }

         elseif($propertyId != "" && $date1 == "" && $date2 == ""){
            if($propertyId != "All"){
                $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
                ->join('property', 'purchases.property_id', '=', 'property.id')
                ->join('items', 'purchases.item_id', '=', 'items.id')
                ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
                ->where('purchases.property_id', $propertyId)
                ->latest('purchases.id')
                ->get();
            }
            else{
                $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
                ->join('property', 'purchases.property_id', '=', 'property.id')
                ->join('items', 'purchases.item_id', '=', 'items.id')
                ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
                ->latest('purchases.id')
                ->get();
            }
        }

        else{
            $purchases = Purchases::join('offices', 'purchases.office_id', '=', 'offices.id')
            ->join('property', 'purchases.property_id', '=', 'property.id')
            ->join('items', 'purchases.item_id', '=', 'items.id')
            ->select('purchases.*', 'property.property_name', 'property.abbreviation', 'offices.office_name', 'offices.abbreviation as office_abbreviation', 'offices.office_code', 'items.item_description')
            ->latest('purchases.id')
            ->get();
        }
        

        return view("admin.inventory")->with('nav', 'purchases')->with('purchases', $purchases)->with('properties', $property1)->with('propertiesall', $property)->with('offices', $offices)->with('items', $items)->with('categories', $categories);
    }

    public function offices(){
        $property = DB::table("property")->where('id', 3)->get();
        $offices = DB::table('offices')->get();
        return view("admin.offices")->with('nav', 'offices')->with('offices', $offices)->with('properties', $property);
    }
}
