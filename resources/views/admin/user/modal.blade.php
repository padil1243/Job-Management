
<!-- Modal -->
 <!-- The Modal -->
  <div class="modal" id="myModal{{ $item->id }}">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-danger text-white">
          <h4 class="modal-title">Hapus data?</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Nama</label>
          <div class="col-sm-8">{{ $item->nama }}</div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Email</label>

          <div class="col-sm-8"><span class="badge badge-pill badge-info">{{ $item->email }} </span></div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Jabatan</label>
          <div class="col-sm-8">
            @if ($item->jabatan == 'Admin')
              <span class="badge badge-success">{{ $item->jabatan }}</span>
            @elseif ($item->jabatan == 'Karyawan')
              <span class="badge badge-primary">{{ $item->jabatan }}</span>
            @endif</div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Status Tugas</label>
          <div class="col-sm-8">
            @if ($item->is_tugas)
            <span class="badge badge-success">Sudah Ditugaskan</span>


            @else
            <span class="badge badge-danger">Belum Ditugaskan</span>
            @endif
          </div>
        </div>
      </div>


        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fa fa-times"></i>
            close</button>
          <a href="{{route('userDestroy', $item->id)}}" type="button" class="btn btn-primary">
            <i class="fa fa-trash"></i>
            hapus</a>
        </div>

      </div>
    </div>
  </div>

</div>



