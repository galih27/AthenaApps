<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Models\Content\ServiceCalls;
use App\Imports\ServiceCallsImport;
use App\Exports\ServiceCallsTemplateExport;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class ServiceCallsController extends Controller
{
    public function index()
    {
        return view('content.servicecalls.servicecalls');
    }

    public function data(Request $request)
    {
        try {
            $query = ServiceCalls::select([
                'id', 'tanggal_service', 'nomor_service_call', 'jenis_layanan',
                'jenis_garansi', 'tipe_demand', 'nomor_seri', 'status_service_call',
                'nama_pemilik', 'keterangan', 'status_pengerjaan', 'nama_teknisi',
                'dibuat_oleh', 'usia_lso', 'status', 'photos'
            ]);

            return DataTables::of($query)
                ->addColumn('action', function ($row) {
                    return '<a href="#" class="btn btn-sm btn-primary">Detail</a>';
                })
                ->editColumn('tanggal_service', function ($row) {
                    return $row->tanggal_service ? \Carbon\Carbon::parse($row->tanggal_service)->format('d-m-Y') : '-';
                })
                ->editColumn('photos', function ($row) {
                    return !empty($row->photos) ? '<span class="badge bg-info">Lihat Foto</span>' : '-';
                })
                ->rawColumns(['action', 'photos'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls|max:10240'
        ]);

        try {
            Excel::import(new ServiceCallsImport, $request->file('file'));
            
            Alert::success('Berhasil', 'Data berhasil diimport!');
            return redirect()->back();
        } catch (\Exception $e) {
            Alert::error('Gagal', 'Terjadi kesalahan: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function downloadTemplate()
    {
        return Excel::download(new ServiceCallsTemplateExport, 'ServiceCallsTemplate.xlsx');
    }
}
