<x-layout-admin>
  <div class="content-wrapper">

    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
      </div>
    @endif

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card mt-3">

              <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">
                  <i class="fas fa-map-marker-alt mr-1"></i>
                  Data Pengaturan Presensi
                </h3>
              </div>

              <div class="card-body">

                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">

                  <!-- Search -->
                  <form action="{{ route('admin_pengaturan-presensi.index') }}" method="GET" class="form-inline mb-2 mb-md-0">
                    <div class="input-group">
                      <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama lokasi presensi...">
                      <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">
                          <i class="fas fa-search"></i>
                        </button>
                      </div>
                    </div>
                  </form>

                  <!-- Tambah Pengaturan -->
                  <a href="{{ route('admin_pengaturan-presensi.create') }}"
                    class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i>
                    Tambah Pengaturan
                  </a>

                </div>
                

                <!-- Table -->
                <div class="table-responsive">
                  <table class="table table-bordered table-hover text-nowrap">
                    <thead class="thead-light text-center">
                      <tr>
                        <th>No.</th>
                        <th>Lokasi</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Radius (m)</th>
                        <th>Masuk</th>
                        <th>Selesai</th>
                        <th>Pulang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>

                    <tbody class="text-center">
                      @foreach ($setting as $item)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-left font-weight-bold">
                          {{ $item->wilayahBps->nama_wilayah ?? '-' }}
                        </td>
                        <td>{{ $item->lat_kantor }}</td>
                        <td>{{ $item->long_kantor }}</td>
                        <td>{{ $item->radius_kantor }}</td>
                        <td>{{ $item->jam_masuk_mulai }}</td>
                        <td>{{ $item->jam_masuk_selesai }}</td>
                        <td>{{ $item->jam_pulang_mulai }}</td>
                        <td>
                          @if ($item->is_active)
                            <span class="badge badge-success px-3">Aktif</span>
                          @else
                            <span class="badge badge-danger px-3">Tidak Aktif</span>
                          @endif
                        </td>
                        <td>
                          <div class="btn-group">
                            <a href="{{ route('admin_pengaturan-presensi.edit', $item->id) }}" class="btn btn-sm btn-warning mr-2" title="Edit">
                              <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin_pengaturan-presensi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengaturan ini?')">
                              @csrf
                              @method('DELETE')
                              <button class="btn btn-sm btn-danger mr-2" title="Hapus">
                                <i class="fas fa-trash"></i>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>

                      @endforeach
                    </tbody>
                  </table>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</x-layout-admin>