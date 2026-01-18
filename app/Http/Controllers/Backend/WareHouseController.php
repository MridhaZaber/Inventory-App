<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\WareHouse;
use Illuminate\Http\Request;


class WareHouseController extends Controller
{
    public function AllWareHouse()
    {
        $warehouse = WareHouse::latest()->get();
        return view('admin.backend.warehouse.all_warehouse', compact('warehouse'));
    }

    public function AddWareHouse()
    {
        return view('admin.backend.warehouse.add_warehouse');
    }

    public function StoreWareHouse(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:ware_houses,email|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
        ]);

        WareHouse::create([

            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city']

        ]);

        $notification = array(
            'message' => 'Warehouse inserted successfully!',
            'alert-type' => 'success'
        );
        return redirect()->route('all.warehouse')->with($notification);
    }

    public function EditWareHouse($id)
    {
        $warehouse = WareHouse::find($id);
        return view('admin.backend.warehouse.edit_warehouse', compact('warehouse'));
    }


    public function UpdateWareHouse(Request $request)
    {
        $ware_id = $request->id;
        

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:ware_houses,email|max:255',
            'phone' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
        ]);

        WareHouse::find($ware_id)->update([

            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city']

        ]);

        $notification = array(
            'message' => 'Warehouse updated successfully!',
            'alert-type' => 'success'
        );
        return redirect()->route('all.warehouse')->with($notification);
    }

    public function DeleteWareHouse($id){
        WareHouse::find($id)->delete();
         $notification = array(
            'message' => 'Warehouse deleted successfully!',
            'alert-type' => 'warning'
        );
        return redirect()->route('all.warehouse')->with($notification);
    }
}
