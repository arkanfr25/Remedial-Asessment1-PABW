@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Form Lamaran Pekerjaan</h3>

    <form action="{{ route('lamaran.store') }}" 
          method="POST" 
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Lowongan</label>
            <select name="lowongan_id" class="form-control" required>
                @foreach($lowongans as $lowongan)
                    <option value="{{ $lowongan->id }}">
                        {{ $lowongan->posisi }} - {{ $lowongan->perusahaan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Deskripsi Lamaran</label>
            <textarea name="deskripsi_lamaran" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Upload CV</label>
            <input type="file" 
                   name="cv_file" 
                   class="form-control" 
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Kirim Lamaran
        </button>
    </form>
</div>
@endsection
