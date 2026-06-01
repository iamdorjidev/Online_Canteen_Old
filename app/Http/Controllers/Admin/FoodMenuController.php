<?php

namespace App\Http\Controllers\Admin;
use App\Foodmenu;
use Illuminate\Http\Request;
use App\Http\Controllers\controller;
class FoodMenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = Foodmenu::latest()->paginate(7);
        return view('admin.index')->with('data',$data);
                
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    =>  'required|alpha|max:255|min:3',
            'category'    =>  'required',
            'price'     =>  'required',
            'photo'         =>  'required|image'
        ]);

        $photo = $request->file('photo');

        $new_name = rand() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('images'), $new_name);
        $form_data = array(
            'name'       =>   $request->name,
            'category'        =>   $request->category,
            'price'       =>   $request->price,
            'photo'            =>   $new_name
        );

        Foodmenu::create($form_data);

        return redirect('foodmenu')->with('success', 'Data Added successfully.');
 
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
          $data = Foodmenu::findOrFail($id);
        return view('admin.view', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
          $data = Foodmenu::findOrFail($id);
        return view('admin.editfood')->with('data',$data);
       
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $photo_name = $request->hidden_image;
        $photo = $request->file('photo');
        if($photo != '')
        {
            $request->validate([
                'name'    =>  'required',
                'category'     =>  'required',
                'price'     =>  'required',
                'photo'         =>  'image|max:2048'
            ]);

            $photo_name = rand() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('images'), $photo_name);
        }
        else
        {
            $request->validate([
               'name'    =>  'required',
                'category'     =>  'required',
                'price'     =>  'required'
            ]);
        }

        $form_data = array(
            'name'       =>   $request->name,
            'category'        =>   $request->category,
            'price'       =>   $request->price,
            'photo'            =>   $photo_name
        );
  
        Foodmenu::whereId($id)->update($form_data);

        return redirect('foodmenu')->with('success', 'Data is successfully updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $data = Foodmenu::findOrFail($id);
        $data->delete();

        return redirect('foodmenu')->with('success', 'Data is successfully deleted');
    }
}
