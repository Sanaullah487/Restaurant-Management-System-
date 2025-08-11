<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{

     public function add_food()
     {
        return view('admin.add_food');
     }
     public function upload_food(Request $request)
    {
    $data = new Food();
    $data->title = $request->title;
    $data->details = $request->details;
    $data->price = $request->price;

    // د عکس چک او انتقال
    if ($request->hasFile('img')) {
        $image = $request->file('img');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('food_img'), $filename);
        $data->img = $filename;
    }

    $data->save();

    return redirect()->back();

    }

    public function view_food()
     {
        $data = Food::all();
        return view('admin.show_food', compact('data'));
     }

     public function delete_food($id)
    {
       $data = Food::find($id);

    if ($data) {

        $image_path = public_path('food_img/' . $data->img);
        if (file_exists($image_path)) {
            unlink($image_path); // د عکس فایل حذف کړه
        }

        $data->delete(); // ریکارډ له ډیټابېس څخه حذف کړه
    }

    return redirect()->back();
    }
    public function update_food($id)
    {
        $data = Food::findorFail($id);
        return view('admin.update_food', compact('data'));

    }
    public function update(Request $request, $id)
    {
        $data = Food::find($id); // Find the existing record
        $data->title = $request->title;
        $data->details = $request->details;
        $data->price = $request->price;

        if ($request->hasFile('img'))
        {
        $image = $request->file('img');
        $imagename = time() . '.' . $image->getClientOriginalExtension();
        $image->move('food_img', $imagename);
        $data->img = $imagename;
        }
         $data->save();
         return redirect('/view_food');
    }

    public function orders()
    {
        $data = Order::all();
        return view('admin.order', compact('data'));

    }

    public function on_the_way($id)
    {
        $data = Order::findOrFail($id);
        $data->delivery_status = "On The Way";
        $data->save();
        return redirect()->back();

    }
    public function delivered($id)
    {
        $data = Order::findOrFail($id);
        $data->delivery_status = "Delivered";
        $data->save();
        return redirect()->back();
    }
     public function cancel($id)
    {
        $data = Order::findOrFail($id);
        $data->delivery_status = "Canceled";
        $data->save();
        return redirect()->back();
    }
    public function reservations()
    {
        $data = Book::all();
        return view('admin.reservation', compact('data'));
    }


}
