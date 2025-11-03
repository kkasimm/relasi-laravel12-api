<?php

namespace App\Http\Controllers;

use App\Models\project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $data = Auth::user()->project;
            return response()->json([
                'message' => $data
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $field = $request->validate([
                'name' => 'string',
                'description' => 'string'
            ]);
            Auth::user()->project()->create($field);
            return response()->json([
                'message' => 'buat'
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'messsage' => $th->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, project $project)
    {
        try {
            $field = $request->validate([
                'name' => 'string',
                'description' => 'string'
            ]);
            $project->update($field);
            return response()->json([
                'message' => 'ubah'
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(project $project)
    {
        try {
            $project->delete();
            return response()->json([
                'message' => 'hapus'
            ]);
        } catch (\Exception $th) {
            return response()->json([
                'message' => $th->getMessage()
            ]);
        }
    }
}
