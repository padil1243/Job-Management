<h1 align="center">Data Tugas admin</h1>
<h3 align="center">PT. Maju Jaya</h1>
<h4 align="center">JL. Raya No. 123, Jakarta</h1>
<h4 align="center">Cetakan tanggal: {{$tanggal}} pada pukul: {{$jam}}</h1>
    <br>
    <hr>
<table width="100%" border="1px" style="border-collapse: collapse">

    <thead>
        <th width="10" align="center">no</th>
        <th width="20" align="center">Nama</th>
        <th width="30" align="center">Email</th>
        <th width="20" align="center">tugas</th>
        <th width="20" align="center">tanggal mulai</th>
        <th width="20" align="center">tanggal selesai</th>

    </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $item->user->nama }}</td>
                <td align="center">{{ $item->user->email }}</td>
                <td align="center">{{ $item->tugas }}</td>
                <td align="center">{{ $item->tanggal_mulai }}</td>
                <td align="center">{{ $item->tanggal_selesai }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
