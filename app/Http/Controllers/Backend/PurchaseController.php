<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Product2;
use App\Models\Supplier;
use App\Models\WareHouse;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;


class PurchaseController extends Controller
{
    //


    public function AllPurchase(){
        $allData= Purchase::orderBy('id','desc')->get(); 
         return view ('admin.backend.purchase.all_purchase',compact('allData'));



    }//end method


    public function AddPurchase(){

        $suppliers=Supplier::all();
        $warehouses=Warehouse::all();
        return view('admin.backend.purchase.add_purchase',compact('suppliers','warehouses'));

    }//end method

    public function PurchaseProductSearch(Request $request){
        $query=$request->input('query');
        $warehouse_id=$request->input('warehouse_id');

        $products=Product2::where(function($q) use ($query){
            $q->where('name','like',"%{$query}%")
            ->orwhere('code','like',"%{$query}%");
        })
        ->when($warehouse_id,function($q) use ($warehouse_id){
            $q->where('warehouse_id',$warehouse_id);
        })
        ->select('id','name','code','price','product_qty')
        ->limit(10)
        ->get();
        return response()->json($products);
    }
    //end method

    public function StorePurchase(Request $request){
        $request->validate([
            'date'=>'required|date',
            'status'=>'required',
            'supplier_id'=>'required',
        ]);

        try{
            DB::beginTransaction();
            $grandTotal=0;

            $purchase=Purchase::create([
                'date'=>$request->date,
                'warehouse_id'=>$request->warehouse_id,
                'supplier_id'=>$request->supplier_id,
                'discount'=>$request->discount ?? 0,
                'shipping'=>$request->shipping ?? 0,
                'status'=>$request->status,
                'note'=>$request->note,
                'grand_total'=>0
                
            ]);


            ///Store Purchase Items & Update Stock
            foreach($request->products as $productData){
                $product=Product2::findOrFail($productData['id']);
                $netUnitCost=$priductData['net_unit_cost']??$product->price;

                if($netUnitCost === null){
                    throw new \Exception("Net Unit cost is missing for the product id".$productData['id']);

                }

                $subtotal = ($netUnitCost * $product['quantity'])-
                ($productData['discount']??0);
                $grandTotal +=$subtotal;



                PurchaseItem::create([
                    'purchase_id'=>$purchase->id,
                    'product2_id'=>$productData['id'],
                    'net_unit_cost'=>$netUnitCost,
                    'stock'=>$product->product_qty+$productData['quantity'],
                    'quantity'=>$productData['quantity'],
                    'discount'=>$productData['discount'] ?? 0,
                    'subtotal'=>$subtotal,


                ]);

                $product->increment('product_qty',$productData['quantity']);


            }


            $purchase->update(['grand_total'=>$grandTotal+$request->shipping - $request->discount]);

            DB::commit();

            $notification = array(
                'message'=>'Purchase Store successfully ',
                'alert-type'=>'success'
            );
            return redirect()->route('all.purchase')->with($notification);

             




        }catch(\Exception $e){

            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()],500);




        }
    }
    //end method

    public function EditPurchase($id){
        $editData=Purchase::with('purchaseItems.product2')->findorfail($id);
        $suppliers=Supplier::all();
        $warehouses= WareHouse::all();
        return view('admin.backend.purchase.edit_purchase',compact('editData','suppliers','warehouses'));
        
    }

    public function UpdatePurchase(Request $request,$id){

        $request->validate([
            'date' => 'required|date',
            'status' => 'required', 
        ]); 

        DB::beginTransaction(); 

        try {

            $purchase = Purchase::findOrFail($id);

            $purchase->update([
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'supplier_id' => $request->supplier_id,
                'discount' => $request->discount ?? 0,
                'shipping' => $request->shipping ?? 0,
                'status' => $request->status,
                'note' => $request->note,
                'grand_total' => $request->grand_total, 
            ]);

        /// Get Old Purchase Items 
        $oldPurchaseItems = PurchaseItem::where('purchase_id',$purchase->id)->get();

        /// Loop for old purchase items and decrement product qty
         foreach($oldPurchaseItems as $oldItem){
            $product = Product2::find($oldItem->product2_id);
            if ($product) {
                $product->decrement('product_qty',$oldItem->quantity);
                // Decrement old quantity 
            }
         }

         /// Delete old Purchase Items 
         PurchaseItem::where('purchase_id',$purchase->id)->delete();

         // loop for new products and insert new purchase items

        foreach($request->products as $product2_id => $productData){
        PurchaseItem::create([
            'purchase_id' => $purchase->id,
            'product2_id' => $product2_id,
            'net_unit_cost' => $productData['net_unit_cost']?? $product->price,
            'stock' => $productData['stock'],
            'quantity' => $productData['quantity'],
            'discount' => $productData['discount'] ?? 0,
            'subtotal' => $productData['subtotal'],  
        ]);

        /// Update product stock by incremeting new quantity 
        $product = Product2::find($product2_id);
        if ($product) {
            $product->increment('product_qty',$productData['quantity']);
            // Increment new quantity
         } 
       }

       DB::commit();

       $notification = array(
           'message' => 'Purchase Updated Successfully',
           'alert-type' => 'success'
        ); 
        return redirect()->route('all.purchase')->with($notification);  

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
          }   
    }
    // End Method 


    public function DetailsPurchase($id){
        $purchase = Purchase::with(['supplier','purchaseItems.product2'])->find($id);
        return view('admin.backend.purchase.purchase_details',compact('purchase'));

    }
     // End Method 



     ///pdf install korar code
     ////composer require barryvdh/laravel-dompdf


     public function InvoicePurchase($id){
         $purchase = Purchase::with(['supplier','warehouse','purchaseItems.product2'])->find($id);


         $pdf = Pdf::loadView('admin.backend.purchase.invoice_pdf',compact('purchase'));
         return $pdf->download('purchase_'.$id.'.pdf');

     }







}


