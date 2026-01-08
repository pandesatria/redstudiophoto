@extends('admin.layout')

@section('content')
<h1 class="text-xl font-bold mb-4">Portfolio</h1>

<form action="/admin/portfolio" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Gambar</label><br>
        <input type="file" name="image" required>
    </div>

    <div>
        <label>Halaman</label><br>
        <select name="page" required>
            <option value="works">Works</option>
            <option value="works2">Works 2</option>
            <option value="works3">Works 3</option>
            <option value="works4">Works 4</option>
        </select>
    </div>

    <div>
        <label>Slot</label><br>
        <input type="text" name="slot" placeholder="grid_1" required>
    </div>

    <button type="submit">Simpan</button>
</form>
@endsection
