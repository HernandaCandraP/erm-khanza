<!DOCTYPE html>
<html lang="en">
<head>
    @include('template.head')
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

@include('template.navbar')

@include('template.sidebar')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <div class="content-header"></div>

    <!-- Main content -->
    {{-- <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- Horizontal Form -->
            <div class="card card-primary">
              <!-- /.card-header -->
              <div class="card-header">
                <h3 class="card-title"><a href="{{ url()->previous() }}" class="btn btn-primary"><i class="fa fa-arrow-left nav-icon"></i></a>Riwayat SOAP</h3>
              </div>
              <div class="card-body">
                <div class="row text-sm">
                  <div class="col-3 text-right"><b>Nama</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->nm_pasien}}</div>
                  <div class="col-3 text-right"><b>No. RM</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->no_rkm_medis}}</div>
                  <div class="col-3 text-right"><b>Umur</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->umur}}</div>
                </div>
              </div>
              <hr>
              <div class="card-body">
              @include('template.alert')
                <table id="example1" class="table table-bordered table-striped text-sm">
                  <thead>
                  <tr>
                    <th>No.</th>
                    <th>No Rawat</th>
                    <th>Tgl. Perawatan</th>
                    <th>Jam</th>
                    <th>Suhu(C)</th>
                    <th>Tensi</th>
                    <th>Nadi(/menit)</th>
                    <th>Respirasi(/menit)</th>
                    <th>Tinggi(cm)</th>
                    <th>Berat(Kg)</th>
                    <th>SpO2(%)</th>
                    <th>GCS(E,V,M)</th>
                    <th>Kesadaran</th>
                    <th>Subject</th>
                    <th>Object</th>
                    <th>Alergi</th>
                    <th>Plan</th>
                    <th>Asesmen</th>
                    <th>Instruksi</th>
                    <th>Evaluasi</th>
                    <th>NIP</th>
                    <th>Dokter/Paramedis</th>
                  </tr>
                  </thead>
                  <tbody>
                @foreach ($data as $no => $key)
                <tr>
                    <th scope="row"> {{$no+1}}. </th>
                    <td><a class="btn text-primary" href="{{ route('formri-soap', ['no_rawat' => $key->no_rawat, 'tgl_perawatan' => $key->tgl_perawatan, 'jam_rawat' => $key->jam_rawat]) }}">{{$key->no_rawat}}</a></td>
                    <td>{{$key->tgl_perawatan}}</td>
                    <td>{{$key->jam_rawat}}</td>
                    <td>{{$key->suhu_tubuh}}</td>
                    <td>{{$key->tensi}}</td>
                    <td>{{$key->nadi}}</td>
                    <td>{{$key->respirasi}}</td>
                    <td>{{$key->tinggi}}</td>
                    <td>{{$key->berat}}</td>
                    <td>{{$key->spo2}}</td>
                    <td>{{$key->gcs}}</td>
                    <td>{{$key->kesadaran}}</td>
                    <td>{{$key->keluhan}}</td>
                    <td>{{$key->pemeriksaan}}</td>
                    <td>{{$key->alergi}}</td>
                    <td>{{$key->rtl}}</td>
                    <td>{{$key->penilaian}}</td>
                    <td>{{$key->instruksi}}</td>
                    <td>{{$key->evaluasi}}</td>
                    <td>{{$key->nip}}</td>
                    <td>{{$key->nama}}</td>
                </tr> 
                @endforeach
                  
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div> --}}

    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <!-- Horizontal Form -->
            <div class="card card-primary">
              <!-- /.card-header -->
              <div class="card-header">
                <h3 class="card-title"><a href="{{ url()->previous() }}" class="btn btn-primary"><i class="fa fa-arrow-left nav-icon"></i></a>Riwayat SOAP</h3>
              </div>
              <div class="card-body">
                <div class="row text-sm">
                  <div class="col-3 text-right"><b>Nama</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->nm_pasien}}</div>
                  <div class="col-3 text-right"><b>No. RM</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->no_rkm_medis}}</div>
                  <div class="col-3 text-right"><b>Umur</b></div>
                  <div class="col-9">&nbsp; {{$detailpasien->umur}}</div>
                </div>
              </div>
              <div class="card-body">
                <div class="row">
                @foreach ($data as $key => $value)
                  <div class="col-sm-12 pt-3">
                    <div class="form-inline bg-info p-1"><a class="btn text-primary" href="{{ route('formri-soap', ['no_rawat' => $value->no_rawat, 'tgl_perawatan' => $value->tgl_perawatan, 'jam_rawat' => $value->jam_rawat]) }}">No Rawat : &emsp; <b>{{ $value->no_rawat }}</b></a></div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-inline">
                      Dilakukan Oleh : &emsp; <b>{{ $value->nama }}</b>
                    </div>
                    <div class="form-inline pt-2">Subject :
                      <textarea disabled class="form-control form-control-sm" rows="2" name="keluhan" autocomplete="off" style="width: 100%">{{ $value->keluhan }}</textarea>
                    </div>
                    <div class="form-inline pt-2"> 
                      <div class="col-sm-6"> 
                        Suhu : <u>{{$value->suhu_tubuh}} °C </u>
                      </div>
                      <div class="col-sm-6"> 
                        Tensi : <u>{{$value->tensi}} mmHg </u>
                      </div>
                      <div class="col-sm-6"> 
                        Berat : <u>{{$value->berat}} Kg </u>
                      </div>
                      <div class="col-sm-6"> 
                        TB : <u>{{$value->tinggi}} Cm </u>
                      </div>
                      <div class="col-sm-6"> 
                        RR : <u>{{$value->respirasi}} /mnt </u>
                      </div>
                      <div class="col-sm-6"> 
                        Nadi : <u>{{$value->nadi}} x/mnt </u>
                      </div>
                      <div class="col-sm-6"> 
                        SpO2 : <u>{{$value->spo2}} x/mnt </u>
                      </div>
                      <div class="col-sm-6"> 
                        GCS : <u>{{$value->gcs}} x/mnt </u>
                      </div>
                      <div class="col-sm-12"> 
                        Kesadaran : <u>{{$value->kesadaran}}</u>
                      </div>
                    </div>
                    <div class="form-inline pt-2">Object : 
                      <textarea disabled class="form-control form-control-sm" rows="2" name="pemeriksaan" autocomplete="off" style="width: 100%">{{$value->pemeriksaan}}</textarea>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group row">
                      <div class="col-sm-12">Alergi : <u>{{$value->alergi}}</u></div>
                    </div>
                    <div class="form-inline">Asesmen :
                      <textarea disabled class="form-control form-control-sm" rows="2" name="penilaian" autocomplete="off" style="width: 100%">{{$value->penilaian}}</textarea>
                    </div>
                    <div class="form-inline pt-2">Plan : 
                      <textarea disabled class="form-control form-control-sm" rows="4" name="rtl" autocomplete="off" style="width: 100%">{{ $value->rtl}}</textarea>
                    </div>
                    <div class="form-group">Instruksi :
                      <textarea disabled class="form-control form-control-sm" rows="2" name="instruksi" autocomplete="off" style="width: 100%">{{$value->instruksi}}</textarea>
                    </div>
                    <div class="form-inline pt-2" hidden>Evaluasi : 
                      <textarea disabled class="form-control form-control-sm" rows="2" name="evaluasi" autocomplete="off" style="width: 100%">{{$value->evaluasi}}</textarea>
                    </div>
                  </div>
                  <div class="col-sm-6 text-center">
                    @if (Auth::guard('pegawai')->user()->level != 'Apotek')
                      <a href="{{ route('formri-rincianbiaya', ['no_rawat' => $value->no_rawat]) }}" class="btn btn-success btn-sm">Rincian Total Biaya</a>
                    @endif
                  </div>
                  <div class="col-sm-6 text-center">
                    @if (str_contains($value->evaluasi, "-verif"))
                      <div class="form-control-sm text-success"> Sudah Verifikasi CPPT</div>
                    @else
                      <a href="#" 
                      class="form-control-sm btn btn-block btn-warning btn-xs btn-verifikasi" 
                      data-id="{{ $key + 1 }}"
                      data-no="{{ $value->no_rawat }}"
                      data-tanggal="{{ $value->tgl_perawatan }}"
                      data-jam="{{ $value->jam_rawat }}"
                      data-evaluasi="{{ $value->evaluasi }}">
                      Verifikasi CPPT
                      </a>
                    @endif
                  </div>
                @endforeach
                </div>
              </div>
              <hr>
              <!-- /.card-body -->
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Modal Edit / Verifikasi CPPT -->
<div class="modal fade" id="modalEditCPPT" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <!-- Form Aksi diarahkan ke Route Update Laravel -->
                <meta name="csrf-token" content="{{ csrf_token() }}">
                
                <div class="modal-body">
                    <!-- ID Tersembunyi untuk acuan query update -->
                    <input type="hidden" name="id" id="edit_id">
                    <div class="form-group">
                        <label>No. Rawat</label><div id="no_rawat"></div>
                        <input type="text" name="no_rawat" id="edit_no_rawat" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Perawatan</label>
                        <input type="date" name="tanggal" id="edit_tanggal" class="form-control" readonly>
                        <input type="time" name="jam" id="edit_jam" class="form-control" readonly>
                    </div>

                    <div class="form-group" hidden>
                        <label>Evaluasi</label>
                        <textarea name="evaluasi" id="edit_evaluasi" class="form-control" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-simpan">Verifikasi</button>
                </div>
            {{-- </form> --}}
        </div>
    </div>
</div>

  <!-- Main Footer -->
  <footer class="main-footer">
  @include('template.footer')
  </footer>
</div>
<!-- ./wrapper -->

<!-- SCRIPTS -->
@include('template.script_table')
<script>
$(document).ready(function() {
    // Ketika tombol Verifikasi CPPT diklik
    $('.btn-verifikasi').on('click', function(e) {
        e.preventDefault();

        // 1. Ambil data dari atribut tombol
        let id       = $(this).data('id');
        let no_rawat = $(this).data('no');
        let tanggal  = $(this).data('tanggal');
        let jam      = $(this).data('jam');
        let evaluasi = $(this).data('evaluasi');

        // 2. Masukkan data ke dalam input Form Modal
        $('#edit_id').val(id);
        $('#edit_no_rawat').val(no_rawat);
        $('#edit_tanggal').val(tanggal);
        $('#edit_jam').val(jam);
        $('#edit_evaluasi').val(evaluasi);
        
        // 3. Tampilkan bootstrap modal (Pastikan ID modal sesuai)
        $('#modalEditCPPT').modal('show');
    });

    $('#btn-simpan').on('click', function() {
        var edit_id = $('#edit_id').val();
        var edit_no_rawat = $('#edit_no_rawat').val();
        var edit_tanggal = $('#edit_tanggal').val();
        var edit_jam = $('#edit_jam').val();
        var edit_evaluasi = $('#edit_evaluasi').val();

        // Jalankan AJAX POST
        $.ajax({
            url: "{{route('verifikasi.update')}}",
            type: "POST",
            dataType: "json",
            data: {
                edit_id: edit_id,
                edit_no_rawat: edit_no_rawat,
                edit_tanggal: edit_tanggal,
                edit_jam: edit_jam,
                edit_evaluasi: edit_evaluasi,
                _token: $('meta[name="csrf-token"]').attr('content') // CSRF Token Laravel
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#modalEditCPPT').modal('hide'); // Tutup modal
                    location.reload(); // Reload halaman untuk melihat perubahan jika diperlukan
                } else {
                    alert('Gagal menyimpan: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan sistem. Silakan coba lagi.');
                console.log(xhr.responseText);
            }
        });
    });


});

</script>
</body>
</html>
