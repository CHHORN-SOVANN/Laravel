<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PublisherModel;

class PublisherController extends Controller
{
    public function index(){
        $publishers = PublisherModel::all();
        if($publishers->isEmpty()){
            return response()->json(['success' => false, 'message' => 'Publisher not found'], 404);
        }
        return response()->json(['success' => true, 'message' => 'Publisher retrieved successfully', 'data' => $publishers], 200);
    }
    public function insert(Request $request){
        $request->validate([
            'publisher_name' => 'required|string|min:3|max:255',
        ]);
        $publisher = PublisherModel::create([
            'publisher_name' => $request->publisher_name
        ]);
        return response()->json(['success' => true, 'message' => 'Publisher created successfully', 'data' => $publisher], 201);
    
    }
    public function update(Request $request, string $id){
        $publisher = PublisherModel::find($id);
        if(!$publisher){
            return response()->json(['success' => false, 'message' => 'Publisher not found'], 404);
        }
        $publisher->update([
            'publisher_name' => $request->publisher_name
        ]);
        return response()->json(['success' => true, 'message' => 'Publisher updated successfully', 'data' => $publisher], 201);
    }
    public function destroy(string $id){
        $publisher = PublisherModel::find($id);
        if(!$publisher){
            return response() -> json(['success' => false, 'message' => 'Publisher not found'], 404);
        }
        $publisher->delete();
        return response()->json(['success' => true, 'message' => 'Publisher deleted successfully'], 200);
    }
    public function show(string $id)
    {
        $publisher = PublisherModel::find($id);

        if (!$publisher) {
            return response()->json([
                'success' => false,
                'message' => 'Publisher not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $publisher
        ], 200);
    }

}
