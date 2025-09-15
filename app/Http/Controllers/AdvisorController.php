<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdvisorController extends Controller
{
    public function show(Request $request)
    {
$age = $request->query('age');
$interest = $request->query('interest');
return view('show', ['age'=>$age, 'interest'=>$interest]);
    }
    //
}
