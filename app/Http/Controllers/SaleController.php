<?php
namespace App\Http\Controllers;
use App\Models\Sale;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'items' => 'required|array',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->items as $item) {
                $medicine = Medicine::find($item['medicine_id']);
                
                if ($medicine->stock < $item['quantity']) {
                    return response()->json(['message' => 'Stok ' . $medicine->name . ' tidak mencukupi.'], 400);
                }

                // Kurangi stok produk
                $medicine->decrement('stock', $item['quantity']);

                // Simpan riwayat penjualan
                Sale::create([
                    'medicine_id' => $item['medicine_id'],
                    'quantity' => $item['quantity'],
                    'total_price' => $medicine->price * $item['quantity']
                ]);
            }

            DB::commit();
            return response()->json(['message' => 'Pesanan berhasil diproses! Terima kasih.'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Transaksi gagal.', 'error' => $e->getMessage()], 500);
        }
    }
}