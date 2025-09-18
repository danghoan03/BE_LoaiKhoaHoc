<?php

namespace App\Http\Controllers;

use App\Models\ChucNang;
use Illuminate\Http\Request;

class ChucNangController extends Controller
{
    public function getData()
    {
        $id_chuc_nang = 14;//Lấy danh sách chức năng
        $data = ChucNang::get();

        return response()->json([
            'data' => $data
        ]);
    }
}
