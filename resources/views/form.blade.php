<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran Siswa</title>
    <link rel="stylesheet" href="{{ asset('index.css') }}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</head>

<body>

<div class="container">

<h1>
{{ isset($data) ? 'Edit Data Siswa' : 'Formulir Pendaftaran Siswa' }}
</h1>

<a href="/reset" class="reset-btn" onclick="return confirm('Hapus semua data ?')">
Reset Data
</a>

<hr>

<form method="POST" action="{{ isset($data) ? '/update/'.$data->id : route('store') }}" enctype="multipart/form-data">
@csrf

<div class="form-group">
Nama Calon Siswa :
<input type="text" name="nama" value="{{ $data->nama ?? '' }}" required>
</div>

<div class="form-group">
Tempat / Tanggal Lahir :
<input type="text" name="tempat" placeholder="Tempat" value="{{ $data->tempatlahir ?? '' }}" required>
<input type="date" name="tanggal" value="{{ $data->tanggallahir ?? '' }}" required>
</div>

<div class="form-group">
Agama :
<select name="agama">
    <option {{ (isset($data) && $data->agama == 'Islam') ? 'selected' : '' }}>Islam</option>
    <option {{ (isset($data) && $data->agama == 'Kristen') ? 'selected' : '' }}>Kristen</option>
    <option {{ (isset($data) && $data->agama == 'Hindu') ? 'selected' : '' }}>Hindu</option>
    <option {{ (isset($data) && $data->agama == 'Budha') ? 'selected' : '' }}>Budha</option>
</select>
</div>

<div class="form-group">
Alamat :
<input type="text" name="alamat" value="{{ $data->alamat ?? '' }}" required>
</div>

<div class="form-group">
Provinsi :
<select name="provinsi" id="provinsi" onchange="loadKabupaten(this.value)">
<option value="">-- Pilih Provinsi --</option>

@foreach($provinsi as $p)
<option value="{{ $p->id_provinsi }}"
{{ (isset($data) && $data->id_provinsi == $p->id_provinsi) ? 'selected' : '' }}>
{{ $p->nama }}
</option>
@endforeach

</select>
</div>

<div class="form-group">
Kabupaten / Kota :
<select name="kabko" id="kabko">
<option value="">-- Pilih Kabupaten/Kota --</option>
</select>
</div>

<div class="form-group">
No Telp / HP :
<input type="text" name="telp" value="{{ $data->telepon ?? '' }}" required>
</div>

<div class="form-group">
Jenis Kelamin :
<input type="radio" name="jeniskelamin" value="1"
{{ (isset($data) && $data->jk == 1) ? 'checked' : '' }}> Pria

<input type="radio" name="jeniskelamin" value="0"
{{ (isset($data) && $data->jk == 0) ? 'checked' : '' }}> Wanita
</div>

<div class="form-group">
Hobi :
<input type="text" name="hobi" value="{{ $data->hobi ?? '' }}" required>
</div>

<div class="form-group">
Foto :
<input type="file" name="foto">
@if(isset($data) && $data->foto)
<br>
<img src="{{ asset('uploads/'.$data->foto) }}" width="80">
@endif
</div>

<input type="submit" value="{{ isset($data) ? 'UPDATE DATA' : 'SUBMIT DATA' }}" class="btn">

</form>

<h2>Data Pendaftaran Siswa</h2>

<table border="1" cellpadding="5">
<tr>
<th>Nama</th>
<th>Tempat</th>
<th>Tanggal</th>
<th>Provinsi</th>
<th>Kabupaten</th>
<th>No Telp</th>
<th>Agama</th>
<th>Alamat</th>
<th>JK</th>
<th>Hobi</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

@foreach($peserta as $row)
<tr>
<td>{{ $row->nama }}</td>
<td>{{ $row->tempatlahir }}</td>
<td>{{ $row->tanggallahir }}</td>
<td>{{ $row->provinsi->nama ?? '-' }}</td>
<td>{{ $row->kabko->nama ?? '-' }}</td>
<td>{{ $row->telepon }}</td>
<td>{{ $row->agama }}</td>
<td>{{ $row->alamat }}</td>
<td>{{ $row->jk == 1 ? 'Pria' : 'Wanita' }}</td>
<td>{{ $row->hobi }}</td>

<td>
@if($row->foto)
<img src="{{ asset('uploads/'.$row->foto) }}" width="70">
@endif
</td>

<td>
<a href="/edit/{{ $row->id }}">✏️</a>
<a href="/hapus/{{ $row->id }}" onclick="return confirm('Yakin hapus data ini?')">🗑️</a>
</td>

</tr>
@endforeach

</table>

</div>

<script>
function loadKabupaten(id){
    if(id===""){
        $("#kabko").html("<option value=''>-- Pilih Kabupaten/Kota --</option>");
        return;
    }

    $.ajax({
        url:"/kabko/"+id,
        type:"GET",
        success:function(data){
            let html = "<option value=''>-- Pilih Kabupaten/Kota --</option>";

            data.forEach(k => {
                html += `<option value="${k.id}">${k.nama}</option>`;
            });

            $("#kabko").html(html);
        }
    });
}
</script>

</body>
</html>