<?php

namespace App\Http\Controllers;
use App\Models\Movie;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $movies=Movie::all();
        return view('movies.index',compact('movies'));

     
    }


    public function show( $id)
    {
         $movie = Movie::findOrFail($id);
         return view('movies.show',compact('movie'));

    }
/*
    /**
     * Show the form for editing the specified resource.
  
    public function edit(string $id)
    {
        //
    }
    /**
     * Update the specified resource in storage.
  
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
  
    public function destroy(string $id)
    {
        //
    }
        */
}
