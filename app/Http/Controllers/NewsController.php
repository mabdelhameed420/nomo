<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return " i'm in index";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    return 'you create news';
    }

    /**
     * Store a newly created resource in storage.
     */

    // return view
    public function v12()
    {
        $data = [];
        $data['id']=5;
        $data['name']='MOMO';
        return view('welcome',$data);
    }
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
