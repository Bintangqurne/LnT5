<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
class ItemController extends Controller{
    public function index(){
        $items = Item::all();
        return view('items.index', compact('items'));
    }

    public function create(){
        return view('items.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string',
            'category' => 'nullable|string',
            'stock' => 'required|integer',
            'price' => 'required|integer',
        ]);

        Item::create($request->all());
        return redirect('items')->with('success','Sukses Membuat Item');
    }

    public function edit($id){
        $item = Item::findOrFail($id);
        return view('items.edit', compact('item'));
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|string',
            'category'=> 'nullable|string',
            'price' => 'required|integer',
            'stock' => 'required|integer',
        ]);

        Item::findOrFail($id)->update($request->all());

        return redirect()->route('items.index')->with('success','berhasil update item');
    }

    public function destroy($id){
        $item = Item::findOrFail($id);
        // if(!$item){
        //     return json_encode(['error'=> 'item not found']);
        // }
        $item->delete();
        return redirect('items')->with('success','Berhasil menghapus data');
    }

    public function show($id){
        $item = Item::findOrFail($id);
        return view('items.show', compact('item'));
    }
}
