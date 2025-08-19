<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pagecontroller extends Controller
{
   public function contact()
   {
   	return "this is contact app"
   }

   public function article()
   {
   	return view('testview',['myarticle'=>'passing article to view'])
   }
}
