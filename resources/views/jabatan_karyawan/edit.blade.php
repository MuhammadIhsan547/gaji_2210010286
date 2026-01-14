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
                    <h3 class="card-title"><strong>Edit Data Jabatan Karyawan</strong></h3>
                </div>
                <div class="card-body">
                    @include('partials._error')

                    <form action="{{ route('jabatan-karyawan.update', $jabatanKaryawan->id) }}" method="post">
                        @method('PUT')
                        @csrf
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Karyawan</label>
                            <div class="col-sm-4">
                                <select name="karyawan_id" id="karyawan_id_edit" class="form-control" required>
                                    <option value="">-- Pilih Karyawan --</option>
                                    @foreach ($karyawan as $k)
                                        <option value="{{ $k->id }}" {{ (isset($jabatanKaryawan) && $jabatanKaryawan->karyawan_id == $k->id) || old('karyawan_id') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_lengkap }} ({{ $k->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="form-label col-sm-2">Jabatan</label>
                            <div class="col-sm-4">
                                <select name="jabatan_id" id="jabatan_id_edit" class="form-control" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($jabatan as $j)
                                        <option value="{{ $j->id }}" {{ (isset($jabatanKaryawan) && $jabatanKaryawan->jabatan_id == $j->id) || old('jabatan_id') == $j->id ? 'selected' : '' }}>
                                            {{ $j->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="form-label col-sm-2">Tanggal Mulai</label>
                            <div class="col-sm-4">
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ isset($jabatanKaryawan) ? $jabatanKaryawan->tanggal_mulai : old('tanggal_mulai') }}" required>
                            </div>
                        </div>
                        <div class="card-footer text-center">
                            <button type="submit" class="btn btn-info" id="simpan">SIMPAN</button>
                            <a href="{{ route('jabatan-karyawan.index') }}" class="btn btn-danger">BATAL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#karyawan_id_edit').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih Karyawan --',
            allowClear: true
        });

        $('#jabatan_id_edit').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Pilih Jabatan --',
            allowClear: true
        });
    });
</script>
@stop
