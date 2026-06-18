@extends('layouts.app')

@section('content')
<style>
    /* Mencegah wrap text di dalam tabel */
    #serviceTable th,
    #serviceTable td {
        white-space: nowrap;

    }

    /* Custom scrollbar untuk DataTables */
    #serviceTable_wrapper .dataTables_scrollBody {
        /* Untuk browser berbasis Webkit (Chrome, Safari, Edge) */
        scrollbar-width: thin;
        scrollbar-color: #c1c1c1 #f1f1f1;
    }

    #serviceTable_wrapper .dataTables_scrollBody::-webkit-scrollbar {
        width: 12px;
        height: 12px;
    }

    #serviceTable_wrapper .dataTables_scrollBody::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    #serviceTable_wrapper .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 10px;
    }

    #serviceTable_wrapper .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
</style>
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Service Calls</h3>
            </div>
            <div class="col-sm-6">
                <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bi bi-upload"></i> Upload Excel
                </button>
            </div>
            <div class="mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="searchBox" class="form-label">Cari Data:</label>
                            <input type="text" id="searchBox" class="form-control" placeholder="Ketik untuk mencari...">
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped" id="serviceTable" style="width:100%">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>Tgl Service</th>
                                <th>No Service Call</th>
                                <th>Jenis Layanan</th>
                                <th>Jenis Garansi</th>
                                <th>Tipe Demand</th>
                                <th>Nomor Seri</th>
                                <th>Status Service</th>
                                <th>Nama Pemilik</th>
                                <th>Keterangan</th>
                                <th>Status Pengerjaan</th>
                                <th>Nama Teknisi</th>
                                <th>Dibuat Oleh</th>
                                <th>Usia LSO</th>
                                <th>Status</th>
                                <th>Photos</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('servicecalls.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Upload File Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Pilih File Excel (xlsx/xls)</label>
                        <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls" required>
                        <div class="form-text">
                            File harus berformat .xlsx atau .xls dengan maksimal ukuran 10MB
                        </div>
                    </div>
                    <div class="alert alert-info">
                        <strong>Format Excel:</strong><br>
                        - Baris pertama harus berisi header kolom<br>
                        - Kolom wajib: <code>nomor_service_call</code><br>
                        - Gunakan nama kolom sesuai dengan database<br><br>
                        <a href="{{ route('servicecalls.template') }}" class="btn btn-sm btn-success">
                            <i class="bi bi-download"></i> Download Template Excel
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#serviceTable').DataTable({
            scrollX: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('servicecalls.data') }}",
                error: function(xhr, error, code) {
                    console.log('AJAX Error:', xhr);
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseText);
                    alert('Error loading data: ' + xhr.status + ' - ' + error);
                }
            },
            columns: [
                { data: 'action', name: 'action', orderable: false, searchable: false },
                { data: 'tanggal_service', name: 'tanggal_service' },
                { data: 'nomor_service_call', name: 'nomor_service_call' },
                { data: 'jenis_layanan', name: 'jenis_layanan' },
                { data: 'jenis_garansi', name: 'jenis_garansi' },
                { data: 'tipe_demand', name: 'tipe_demand' },
                { data: 'nomor_seri', name: 'nomor_seri' },
                { data: 'status_service_call', name: 'status_service_call' },
                { data: 'nama_pemilik', name: 'nama_pemilik' },
                { data: 'keterangan', name: 'keterangan' },
                { data: 'status_pengerjaan', name: 'status_pengerjaan' },
                { data: 'nama_teknisi', name: 'nama_teknisi' },
                { data: 'dibuat_oleh', name: 'dibuat_oleh' },
                { data: 'usia_lso', name: 'usia_lso' },
                { data: 'status', name: 'status' },
                { data: 'photos', name: 'photos' }
            ],
            language: {
                processing: "Memproses...",
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                loadingRecords: "Memuat...",
                zeroRecords: "Tidak ada data yang ditemukan",
                emptyTable: "Tidak ada data tersedia",
                paginate: {
                    first: "Pertama",
                    previous: "Sebelumnya",
                    next: "Selanjutnya",
                    last: "Terakhir"
                }
            }
        });

        // Custom search box
        $('#searchBox').on('keyup', function() {
            table.search(this.value).draw();
        });
    });
</script>
@endpush
@endsection
