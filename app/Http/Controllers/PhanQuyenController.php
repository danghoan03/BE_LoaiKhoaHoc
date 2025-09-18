<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChiTietPhanQuyenCreateRequest;
use App\Models\ChiTietPhanQuyen;
use App\Models\PhanQuyen;
use Illuminate\Http\Request;

class PhanQuyenController extends Controller
{
    public function getData()
    {
        $id_chuc_nang = 31;//Lấy danh sách quyền
        $data = PhanQuyen::get();

        return response()->json([
            'data' => $data
        ]);
    }

    public function themQuyen(Request $request)
    {
        $id_chuc_nang = 32;//Thêm mới quyền


        PhanQuyen::create([
            'ten_quyen'         => $request->ten_quyen,
        ]);

        return response()->json([
            'status'    => true,
            'message'   => 'Thêm mới tên quyền thành công!'
        ]);
    }

    public function xoaQuyen(Request $request)
    {
        $id_chuc_nang = 33;//Xóa quyền
        PhanQuyen::where('id', $request->id)->delete();

        return response()->json([
            'status'    => true,
            'message'   => 'Xóa tên quyền thành công!'
        ]);
    }
    public function updateQuyen(Request $request)
    {
        $id_chuc_nang = 34;//Cập nhật quyền
        PhanQuyen::where('id', $request->id)->update([
            'ten_quyen'         => $request->ten_quyen,
        ]);

        return response()->json([
            'status'    => true,
            'message'   => 'Cập nhật tên quyền thành công!'
        ]);
    }
    public function store(ChiTietPhanQuyenCreateRequest $request)
    {
        ChiTietPhanQuyen::firstOrCreate([
            'id_quyen'      => $request->id_quyen,
            'id_chuc_nang'  => $request->id_chuc_nang,
        ]);
        return response()->json([
            'status'    => true,
            'message'   => 'Đã phân quyền thành công!'
        ]);
    }
    public function getChiTietPhanQuyenData(Request $request)
    {
        $data = ChiTietPhanQuyen::where('id_quyen', $request->id)
                                ->join('chuc_nangs', 'chuc_nangs.id', 'id_chuc_nang')
                                ->select('chi_tiet_phan_quyens.*', 'chuc_nangs.ten_chuc_nang')
                                ->get();

        return response()->json([
            'data'  => $data
        ]);
    }
    public function xoaChiTietPhanQuyenData(Request $request)
    {
        ChiTietPhanQuyen::where('id_quyen', $request->id)->delete();

        return response()->json([
            'status'    => true,
            'message'   => 'Đã xóa quyền thành công!'
        ]);
    }
}
