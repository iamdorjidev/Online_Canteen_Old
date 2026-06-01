<?php
namespace App\Http\Controllers\Admin;

use App\Credit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
class CreditController extends Controller
{
    public function index(){
        $data=Credit::all();
    	return view('admin.credit.credit')->with('data',$data);

    }
     public function create()
    {
         return view('admin.create');
    }


    public function store(Request $request){

        $request->validate([
            'name'    =>  'required|alpha|max:255|min:3',
            'enrollmentnumber'    =>  'required',
            'year'     =>  'required',
            'creditamount'         =>  'required'
        ]);
        $data = array(
            'name'       =>   $request->name,
            'enrollmentnumber'        =>   $request->enrollmentnumber,
            'year'       =>   $request->year,
            'creditamount'            =>   $request ->creditamount
        );

        Credit::create($data);
    	return redirect('credit')->with('status','Data Added successfully.');
    }

    public function edit( $id)
    {
          $data = Credit::findOrFail($id);
        return view('admin.credit.edit')->with('data',$data);
    }



     public function update(Request $request, $id){

     $request->validate([
               'name'    =>  'required',
                'enrollmentnumber'     =>  'required',
                'year'     =>  'required',
                'creditamount'     =>  'required'
            ]);

        $data = array(
            'name'       =>   $request->name,
            'enrollmentnumber'    =>   $request->enrollmentnumber,
            'year'       =>   $request->year,
            'creditamount'     =>   $request->creditamount
        );
  
       $data = Credit::whereId($id)->update($data);

        return redirect('credit')->with('status', 'Data is successfully updated');

    }

    public function destroy(Request $request, $id)
    {
         $data = credit::findOrFail($id);
        $data->delete();

        return redirect('credit')->with('success', 'Data is successfully deleted');
    }


    public function display(){

        $data=credit::all();
        return view('credit')->with('data',$data);
    }
}
