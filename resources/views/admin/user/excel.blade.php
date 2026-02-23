<table>
    <thead>
        <tr>
            <th colspan="5" align="center">
                <h2>Data User</h2>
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
        <th width="20"  align="center">Jabatan</th>
        <th width="20" align="center">Status</th>

    </tr>
    </thead>
    <tbody>
        @foreach ($user as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td align="center">{{ $item->email }}</td>
                <td align="center">
                    @if ($item->jabatan == 'Admin')
                        <span class="badge badge-success">{{ $item->jabatan }}</span>
                    @elseif ($item->jabatan == 'Karyawan')
                        <span class="badge badge-primary">{{ $item->jabatan }}</span>
                    @endif
                </td>
                <td align="center">
                    @if ($item->is_tugas)
                        <span class="badge badge-success">Sudah Ditugaskan</span>
                    @else
                        <span class="badge badge-danger">Belum Ditugaskan</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
