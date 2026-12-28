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
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          @include('template.menudokter', ['no_rawat' => $no_rawat, 'specialis' => Session::get('getspecialis')])

          <div class="col-md-12 mt-4">
            <!-- Horizontal Form -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">::[ Pemeriksaan Slit Lamp ]::</h3>
              </div>
              <!-- /.card-header -->
              <form class="form-horizontal">
                <div class="card-header">
                  <div class="row text-sm"><div class="col-sm-6">
                    <div class="row">
                      <div class="col-5 text-right"><b>Nama</b></div>
                      <div class="col-7">&nbsp; {{$detailpasien[0]->nm_pasien}}</div>
                      <div class="col-5 text-right"><b>No. RM</b></div>
                      <div class="col-7">&nbsp; {{$detailpasien[0]->no_rkm_medis}}</div>
                      <div class="col-5 text-right"><b>No. Rawat</b></div>
                      <div class="col-7">&nbsp; {{$detailpasien[0]->no_rawat}}</div>
                      <div class="col-5 text-right"><b>Umur</b></div>
                      <div class="col-7">&nbsp; {{$detailpasien[0]->umur}}</div>
                    </div>
                  </div>
                  {{-- <div class="col-sm-6 pt-3">
                    <a href="{{ route('form/listdata', ['no_rawat' => $detailpasien[0]->no_rawat, 'tabel' => 'PemeriksaanEKG']) }}" class="btn btn-warning btn-sm">Riwayat Pemeriksaan EKG</a>
                  </div> --}}
                  </div>
                </div>
              </form>
              @include('template.alert')
              <!-- form start -->
              <form action="{{route('form/tambah')}}" method="post" class="form-horizontal">
                {{ csrf_field() }}
                <div  class="card-body">
                  <label class="col-sm-12 col-form-label-sm text-danger"><h5>{{$cekriwayat_slitlamp == 0 ? "Belum Ada Data Hasil Periksa Slit Lamp" :  ""}}</h5><hr></label>
                  <div class="form-group row text-sm">
                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Dokter &emsp;: {{$pem_periksa->nama}} &emsp;&emsp;</div>
                      <input type="text" name="no_rawat" class="form-control" value="{{$detailpasien[0]->no_rawat}}" hidden>
                      <input type="text" name="nip" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      <input type="text" name="niplama" class="form-control" value="{{ $pem_periksa->kd_dokter }}" hidden>
                      <input type="text" name="tabel" class="form-control" value="HasilPemeriksaanSlitLamp" hidden>
                      <input type="date" name="tgl_perawatan2" class="form-control" placeholder="tgl_perawatan" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" hidden>
                      <input type="time" name="jam_rawat" class="form-control" placeholder="jam_rawat" value="{{Carbon\Carbon::now()->format('H:i:s')}}" hidden>
                      {{-- <input type="text" name="no_pernyataan" class="form-control" value="{{$pem_periksa->no_pernyataan}}" hidden> --}}
                    </div>

                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Tanggal &emsp;</div>
                      <div class="col-xs-6 pt-1">
                        <input type="datetime-local" name="tanggal" class="form-control" placeholder="Waktu Selesai" value="{{Carbon\Carbon::now()->format('Y-m-d H:i:s')}}">
                      </div>
                    </div>

                    {{-- cek pm
                    {{$pem_periksa->no_pernyataan}} --}}
                  </div>

                  {{-- <div>
                    <h4>Jenis Informasi</h4>
                  </div> --}}
                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-6">
                            <div class="row">
                                <div class="col-12 text-left">
                                    Kiriman Dari
                                    <input type="text" name="kiriman_dari" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('kiriman_dari', $pem_periksa->kiriman_dari) }}">
                                </div>
                                <div class="w-100 pt-2"></div>
                                <div class="col-12 text-left">
                                    Hasil Periksa
                                    <textarea class="form-control" rows="5" name="hasil_pemeriksaan" style="width: 200%" autocomplete="off">{{ old('hasil_pemeriksaan', $pem_periksa->hasil_pemeriksaan) }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-12 text-left">
                                Diagnosa Klinis
                                <input type="text" name="diagnosa_klinis" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_klinis', $pem_periksa->diagnosa_klinis) }}">
                            </div>
                          </div>
                        </div>
                        <div class="w-100 pt-2"></div>
                        {{-- <div class="col-sm-6"> --}}
                            <div class="col-12 text-left">
                                <div class="col-sm-12">
                                    {{-- variabel awal untuk ambil gambar--}}
                                    @php

                                    @endphp
                                    <div class="row justify-content-around">
                                        <button type="button" class="form-control btn btn-primary btn-sm" style="width: 45%; font-size: 14px;" data-toggle="modal" data-target=".modal-gambar-slitlamp">Gambar Slit Lamp</button>
                                        {{-- eksekusi kode tombol ambil gambar --}}
                                        <a href="{{ route('ambil-gambar', ['getUrl' => 'hasilpemeriksaanslitlamp', 'noRawat' => $detailpasien[0]->no_rawat]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="width: 45%; font-size: 14px;">Ambil Gambar</a>
                                    </div>
                                    <div class="modal fade modal-gambar-slitlamp" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content p-3">
                                                {{-- <div class="image">
                                                    <img src="{{ asset($get_gambar_slitlamp) }}" alt="Berkas Gambar" class="img-fluid" width="200">
                                                </div> --}}

                                                @if(!empty($get_gambar_slitlamp))
                                                    @php
                                                        $ekstensi = strtolower(pathinfo(parse_url($get_gambar_slitlamp, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
                                                    @endphp

                                                    <div class="row">
                                                        {{-- <div class="col-sm-6">
                                                            <div class="row">
                                                                <div class="col-4 text-right">Photo</div>
                                                                <div class="col-7 text-break">{{ basename($gambarPath) }}</div>
                                                            </div>
                                                        </div> --}}
                                                        <div class="col-sm-9">
                                                            @if($ekstensi === 'pdf')
                                                                <div class="mb-2">
                                                                    <a href="{{ $get_gambar_slitlamp }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary">
                                                                        Buka / Download PDF
                                                                    </a>
                                                                </div>
                                                                <iframe src="{{ $get_gambar_slitlamp }}" class="w-100" style="height: 600px; border: 1px solid #ddd;"></iframe>
                                                            @else
                                                                <img src="{{ $get_gambar_slitlamp }}" alt="Hasil Slit Lamp" class="img-fluid w-100" />
                                                            @endif
                                                        </div>
                                                        {{-- <div class="col-sm-6">
                                                            @php
                                                                $ekstensi = strtolower(pathinfo($get_gambar_slitlamp, PATHINFO_EXTENSION));
                                                                // Mengubah path relatif menjadi URL publik Laravel
                                                                $fileUrl = asset($get_gambar_slitlamp);
                                                            @endphp
                                                            <dd>{{$get_gambar_slitlamp}}</dd>

                                                            @if($ekstensi === 'pdf')
                                                                <div class="mb-2">
                                                                    <a href="{{ $fileUrl }}" target="_blank" class="btn btn-sm btn-primary">
                                                                        Buka / Download PDF
                                                                    </a>
                                                                </div>
                                                                <iframe src="{{ $fileUrl }}" class="w-100" style="height: 600px; border: 1px solid #ddd;"></iframe>
                                                            @else
                                                                <img src="{{ $fileUrl }}" class="img-fluid w-100" />
                                                            @endif
                                                        </div> --}}
                                                    </div>
                                                @else
                                                    <p class="text-muted mb-0">Gambar Slit Lamp belum ada.</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {{-- </div> --}}
                      </div>
                    </div>
                  </div>

                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin menghapus data?')" name="action" value="hapus"><i class="fas fa-trash"></i></button>
                  <button type="submit" class="btn btn-info float-right ml-3" name="action" value="simpan">Simpan</button>
                  <button type="submit" class="btn btn-warning float-right ml-3" name="action" value="update">Ganti</button>
                </div>
                <!-- /.card-footer -->
              </form>
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
  @include('template.footer')
  </footer>
</div>
<!-- ./wrapper -->
<!-- SCRIPTS -->
@include('template.script_table')
{{-- @include('template.script_resep') --}}
<script>
    $(document).ready(function() {
    myFunction();
  });

  var myFunction = function(){
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })
    $('#diagnosa_utama').select2({
        minimumInputLength: 3,  // bebas semau kita, tapi w saranin 3 angka lebih biar lebih cepat
        maximumSelectionLength: 4,
        allowClear: true,
        placeholder: 'Input nama',
        ajax: {
          dataType: 'json',
          url: '{{route("ambil_icd")}}',  // ini data yang akan kita ambil untuk di load
          delay: 5,  // ini bebas mau di pake atau tidak
          data: function(params) {
            return {
              search: params.term
            }
          },
          processResults: function (data, page) {
          return {
            results: data
          };
        },
      }
      }).on('select2:select', function (evt) {
          var data = $("#diagnosa_utama option:selected").text();
        // alert("data yang anda pilih"+data+"");
        var element = evt.params.data.element;
        var $element = $(element);

        window.setTimeout(function () {
        if ($("select").find(":selected").length > 1) {
          var $second = $("select").find(":selected").eq(-2);

          $element.detach();
          $second.after($element);
        } else {
          $element.detach();
          $("select").prepend($element);
        }

        $("select").trigger("change");
        }, 1);
      });

      $("select").on("select2:unselect", function (evt) {
        if ($("select").find(":selected").length) {
          var element = evt.params.data.element;
          var $element = $(element);
        $
        ("select").find(":selected").after($element);
        }
      });
  }



</script>
</body>
</html>
