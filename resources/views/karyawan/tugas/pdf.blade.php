<h1 align="center">Data Tugas karyawan</h1>
<h3 align="center">PT. Maju Jaya</h1>
<h4 align="center">JL. Raya No. 123, Jakarta</h1>
<h4 align="center">Cetakan tanggal: {{$tanggal}} pada pukul: {{$jam}}</h1>
    <br>
    <hr>
<table width="100%">
    <tr>
        <td>nama</td>
        <td>:</td>
        <td>{{ $tugas->user->nama }}</td>
    </tr>
    <tr>
        <td>email</td>
        <td>:</td>
        <td>{{ $tugas->user->email }}</td>
        </tr>
    <tr>
        <td>tugas</td>
        <td>:</td>
        <td>{{ $tugas->tugas }}</td>
    </tr>
    <tr>
        <td>tanggal mulai</td>
        <td>:</td>
        <td>{{ $tugas->tanggal_mulai }}</td>
    </tr>
    <tr>
        <td>tanggal selesai</td>
        <td>:</td>
        <td>{{ $tugas->tanggal_selesai }}</td>
    </tr>

</table>
