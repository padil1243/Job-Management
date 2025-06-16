
<!-- Modal -->
 <!-- The Modal delete -->
  <div class="modal" id="myModaldelete{{ $item->id }}">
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
          <div class="col-sm-8">{{ $item->user->nama }}</div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Tugas</label>

          <div class="col-sm-8"><span class="badge badge-pill badge-info">{{ $item->tugas }} </span></div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Tanggal mulai</label>

          <div class="col-sm-8"><span class="badge badge-pill badge-info">{{ $item->tanggal_mulai }} </span></div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Tanggal selesai</label>

          <div class="col-sm-8"><span class="badge badge-pill badge-info">{{ $item->tanggal_selesai }} </span></div>
        </div>

      </div>


        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">
            <i class="fa fa-times"></i>
            close</button>
          <a href="{{route('tugasDestroy', $item->id)}}" type="button" class="btn btn-primary">
            <i class="fa fa-trash"></i>
            hapus</a>
        </div>

      </div>
    </div>
  </div>

</div>

<!-- Modal show -->
 <div class="modal" id="myModalshow{{ $item->id }}">
    <div class="modal-dialog">
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-info text-white">
          <h4 class="modal-title">Detail data</h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>

        <!-- Modal body -->
        <div class="modal-body">
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Nama</label>
          <div class="col-sm-8">{{ $item->user->nama }}</div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Email</label>

          <div class="col-sm-8"><span class="badge badge-pill badge-info">{{ $item->user->email }} </span></div>
        </div>
        <div class="mb-2 row">
          <label class="col-sm-4 fw-bold">Jabatan</label>
          <div class="col-sm-8">
            @if ($item->jabatan == 'Admin')
              <span class="badge badge-success">{{ $item->user->jabatan}}</span>
            @elseif ($item->user->jabatan == 'Karyawan')
              <span class="badge badge-primary">{{ $item->user->jabatan }}</span>
            @endif</div>
        </div>
      </div>


        <!-- Modal footer -->

      </div>
    </div>
  </div>

</div>



