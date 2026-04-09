<h3 style="text-transform: uppercase; text-align:center">
    DAFTAR DOSEN PEMBIMBING PRAKTEK KERJA/PRAKTEK KERJA LAPANGAN/KERJA PRAKTEK MAHASISWA TAHUN AKADEMIK {{ $academicYear->name }} PROGRAM STUDI TEKNOLOGI INFORMASI
</h3>
<table border="1" style="text-align: center; margin:auto; width:100%">
    <thead>
        <tr>
            <th rowspan="2">No.</th>
            <th rowspan="2">Nama Dosen</th>
            <th colspan="4">Mahasiswa</th>
        </tr>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Judul</th>
        </tr>
        @foreach ($supervisors as $supervisor)
            <tr>
                <td rowspan="{{ count($supervisor->pkl->members)+1 }}">{{ $loop->iteration }}</td>
                <td rowspan="{{ count($supervisor->pkl->members)+1 }}">{{ $supervisor->lecturer->user->full_name }}</td>
            </tr>
            @foreach ($supervisor->pkl->members as $member)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $member->full_name }}</td>
                <td>{{ $member->student->nim }}</td>
                <td>{{ $supervisor->pkl->title }}</td>
            </tr>
            @endforeach
        @endforeach
    </thead>
</table>
