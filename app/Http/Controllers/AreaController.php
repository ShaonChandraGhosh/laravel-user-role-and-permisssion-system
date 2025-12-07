<?php

namespace App\Http\Controllers;

use App\Models\Area;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function __construct()
    {
        //$this->middleware('permission:area-list|area-create|area-store|area-edit|area-update|area-delete', ['only' => ['index','show']]);
        //$this->middleware('permission:area-create|area-store', ['only' => ['create','store']]);
        //$this->middleware('permission:area-edit|area-update', ['only' => ['edit','update']]);
        //$this->middleware('permission:area-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $areas= Area::all();
        return view("areas.index", compact("areas"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("areas.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required",
        ]);
        Area::create([
            "name" => $request->name,
        ]);
        return redirect()->route("areas.index")->with("success", "area Created Success");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $area = Area::find($id);
        return view("areas.show", compact("area"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $area = Area::find($id);
        return view("areas.edit", compact("area"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name" => "required",
        ]);
        $area = Area::find($id);

        $area->name = $request->name;
        $area->save();

        return redirect()->route("areas.index")->with("success", "Area Update Success");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $area = Area::find($id);
        $area->delete();

        return redirect()->route("areas.index")->with("success", "area Delete Success");
    }
}
