<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page - list all items
Route::get('/', function () {
    $sql = "select * from items";
    $items = DB::select($sql);
    return view('items.item_list')->with('items', $items);
});

// Item details page
Route::get('item_detail/{id}', function ($id) {
    $item = get_item($id);
    return view('items.item_detail')->with('item', $item);
});

// Page for adding (create) an item
Route::get('add_item', function () {
    return view("items.add_item");
});

// Page for updating an item
Route::get('item_update/{id}', function ($id) {
    $item = get_item($id);
    return view('items.update_item')->with('item', $item);
});

// Handle create item requests
Route::post('add_item_action', function () {
    $summary = request('summary');
    $details = request('details');
    $id = add_item($summary, $details);
    return redirect(url("item_detail/$id"));
});

// Handle update item requests
Route::post('update_item_action', function () {
    $id = request('id');
    $summary = request('summary');
    $details = request('details');
    update_item($id, $summary, $details);
    return redirect(url("item_detail/$id"));
});

// Handle delete item requests
Route::get('item_delete/{id}', function ($id) {
    delete_item($id);
    return redirect(url("/"));
});

// ---------- Helper functions ----------------

// Add item
function add_item($summary, $details)
{
    $sql = "insert into items (summary, details) values (?, ?)";
    DB::insert($sql, [$summary, $details]);
    return DB::getPdo()->lastInsertId();
}

// Update item
function update_item($id, $summary, $details)
{
    $sql = "update items set summary = ?, details = ? where id = ?";
    DB::update($sql, [$summary, $details, $id]);
}

// Get single item
function get_item($id)
{
    $sql = "select * from items where id=?";
    $items = DB::select($sql, [$id]);
    if (count($items) != 1) {
        die("Something has gone wrong, invalid query or result: $sql");
    }
    return $items[0];
}

// Delete item
function delete_item($id)
{
    $sql = "delete from items where id = ?";
    DB::delete($sql, [$id]);
}
