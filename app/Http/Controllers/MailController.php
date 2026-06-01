<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\Mail;
class MailController extends Controller
{
    public function send(){
      $details = [
          'title'=>'Title:Mail from The Canteen',
          'body' => 'Body:This is for test'
      ];
      \Mail::to('thinley121700@gmail.com')->send(new Mail($details));
      return view('emails.thanks');
    }
}
