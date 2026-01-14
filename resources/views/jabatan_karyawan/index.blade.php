@extends('adminlte::page')

@section('title', 'Data Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Data Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Table Data Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right"> Tambah Jabatan Karyawan</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="jabatanKaryawanTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA KARYAWAN</th>
                                    <th>JABATAN</th>
                                    <th>TANGGAL MULAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatanKaryawan as $jk)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $jk->karyawan->nama_lengkap ?? '-' }} ({{ $jk->karyawan->nik ?? '-' }})</td>
                                        <td>{{ $jk->jabatan->nama_jabatan ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($jk->tanggal_mulai)->format('d/m/Y') }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('jabatan-karyawan.edit', $jk->id) }}" class="btn btn-md btn-warning">EDIT</a>
                                            <button type="button" class="btn btn-md btn-danger btn-delete" data-id="{{ $jk->id }}" data-url="{{ route('jabatan-karyawan.destroy', $jk->id) }}">HAPUS</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#jabatanKaryawanTable').DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "pageLength": 10,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
            }
        });

        // SweetAlert2 untuk konfirmasi hapus
        $('.btn-delete').on('click', function() {
            var url = $(this).data('url');
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat form untuk submit delete
                    var form = $('<form>', {
                        'method': 'POST',
                        'action': url
                    });
                    
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': '_token',
                        'value': '{{ csrf_token() }}'
                    }));
                    
                    form.append($('<input>', {
                        'type': 'hidden',
                        'name': '_method',
                        'value': 'DELETE'
                    }));
                    
                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@stop
