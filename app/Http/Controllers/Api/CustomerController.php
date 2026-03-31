<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    // GET: Ambil Semua Kategori
    public function index()
    {
        $customers = Customer::all();
        return response()->json([
            'status' => true,
            'message' => 'List Customer',
            'data' => $customers
            ], 200);
    }

    // POST: Tambah Kategori
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'address' => 'required',
            'city' => 'required',
            'province' => 'required',
            'email' => 'required',
            'hp' => 'required',
            'code_post' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $customer = Customer::create($request->all());

        return response()->json([
            'status' => true,
            'message' => 'Customer dibuat',
            'data' => $customer
        ], 201);
    }

    // GET: Detail 1 Kategori
    public function show($id)
    {
        $customer = Customer::find($id);
        if (!$customer) return response()->json(['message' => 'Tidak ditemukan'], 404);

        return response()->json(['data' => $customer], 200);
    }

    // PUT: Update Kategori
    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);
        if (!$customer) return response()->json(['message' => 'Tidak ditemukan'], 404);

        $customer->update($request->all());

        return response()->json(['message' => 'Berhasil update', 'data' => $customer], 200);
    }

    // DELETE: Hapus Kategori
    public function destroy($id)
    {
        $customer = Customer::find($id);
        if (!$customer) return response()->json(['message' => 'Tidak ditemukan'], 404);

        $customer->delete();
        return response()->json(['message' => 'Berhasil dihapus'], 200);
    }
}