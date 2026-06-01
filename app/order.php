<?php

namespace App;
class Order 
{
    public $datas;
    public $totalQty = 0;
    public $totalPrice = 0;

    public function __construct($oldCart)
    {
        if($oldCart){
            $this->datas = $oldCart->datas;
            $this->totalQty = $oldCart->totalQty;
            $this->totalPrice = $oldCart->totalPrice;
        }else{
            $this->datas = null;
        }
    }
    public function add($row, $id){
        $storedData = ['qty'=>0, 'price'=>$row->price,'row'=>$row];
        if($this->datas){
            if(array_key_exists($id, $this->datas)){
                $storedData = $this->datas[$id];
            }
        }
        $storedData['qty']++;
        $storedData['price']=$row->price * $storedData['qty'];

        $this->datas[$id] = $storedData;
        $this->totalQty++;
        $this->totalPrice += $row->price;

    }
    public function reduceByOne($id){
        $this->datas[$id]['qty']--;
        $this->datas[$id]['price'] -= $this->datas[$id]['row']['price'];
        $this->totalQty--;
        $this->totalPrice -= $this->datas[$id]['row']['price'];
        if($this->datas[$id]['qty'] <= 0) {
            unset($this->datas[$id]);

        }

    }
    public function remove($id){
      $this->totalQty -= $this->datas[$id]['qty'];
       $this->totalPrice -= $this->datas[$id]['price'];
       unset($this->datas[$id]);
    }
}
