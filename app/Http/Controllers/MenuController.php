<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Http\Resources\MenuResource;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();
        return new MenuResource($menus, 'Success', 'List of menus retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric|min:1000', // Pastikan harga dalam angka dan lebih dari 1000
        ]);

        if ($validator->fails()) {
            return new MenuResource(null, 'Failed', $validator->errors());
        }

        $menu = Menu::create($request->all());
        return new MenuResource($menu, 'Success', 'Menu item created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $menu = Menu::find($id);

        if ($menu) {
            return new MenuResource($menu, 'Success', 'Menu found');
        } else {
            return new MenuResource(null, 'Failed', 'Menu not found');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $menu = Menu::find($id);

        if ($menu) {
            // Update menu dengan data dari request
            $menu->update($request->all());

            return new MenuResource($menu, 'Success', 'Menu updated successfully');
        } else {
            return new MenuResource(null, 'Failed', 'Menu not found');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $menu = Menu::find($id);

        if ($menu) {
            // Menghapus menu berdasarkan id
            $menu->delete();

            return new MenuResource(null, 'Success', 'Menu deleted successfully');
        } else {
            return new MenuResource(null, 'Failed', 'Menu not found');
        }
    }
}
