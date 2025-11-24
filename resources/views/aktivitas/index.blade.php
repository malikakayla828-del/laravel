<body>
@include('layouts.header')

<div class="container mt-5 mb">
    <h2>Daftar Aktivitas</h2>
    <a href="{{ route('aktivitas.create') }}" class="btn btn-primary mt-3">Tambah Aktivitas</a>
</div>

    <table class="table table-bordered mt-4" border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Aktivitas</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
                <th>Penanggung Jawab</th>
                <th>Status</th>
                <th style="width: 180px;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($aktivitas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->penanggung_jawab }}</td>
                    <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>

                    <td>
                        <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-sm btn-info">
                            Lihat
                        </a>

                        <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('aktivitas.destroy', $item->id) }}" 
                              method="POST" 
                              style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>


@include('layouts.footer')
</body>
