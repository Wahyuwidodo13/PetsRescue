<h2>Hasil Survei Laporan #{{ $id }}</h2>

@if (session('sukses'))
    <p style="color: green">{{ session('sukses') }}</p>
@endif

@foreach ($errors->all() as $error)
    <p style="color: red">{{ $error }}</p>
@endforeach

<form method="POST" enctype="multipart/form-data">
    @csrf
    <p>Catatan:<br><textarea name="catatan" rows="4" cols="40">{{ old('catatan') }}</textarea></p>
    <p>Foto lapangan (maks. 2 MB):<br><input type="file" name="foto" accept="image/*"></p>
    <button type="submit">Simpan</button>
</form>