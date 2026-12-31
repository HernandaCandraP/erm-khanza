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
          @include('template.menudokterranap', ['no_rawat' => $no_rawat, 'specialis' => Session::get('getspecialis')])

          <div class="col-md-12 mt-4">
            <!-- Horizontal Form -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">::[ Pemeriksaan Operasi ]::</h3>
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
                    <a href="{{ route('form/listdata', ['no_rawat' => $detailpasien[0]->no_rawat, 'tabel' => 'PemeriksaanUSG']) }}" class="btn btn-warning btn-sm">Riwayat Pemeriksaan USG</a>
                  </div> --}}
                  </div>
                </div>
              </form>
              @include('template.alert')
              <!-- form start -->
              <form action="{{route('formri-tambah')}}" method="post" class="form-horizontal">
                {{ csrf_field() }}
                <div  class="card-body">
                  <div class="form-group row text-sm">
                    <div class="form-inline row">
                      {{-- <div class="col-xs-6 pt-1">&emsp;&emsp; Dokter &emsp;: {{$pem_periksa->nama}} &emsp;&emsp;</div> --}}
                      <input type="text" name="no_rawat" class="form-control" value="{{$detailpasien[0]->no_rawat}}" hidden>
                      <input type="text" name="nip" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      <input type="text" name="niplama" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      <input type="text" name="tabel" class="form-control" value="HasilPemeriksaanOperasi" hidden>
                      <input type="date" name="tgl_perawatan2" class="form-control" placeholder="tgl_perawatan" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" hidden>
                      {{-- <input type="time" name="jam_rawat" class="form-control" placeholder="jam_rawat" value="{{Carbon\Carbon::now()->format('H:i:s')}}" hidden> --}}
                    </div>
                  </div>

                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-12 p-3">
                          <div class="row">
                            <div class="col-2 text-right">Operasi</div>
                            <div class="col-10 select2-purple">
                            <select class="select2 form-control form-control-sm" name="kode_paket" id="kode_paket" data-placeholder="Nama Operasi" data-dropdown-css-class="select2-purple" required>
                              <option value="" {{ old('kode_paket', $pem_periksa->kode_paket) == '-' ? 'selected' : '' }}></option>
                              @foreach ($paket_operasi as $poperasi)
                                <option value="{{ $poperasi->kode_paket }}" {{ old('kode_paket', $pem_periksa->kode_paket) == $poperasi->kode_paket ? 'selected':'' }}>{{$poperasi->kode_paket}} | {{$poperasi->nm_perawatan}}</option>
                              @endforeach
                            </select>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-4 text-right">Kategori</div>
                            <div class="col-8">
                              <div class="form-group">
                                <select class="form-control form-control-sm select2" name="kategori" id="kategori">
                                  <option value="-" {{ old('kategori', $pem_periksa->kategori) == '-' ? 'selected':'' }}>-</option>
                                  <option value="Ringan" {{ old('kategori', $pem_periksa->kategori) == 'Ringan' ? 'selected':'' }}>Ringan</option>
                                  <option value="Ringan Cito" {{ old('kategori', $pem_periksa->kategori) == 'Ringan Cito' ? 'selected':'' }}>Ringan Cito</option>
                                  <option value="Ringan Khusus" {{ old('kategori', $pem_periksa->kategori) == 'Ringan Khusus' ? 'selected':'' }}>Ringan Khusus</option>
                                  <option value="Ringan Khusus Cito" {{ old('kategori', $pem_periksa->kategori) == 'Ringan Khusus Cito' ? 'selected':'' }}>Ringan Khusus Cito</option>
                                  <option value="Ringan Khusus Cito Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Ringan Khusus Cito Ganda' ? 'selected':'' }}>Ringan Khusus Cito Ganda</option>
                                  <option value="Sedang Cito" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Cito' ? 'selected':'' }}>Sedang Cito</option>
                                  <option value="Sedang Khusus" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Khusus' ? 'selected':'' }}>Sedang Khusus</option>
                                  <option value="Sedang Khusus Cito" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Khusus Cito' ? 'selected':'' }}>Sedang Khusus Cito</option>
                                  <option value="Sedang Khusus Cito Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Khusus Cito Ganda' ? 'selected':'' }}>Sedang Khusus Cito Ganda</option>
                                  <option value="Besar Cito" {{ old('kategori', $pem_periksa->kategori) == 'Besar Cito' ? 'selected':'' }}>Besar Cito</option>
                                  <option value="Besar Khusus" {{ old('kategori', $pem_periksa->kategori) == 'Besar Khusus' ? 'selected':'' }}>Besar Khusus</option>
                                  <option value="Besar Khusus Cito" {{ old('kategori', $pem_periksa->kategori) == 'Besar Khusus Cito' ? 'selected':'' }}>Besar Khusus Cito</option>
                                  <option value="Besar Khusus Cito Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Besar Khusus Cito Ganda' ? 'selected':'' }}>Besar Khusus Cito Ganda</option>
                                  <option value="Khusus" {{ old('kategori', $pem_periksa->kategori) == 'Khusus' ? 'selected':'' }}>Khusus</option>
                                  <option value="Besar" {{ old('kategori', $pem_periksa->kategori) == 'Besar' ? 'selected':'' }}>Besar</option>
                                  <option value="Sedang" {{ old('kategori', $pem_periksa->kategori) == 'Sedang' ? 'selected':'' }}>Sedang</option>
                                  <option value="Kecil" {{ old('kategori', $pem_periksa->kategori) == 'Kecil' ? 'selected':'' }}>Kecil</option>
                                  <option value="Elektive" {{ old('kategori', $pem_periksa->kategori) == 'Elektive' ? 'selected':'' }}>Elektive</option>
                                  <option value="Emergency" {{ old('kategori', $pem_periksa->kategori) == 'Emergency' ? 'selected':'' }}>Emergency</option>
                                  <option value="Besar Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Besar Ganda' ? 'selected':'' }}>Besar Ganda</option>
                                  <option value="Besar Khusus Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Besar Khusus Ganda' ? 'selected':'' }}>Besar Khusus Ganda</option>
                                  <option value="Sedang Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Ganda' ? 'selected':'' }}>Sedang Ganda</option>
                                  <option value="Sedang Khusus Ganda" {{ old('kategori', $pem_periksa->kategori) == 'Sedang Khusus Ganda' ? 'selected':'' }}>Sedang Khusus Ganda</option>
                                </select>
                              </div>
                            </div>

                            <div class="col-4 text-right pt-2">Jam Mulai</div>
                            <div class="col-8 pt-2 select2-purple">
                                <input type="datetime-local" name="tanggal" class="form-control form-control-sm" placeholder="Waktu Selesai"
                                value="{{ !empty($lap_op->tanggal) ? \Carbon\Carbon::parse($lap_op->tanggal)->format('Y-m-d H:i:s') : \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}">
                            </div>

                            <div class="col-4 text-right pt-2">Jam Selesai</div>
                            <div class="col-8 pt-2 select2-purple">
                                <input type="datetime-local" name="selesaioperasi" class="form-control form-control-sm" placeholder="Waktu Selesai"
                                value="{{ !empty($lap_op->selesaioperasi) ? \Carbon\Carbon::parse($lap_op->selesaioperasi)->format('Y-m-d H:i:s') : \Carbon\Carbon::now()->format('Y-m-d H:i:s') }}">
                            </div>

                            <div class="col-4 text-right pt-2">Operator1</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="operator1" id="operator1" data-placeholder="Pilih Operator 1" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('operator1', $pem_periksa->operator1) == '-' ? 'selected' : '' }}></option>
                                @foreach ($dokterOperator as $dr)
                                  <option value="{{ $dr->kd_dokter }}" {{ old('operator1', $pem_periksa->operator1) == $dr->kd_dokter ? 'selected':'' }}>{{$dr->kd_dokter}} | {{$dr->nm_dokter}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Operator2</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="operator2" id="operator2" data-placeholder="Pilih Operator 2" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('operator2', $pem_periksa->operator2) == '-' ? 'selected' : '' }}></option>
                                @foreach ($dokterOperator as $dr)
                                  <option value="{{ $dr->kd_dokter }}" {{ old('operator2', $pem_periksa->operator2) == $dr->kd_dokter ? 'selected':'' }}>{{$dr->kd_dokter}} | {{$dr->nm_dokter}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">dr Anestesi</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="dokter_anestesi" id="dokter_anestesi" data-placeholder="Pilih dr Anestesi" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('dokter_anestesi', $pem_periksa->dokter_anestesi) == '-' ? 'selected' : '' }}></option>
                                @foreach ($dokterAnestesi as $dr)
                                  <option value="{{ $dr->kd_dokter }}" {{ old('dokter_anestesi', $pem_periksa->dokter_anestesi) == $dr->kd_dokter ? 'selected':'' }}>{{$dr->kd_dokter}} | {{$dr->nm_dokter}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Bidan</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="bidan" id="bidan" data-placeholder="Pilih Bidan" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('bidan', $pem_periksa->bidan) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatBidan as $pr)
                                    <option value="{{ $pr->nip }}" {{ old('bidan', $pem_periksa->bidan) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Instrumen</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="instrumen" id="instrumen" data-placeholder="Pilih Instrumen" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('instrumen', $pem_periksa->instrumen) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('instrumen', $pem_periksa->instrumen) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-4 text-right">Jenis Anestesi</div>
                            <div class="col-8"><input type="text" name="jenis_anasthesi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('jenis_anasthesi', $pem_periksa->jenis_anasthesi) }}"></div>

                            <div class="col-4 text-right pt-2">Asisten Operator1</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="asisten_operator1" id="asisten_operator1" data-placeholder="Pilih Operator 1" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('asisten_operator1', $pem_periksa->asisten_operator1) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('asisten_operator1', $pem_periksa->asisten_operator1) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Asisten Operator2</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="asisten_operator2" id="asisten_operator2" data-placeholder="Pilih Operator 2" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('asisten_operator2', $pem_periksa->asisten_operator2) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('asisten_operator2', $pem_periksa->asisten_operator2) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Asisten Operator3</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="asisten_operator3" id="asisten_operator3" data-placeholder="Pilih Operator 3" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('asisten_operator3', $pem_periksa->asisten_operator3) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('asisten_operator3', $pem_periksa->asisten_operator3) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Asisten Anestesi</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="asisten_anestesi" id="asisten_anestesi" data-placeholder="Pilih Asisten Anestesi" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('asisten_anestesi', $pem_periksa->asisten_anestesi) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatAnestesi as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('asisten_anestesi', $pem_periksa->asisten_anestesi) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Perawat Resusitas</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="perawaat_resusitas" id="perawaat_resusitas" data-placeholder="Pilih Perawat Resusitas" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('perawaat_resusitas', $pem_periksa->perawaat_resusitas) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('perawaat_resusitas', $pem_periksa->perawaat_resusitas) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-4 text-right pt-2">Omloop/Sirkuler</div>
                            <div class="col-8 pt-2 select2-purple">
                              <select class="select2 form-control form-control-sm" name="omloop" id="omloop" data-placeholder="Pilih Omlop" data-dropdown-css-class="select2-purple">
                                <option value="" {{ old('omloop', $pem_periksa->omloop) == '-' ? 'selected' : '' }}></option>
                                @foreach ($perawatOperator as $pr)
                                  <option value="{{ $pr->nip }}" {{ old('omloop', $pem_periksa->omloop) == $pr->nip ? 'selected':'' }}>{{$pr->nip}} | {{$pr->nama}}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-12 row">
                          <div class="col-5 pt-2">Diagnosis Pre-operatif</div>
                          <div class="col-7 pt-2"><input type="text" name="diagnosa_preop" class="form-control form-control-sm" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_preop', $lap_op->diagnosa_preop) }}"></div>
                          <div class="col-5 pt-2">Diagnosis Post-operatif</div>
                          <div class="col-7 pt-2"><input type="text" name="diagnosa_postop" class="form-control form-control-sm" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_postop', $lap_op->diagnosa_postop) }}"></div>
                          <div class="col-5 pt-2">Jaringan di-eksisi/insisi</div>
                          <div class="col-7 pt-2"><input type="text" name="jaringan_dieksekusi" class="form-control form-control-sm" autocomplete="off" style="width: 100%" value="{{ old('jaringan_dieksekusi', $lap_op->jaringan_dieksekusi) }}"></div>
                          <div class="col-5 pt-2">Dikirim Pemeriksaan PA</div>
                          <div class="col-5 pt-2">
                            <select class="form-control form-control-sm select2" name="permintaan_pa" id="permintaan_pa">
                              <option value="Ya" {{ old('permintaan_pa', $lap_op->permintaan_pa) == 'Ya' ? 'selected':'' }}>Ya</option>
                              <option value="Tidak" {{ old('permintaan_pa', $lap_op->permintaan_pa) == 'Tidak' ? 'selected':'' }}>Tidak</option>
                            </select>
                          </div>
                          <div class="col-5 pt-2">Nomor Implan</div>
                          <div class="col-7 pt-2"><input type="text" name="nomor_implan" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('nomor_implan', $lap_op->nomor_implan) }}"></div>
                        </div>
                        <div class="col-sm-12">
                          Laporan Operasi
                          <textarea class="form-control" rows="9" name="laporan_operasi" autocomplete="off" style="width: 100%" required>{{ old('laporan_operasi', $lap_op->laporan_operasi) }}</textarea>
                        </div>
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
