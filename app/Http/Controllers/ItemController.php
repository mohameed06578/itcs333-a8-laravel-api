<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private const RULES = [
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'sometimes|integer|min:0',
    ];

    public function index()
    {
        return response()->json(['data' => Item::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::RULES);
        $item = Item::create($data);

        return response()->json($item->refresh(), 201);
    }

    public function show(Item $item)
    {
        return response()->json($item);
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate(self::RULES);
        $item->update($data);

        return response()->json($item);
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json(['message' => 'Item deleted']);
    }
}