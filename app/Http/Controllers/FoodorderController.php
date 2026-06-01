<?php

namespace App\Http\Controllers;
use App\Foodmenu;
use App\Order;
use App\Orderfood;
use PDF;
use Illuminate\Http\Request;
use App\Http\Controllers\controller;
use App\Notifications\OrderComfirmation;
use Session;
use Auth;
class FoodorderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $foodmenus = Foodmenu::latest()->paginate(10);
        return view('pages.order')->with('foodmenus',$foodmenus);
       
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
/*    public function getAddToCart(Request $request, $id)
    {
        $data= Foodmenu::find($id);
        $oldCart = Session::has('cart') ? Session::get('cart') : null;
        $cart = new Cart($oldCart);
        $cart->add($data,$data->id);

        $request->session()->put('cart',$cart);
        dd($request->session()->get('cart'));
        return redirect()->route('pages.order');
        
        

    }
*/
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,$id)
    {
        $foodmenu = Foodmenu::find($id);
        $oldCart = Session::has('order') ?  Session::get('order'):null;
        $order = new Order($oldCart);
        $order->add($foodmenu, $foodmenu->id);

        $request->session()->put('order',$order);

        return redirect()->route('order.index');
    }
    public function getReduceByOne($id){
        $oldCart = Session::has('order') ?  Session::get('order'):null;
        $order = new Order($oldCart);
        $order->reduceByOne($id);
        if(count($order->datas) > 0){
            Session::put('order',$order);

        }else{
            Session::forget('order');
        }
       
        return redirect()->route('order.addOrder');

    }
    public function getRemoveItem($id){
        $oldCart = Session::has('order') ?  Session::get('order'):null;
        $order = new Order($oldCart);
        $order->remove($id);
        if(count($order->datas) > 0){
            Session::put('order',$order);

        }else{
            Session::forget('order');
        }
        return redirect()->route('order.addOrder');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
        if (!Session::has('order')){
            return view('pages.add-order',['foodmenu'=>null]);
        }
        $oldCart = Session::get('order');
        $order = new Order($oldCart);
        return view('pages.add-order',['foodmenu'=> $order->datas,'totalPrice'=>$order->totalPrice]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function getOrder()
    {
        if(!Session::has('order')){
            return view('pages.add-order');
        }
        $oldCart = Session::get('order');
        $order = new Order($oldCart);
        $total = $order->totalPrice;
     

         return view('pages.foodOrder',['total'=>$total]);
     }
    public function postOrder(Request $request)
    {
         if(!Session::has('order')){
            return view('pages.add-order');
        }
          $oldCart = Session::get('order');
          $order = new Order($oldCart);

         $orderfood = new Orderfood();
         $orderfood->order = serialize($order);
         $orderfood->qty = $order->totalQty;
         $orderfood->total = $order->totalPrice;
         $orderfood->enrollment = $request->input('enrollment');
         $orderfood->date = $request->input('date');
        $orderfood->time = $request->input('time');
         $orderfood->year = $request->input('year');
         $orderfood->payment_type = $request->input('payment_type');
         
         Auth::user()->Orderfoods()->save($orderfood);
        Session::forget('order');
        return view('pages.confirmorder')->with('status','Successfully Ordered!');

    
   
}
 
}

  