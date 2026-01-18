<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    //

    public function AdminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $notification=array(
            
            'message'=>'Logout Successfully!',
            'alert-type'=>'success'
            );
    
            return redirect()->route('login')->with($notification); 
    }//end method

    public function AdminProfile(){

        $id=Auth::user()->id;

        $profileData= User::find($id);
        return view ('admin.admin_profile',compact('profileData'));


    }//end method


    public function ProfileStore(Request $request){

        $id= Auth::user()->id;
        $data=User::find($id);



        $data->name=$request->name;
        $data->email=$request->email;
        $data->phone=$request->phone;
        $data->address=$request->address;

        $oldPhotoPath=$data->photo;

        if($request->hasFile('photo')){
            $file=$request->file('photo');
            $filename='user_photo'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/user_image'),$filename);
            $data->photo=$filename;

            if($oldPhotoPath && $oldPhotoPath !==$filename){
                $this->deleteOldImage($oldPhotoPath);
            }
            
        }
        $data->save();
        $notification = array(
            'message'=>'Profile Updated Succesfully',
            'alert-type'=>'success'

        );
        return redirect()->back()->with($notification);

    }//end method

    private function deleteOldImage(string $oldPhotoPath) :void{
        $fullPath=public_path('upload/user_image/'.$oldPhotoPath);
        if(file_exists($fullPath)){
            unlink($fullPath);
        }
    }//private method



    public function AdminPasswordUpdate(Request $request){

        $user=Auth::user();
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);
            if(!Hash::check($request->old_password,$user->password)){
                $notification=array(
                    'message'=>'Old password does not match!',
                    'alert-type'=>'error'
                );
                return back()->with($notification);

            }

            User::whereId($user->id)->update([
                'password'=>Hash::make($request->new_password)
                
            ]);
            Auth::logout();

            $notification=array(
            
            'message'=>'Password Update Successfully!',
            'alert-type'=>'success'
            );
    
            return redirect()->route('login')->with($notification); 



    }//end method
}
