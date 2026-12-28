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
                <h3 class="card-title">::[ Pemeriksaan USG ]::</h3>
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
                  <label class="col-sm-12 col-form-label-sm text-danger"><h5>{{$cekriwayatusg == 0 ? "USG Belum Tersimpan" :  ""}}</h5><hr></label>
                  <div class="form-group row text-sm">
                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Dokter &emsp;: {{$pem_usg->nama}} &emsp;&emsp;</div>
                      <input type="text" name="no_rawat" class="form-control" value="{{$detailpasien[0]->no_rawat}}" hidden>
                      <input type="text" name="nip" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      <input type="text" name="niplama" class="form-control" value="{{ $pem_usg->kd_dokter }}" hidden>
                      <input type="text" name="tabel" class="form-control" value="HasilPemeriksaanUSG" hidden>
                      <input type="date" name="tgl_perawatan2" class="form-control" placeholder="tgl_perawatan" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" hidden>
                      <input type="time" name="jam_rawat" class="form-control" placeholder="jam_rawat" value="{{Carbon\Carbon::now()->format('H:i:s')}}" hidden>
                    </div>

                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Tanggal &emsp;</div>
                      <div class="col-xs-6 pt-1">
                        <input type="datetime-local" name="tanggal" class="form-control" placeholder="Waktu Selesai" value="{{Carbon\Carbon::now()->format('Y-m-d H:i:s')}}">
                      </div>
                    </div>
                  </div>

                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-3 text-right">Kiriman Dari</div>
                            <div class="col-9"><input type="text" name="kiriman_dari" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('kiriman_dari', $pem_usg->kiriman_dari) }}"></div>
                            <div class="w-100 pt-2"></div>
                            <div class="col-3 text-right">HTA</div>
                            <div class="col-9"><input type="text" name="hta" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('hta', $pem_usg->hta) }}"></div>
                            <div class="w-100 pt-2"></div>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-3 text-right">Diagnosa Klinis</div>
                            <div class="col-9"><input type="text" name="diagnosa_klinis" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_klinis', $pem_usg->diagnosa_klinis) }}"></div>
                            <div class="w-100 pt-2"></div>
                            <div class="col-3 text-right">Jenis Prestasi</div>
                            <div class="col-9"><input type="text" name="jenis_prestasi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('jenis_prestasi', $pem_usg->jenis_prestasi) }}"></div>
                          </div>
                        </div>
                        <div class="col-sm-4 row">
                          <div class="col-7 text-right">Ukuran Kantong Gestasi (GS)</div>
                          <div class="col-5"><input type="text" name="kantong_gestasi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('kantong_gestasi', $pem_usg->kantong_gestasi) }}"></div>
                          <div class="col-7 text-right">Panjang Femur (FL)</div>
                          <div class="col-5"><input type="text" name="panjang_femur" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('panjang_femur', $pem_usg->panjang_femur) }}"></div>
                          <div class="col-7 text-right">Derajat Maturitas Plasenta</div>
                          <div class="col-5">
                            <div class="form-group">
                              <select class="form-control select2" name="derajat_maturitas" id="derajat_maturitas">
                                <option value="0" {{ old('derajat_maturitas', $pem_usg->derajat_maturitas) == '0' ? 'selected':'' }}>0</option>
                                <option value="1" {{ old('derajat_maturitas', $pem_usg->derajat_maturitas) == '1' ? 'selected':'' }}>1</option>
                                <option value="2" {{ old('derajat_maturitas', $pem_usg->derajat_maturitas) == '2' ? 'selected':'' }}>2</option>
                                <option value="3" {{ old('derajat_maturitas', $pem_usg->derajat_maturitas) == '3' ? 'selected':'' }}>3</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-4 row">
                          <div class="col-7 text-right">Ukuran Bokong-Kepala (CRL)</div>
                          <div class="col-5"><input type="text" name="ukuran_bokongkepala" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('ukuran_bokongkepala', $pem_usg->ukuran_bokongkepala) }}"></div>
                          <div class="col-7 text-right">Lingkar Abdomen (AC)</div>
                          <div class="col-5"><input type="text" name="lingkar_abdomen" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('lingkar_abdomen', $pem_usg->lingkar_abdomen) }}"></div>
                          <div class="col-7 text-right">Jumlah Air Ketuban</div>
                          <div class="col-5">
                            <select class="form-control select2" name="jumlah_air_ketuban" id="jumlah_air_ketuban">
                              <option value="Cukup" {{ old('jumlah_air_ketuban', $pem_usg->jumlah_air_ketuban) == 'Cukup' ? 'selected':'' }}>Cukup</option>
                              <option value="Berkurang" {{ old('jumlah_air_ketuban', $pem_usg->jumlah_air_ketuban) == 'Berkurang' ? 'selected':'' }}>Berkurang</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-4 row">
                          <div class="col-7 text-right">Diameter Biparietal (BDP)</div>
                          <div class="col-5"><input type="text" name="diameter_biparietal" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diameter_biparietal', $pem_usg->diameter_biparietal) }}"></div>
                          <div class="col-7 text-right">Tafsiran Berat Janin (TBJ)</div>
                          <div class="col-5"><input type="text" name="tafsiran_berat_janin" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('tafsiran_berat_janin', $pem_usg->tafsiran_berat_janin) }}"></div>
                          <div class="col-7 text-right">Peluang Sex</div>
                          <div class="col-5">
                            <select class="form-control select2" name="peluang_sex" id="peluang_sex">
                              <option value="-" {{ old('peluang_sex', $pem_usg->peluang_sex) == '-' ? 'selected':'' }}>-</option>
                              <option value="Laki-laki" {{ old('peluang_sex', $pem_usg->peluang_sex) == 'Laki-laki' ? 'selected':'' }}>Laki-laki</option>
                              <option value="Perempuan" {{ old('peluang_sex', $pem_usg->peluang_sex) == 'Perempuan' ? 'selected':'' }}>Perempuan</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-6 row">
                          <div class="col-5 text-right">Usia Kehamilan Sesuai</div>
                          <div class="col-7"><input type="text" name="usia_kehamilan" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('usia_kehamilan', $pem_usg->usia_kehamilan) }}"></div>
                          <div class="col-5 text-right">Indeks Cairan Ketuban (ICK)</div>
                          <div class="col-7"><input type="text" name="indek_cairan_ketuban" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('indek_cairan_ketuban', $pem_usg->indek_cairan_ketuban) }}"></div>
                        </div>
                        <div class="col-sm-6 row">
                          <div class="col-5 text-right">Plasenta Plasenta Berimplatansi Di</div>
                          <div class="col-7"><input type="text" name="plasenta_berimplatansi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('plasenta_berimplatansi', $pem_usg->plasenta_berimplatansi) }}"></div>
                          <div class="col-5 text-right">Kelainan Kongenital Mayor</div>
                          <div class="col-7"><input type="text" name="kelainan_kongenital" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('kelainan_kongenital', $pem_usg->kelainan_kongenital) }}"></div>
                        </div>
                        <div class="col-sm-12">
                          Kesimpulan
                          <textarea class="form-control" rows="5" name="kesimpulan" autocomplete="off" style="width: 100%" required>{{ old('kesimpulan', $pem_usg->kesimpulan) }}</textarea>
                        </div>
                        <div class="w-100 pt-2"></div>
                        <div class="col-12 text-left">
                            <div class="col-sm-12">
                                <div class="row justify-content-around">
                                    <a href="{{ route('ambil-gambar', ['getUrl' => 'hasilpemeriksaanusg', 'noRawat' => $detailpasien[0]->no_rawat]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="width: 45%; font-size: 14px;">Ambil Gambar</a>
                                </div>
                            </div>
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
</body>
</html>
