<table>
    <thead>
        <tr>
            <th colspan="5" align="center">
                <h2>Data Tugas</h2>
            </th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                <h3>PT. Maju Jaya</h3>
            </th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                <h4>Jl. Raya No. 123, Jakarta</h4>
            </th>
        </tr>
        <tr>
            <th colspan="5" align="center">
                <h2>Cetakan tanggal: {{$tanggal}} pada pukul: {{$jam}}</h2>
            </th>
        </tr>
    <tr>
        <th width="10" align="center">no</th>
        <th width="20" align="center">Nama</th>
        <th width="30" align="center">Email</th>
         <th width="20" align="center">Tugas</th>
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
