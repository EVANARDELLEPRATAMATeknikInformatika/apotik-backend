<?php
namespace App\Http\Controllers;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller {
    public function index() {
        return response()->json(Medicine::all());
    }

    public function store(Request $request) {
        $medicine = Medicine::create($request->all());
        return response()->json($medicine, 201);
    }
}