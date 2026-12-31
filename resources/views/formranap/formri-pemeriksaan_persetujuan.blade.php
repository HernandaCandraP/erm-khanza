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
                <h3 class="card-title">::[ Persetujuan/Penolakan ]::</h3>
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
              <form action="{{route('formri-tambah')}}" method="post" class="form-horizontal">
                {{ csrf_field() }}
                <div  class="card-body">
                  <label class="col-sm-12 col-form-label-sm text-danger"><h5>{{$cekriwayat_persetujuan == 0 ? "Belum Ada Persetujuan/Penolakan" :  ""}}</h5><hr></label>
                  <div class="form-group row text-sm">
                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Dokter &emsp;: {{$pem_persetujuan->nama}} &emsp;&emsp;</div>
                      <input type="text" name="no_rawat" class="form-control" value="{{$detailpasien[0]->no_rawat}}" hidden>
                      <input type="text" name="nip" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      <input type="text" name="niplama" class="form-control" value="{{ $pem_persetujuan->kd_dokter }}" hidden>
                      <input type="text" name="tabel" class="form-control" value="HasilPemeriksaanPersetujuan" hidden>
                      <input type="date" name="tgl_perawatan2" class="form-control" placeholder="tgl_perawatan" value="{{Carbon\Carbon::now()->format('Y-m-d')}}" hidden>
                      <input type="time" name="jam_rawat" class="form-control" placeholder="jam_rawat" value="{{Carbon\Carbon::now()->format('H:i:s')}}" hidden>
                      <input type="text" name="no_pernyataan" class="form-control" value="{{$pem_persetujuan->no_pernyataan}}" hidden>
                    </div>

                    <div class="form-inline row">
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Tanggal &emsp;</div>
                      <div class="col-xs-6 pt-1">
                        <input type="datetime-local" name="tanggal" class="form-control" placeholder="Waktu Selesai" value="{{Carbon\Carbon::now()->format('Y-m-d H:i:s')}}">
                      </div>
                    </div>

                    {{-- cek pm
                    {{$pem_persetujuan->no_pernyataan}} --}}
                  </div>

                  <div>
                    <h4>
                        Jenis Informasi
                        {{-- <a href="{{ route('data-template', ['no_rawat' => $detailpasien[0]->no_rawat, 'tabel' => 'DataResumeMedisPasienRawatJalan']) }}" class="btn btn-warning btn-sm">Data Template</a> --}}
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#dataTemplate">
                            Data Template
                        </button>
                    </h4>
                  </div>

                    <!-- Modal -->
                    <div class="modal fade" id="dataTemplate" tabindex="-1" role="dialog" aria-labelledby="dataTemplateTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="dataTemplateTitle">Data Template</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered table-striped">
                                        <tbody>
                                            @foreach ($dataTemplate as $dt)
                                                <tr>
                                                    <td hidden>{{$dt->kode_template}}</td>
                                                    <td>{{$dt->diagnosa}}</td>
                                                    <td style="width: 30%">
                                                        <button type="button" class="btn btn-primary" onclick="pilih_template1_1('{{$dt->kode_template}}')">Pilih</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-12 text-left">
                                Diagnosa
                                <textarea class="form-control" id="diagnosa" rows="2" name="diagnosa" style="width: 100%" autocomplete="off">{{ old('diagnosa', $pem_persetujuan->diagnosa) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="diagnosa" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diagnosa', $pem_persetujuan->diagnosa) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Indikasi Tindakan
                                <textarea class="form-control" id="indikasi_tindakan" rows="2" name="indikasi_tindakan" style="width: 100%" autocomplete="off">{{ old('indikasi_tindakan', $pem_persetujuan->indikasi_tindakan) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="irama" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('irama', $pem_persetujuan->irama) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Tujuan
                                <textarea class="form-control" id="tujuan" rows="2" name="tujuan" style="width: 100%" autocomplete="off">{{ old('tujuan', $pem_persetujuan->tujuan) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="tujuan" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('tujuan', $pem_persetujuan->tujuan) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Komplikasi
                                <textarea class="form-control" id="komplikasi" rows="2" name="komplikasi" style="width: 100%" autocomplete="off">{{ old('komplikasi', $pem_persetujuan->komplikasi) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="axis" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('axis', $pem_persetujuan->axis) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Alternatif & Resikonya
                                <textarea class="form-control" id="alternatif_dan_risikonya" rows="2" name="alternatif_dan_risikonya" style="width: 100%" autocomplete="off">{{ old('alternatif_dan_risikonya', $pem_persetujuan->alternatif_dan_risikonya) }}</textarea>
                            </div>
                            {{-- <div class="col-5">
                              <div class="form-group">
                                <select class="form-control select2" name="segmenst" id="segmenst">
                                  <option value="Normal" {{ old('segmenst', $pem_persetujuan->segmenst) == 'Normal' ? 'selected':'' }}>Normal</option>
                                  <option value="Tidak Normal" {{ old('segmenst', $pem_persetujuan->segmenst) == 'Tidak Normal' ? 'selected':'' }}>Tidak Normal</option>
                                </select>
                              </div>
                            </div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-2 text-right" hidden>Biaya</div>
                            <div class="col-6"><input type="text" name="biaya" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('biaya', $pem_persetujuan->biaya) }}" hidden></div>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-12 text-left">
                                Tindakan Kedokteran
                                <textarea class="form-control" id="tindakan" rows="2" name="tindakan" style="width: 100%" autocomplete="off">{{ old('tindakan', $pem_persetujuan->tindakan) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="diagnosa_klinis" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_klinis', $pem_persetujuan->diagnosa_klinis) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Tata Cara
                                <textarea class="form-control" id="tata_cara" rows="2" name="tata_cara" style="width: 100%" autocomplete="off">{{ old('tata_cara', $pem_persetujuan->tata_cara) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="laju_jantung" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('laju_jantung', $pem_persetujuan->laju_jantung) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Risiko
                                <textarea class="form-control" id="risiko" rows="2" name="risiko" style="width: 100%" autocomplete="off">{{ old('risiko', $pem_persetujuan->risiko) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="intervalpr" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('intervalpr', $pem_persetujuan->intervalpr) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Prognosis
                                <textarea class="form-control" id="prognosis" rows="2" name="prognosis" style="width: 100%" autocomplete="off">{{ old('prognosis', $pem_persetujuan->prognosis) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="kompleksqrs" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('kompleksqrs', $pem_persetujuan->kompleksqrs) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-12 text-left">Lain-lain
                                <textarea class="form-control" id="lain_lain" rows="2" name="lain_lain" style="width: 100%" autocomplete="off">{{ old('lain_lain', $pem_persetujuan->lain_lain) }}</textarea>
                            </div>
                            {{-- <div class="col-5">
                              <div class="form-group">
                                <select class="form-control select2" name="gelombangt" id="gelombangt">
                                  <option value="Normal" {{ old('gelombangt', $pem_persetujuan->gelombangt) == 'Normal' ? 'selected':'' }}>Normal</option>
                                  <option value="Tidak Normal" {{ old('gelombangt', $pem_persetujuan->gelombangt) == 'Tidak Normal' ? 'selected':'' }}>Tidak Normal</option>
                                </select>
                              </div>
                            </div> --}}
                          </div>
                        </div>
                        {{-- <div class="col-sm-12">
                          Kesimpulan
                          <textarea class="form-control" rows="9" name="kesimpulan" autocomplete="off" style="width: 100%" required>{{ old('kesimpulan', $pem_persetujuan->kesimpulan) }}</textarea>
                        </div> --}}
                      </div>
                    </div>
                  </div>

                  <div>
                    <h4>Penerima Informasi</h4>
                  </div>
                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-3 text-right">
                                Hubungan dengan Pasien
                            </div>
                            <div class="col-5">
                              <div class="form-group">
                                <select class="form-control form-control-sm select2" name="hubungan_penerima_informasi" id="hubungan_penerima_informasi">
                                  <option value="Diri Sendiri" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Diri Sendiri' ? 'selected':'' }}>Diri Sendiri</option>
                                  <option value="Orang Tua" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Orang Tua' ? 'selected':'' }}>Orang Tua</option>
                                  <option value="Anak" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Anak' ? 'selected':'' }}>Anak</option>
                                  <option value="Saudara Kandung" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Saudara Kandung' ? 'selected':'' }}>Saudara Kandung</option>
                                  <option value="Teman" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Teman' ? 'selected':'' }}>Teman</option>
                                  <option value="Lain-lain" {{ old('hubungan_penerima_informasi', $pem_persetujuan->hubungan_penerima_informasi) == 'Lain-lain' ? 'selected':'' }}>Lain-lain</option>
                                </select>
                              </div>
                            </div>
                            <div class="w-100 pt-2"></div>
                            <div class="col-3 text-right">
                                Alasan jika diwakilkan
                            </div>
                            <div class="col-9"><input type="text" name="alasan_diwakilkan_penerima_informasi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('alasan_diwakilkan_penerima_informasi', $pem_persetujuan->alasan_diwakilkan_penerima_informasi) }}"></div>
                            <div class="w-100 pt-2"></div>
                            <div class="col-3 text-right">
                                Penerima Informasi
                            </div>
                            <div class="col-9"><input type="text" name="penerima_informasi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('penerima_informasi', $pem_persetujuan->penerima_informasi) }}"></div>
                            {{-- <div class="w-100 pt-2"></div> --}}
                            {{-- <div class="col-12 text-left">Alternatif & Resikonya
                                <textarea class="form-control" rows="2" name="" style="width: 100%" autocomplete="off"></textarea>
                            </div> --}}
                            {{-- <div class="col-5">
                              <div class="form-group">
                                <select class="form-control select2" name="segmenst" id="segmenst">
                                  <option value="Normal" {{ old('segmenst', $pem_persetujuan->segmenst) == 'Normal' ? 'selected':'' }}>Normal</option>
                                  <option value="Tidak Normal" {{ old('segmenst', $pem_persetujuan->segmenst) == 'Tidak Normal' ? 'selected':'' }}>Tidak Normal</option>
                                </select>
                              </div>
                            </div> --}}
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-12 text-left">
                                Alamat
                                <textarea class="form-control" rows="2" name="alamat_penerima_informasi" style="width: 100%" autocomplete="off">{{ old('alamat_penerima_informasi', $pem_persetujuan->alamat_penerima_informasi) }}</textarea>
                            </div>
                            {{-- <div class="col-9"><input type="text" name="diagnosa_klinis" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('diagnosa_klinis', $pem_persetujuan->diagnosa_klinis) }}"></div> --}}
                            <div class="w-100 pt-2"></div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-4 text-right">
                                        Tgl. Lahir
                                        {{-- <textarea class="form-control" rows="2" name="" style="width: 100%" autocomplete="off"></textarea> --}}
                                    </div>
                                    <div class="col-8"><input type="date" name="tanggal_lahir_penerima_informasi" class="form-control" placeholder="tanggal_lahir_penerima_informasi" value="{{Carbon\Carbon::now()->format('Y-m-d')}}"></div>
                                    {{-- <div class="col-8"><input type="text" name="laju_jantung" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('laju_jantung', $pem_persetujuan->laju_jantung) }}"></div> --}}
                                    <div class="w-100 pt-2"></div>
                                    <div class="col-3 text-right">
                                        J.K.
                                        {{-- <textarea class="form-control" rows="2" name="" style="width: 100%" autocomplete="off"></textarea> --}}
                                    </div>
                                    <div class="col-9">
                                        <div class="form-group">
                                            <select class="form-contro form-control-sm select2" name="jk_penerima_informasi" id="jk_penerima_informasi">
                                                <option value="L" {{ old('jk_penerima_informasi', $pem_persetujuan->jk_penerima_informasi) == 'L' ? 'selected':'' }}>Laki-laki</option>
                                                <option value="P" {{ old('jk_penerima_informasi', $pem_persetujuan->jk_penerima_informasi) == 'P' ? 'selected':'' }}>Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="row">
                                    <div class="col-3 text-right">
                                        No. HP
                                        {{-- <textarea class="form-control" rows="2" name="" style="width: 100%" autocomplete="off"></textarea> --}}
                                    </div>
                                    <div class="col-9"><input type="text" name="no_hp" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('no_hp', $pem_persetujuan->no_hp) }}"></div>
                                    <div class="w-100 pt-2"></div>
                                    <div class="col-5 text-right">
                                        Umur (Tahun)
                                    </div>
                                    <div class="col-7"><input type="text" name="umur_penerima_informasi" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('umur_penerima_informasi', $pem_persetujuan->umur_penerima_informasi) }}"></div>
                                </div>
                            </div>
                            {{-- <div class="w-100 pt-2"></div> --}}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div>
                    <h4>Saksi-saksi</h4>
                  </div>
                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-2 text-right">
                            Saksi Perawat
                        </div>
                        <div class="col-sm-4 pt-2 select2-purple">
                            <select class="select2 form-control form-control-sm" name="saksi_perawat" id="saksi_perawat" data-placeholder="Pilih Pemeriksaan" data-dropdown-css-class="select2-purple">
                                @foreach ($saksi_perawat as $sp)
                                    <option value="{{ $sp->nip }}" {{ old('nip', $pem_persetujuan->nip) == $sp->nip ? 'selected':'' }}>{{$sp->nip}} | {{$sp->nama}}</option>
                                    {{-- <option value="{{ $sp->nip }}" {{ old('saksi_perawat', $old_saksi_perawat->nip ?? '') == $sp->nip ? 'selected':'' }}>{{$sp->nip}} | {{$sp->nama}}</option> --}}
                                @endforeach
                            </select>
                            {{-- testing cek nip saksi perawat
                            {{$pem_persetujuan->nip}} --}}
                        </div>
                        {{-- <div class="col-2"><input type="text" name="nip" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('nip', $pem_persetujuan->nip) }}"></div>
                        <div class="col-4"><input type="text" name="nip" class="form-control" autocomplete="off" style="width: 100%" value="{{ old('nip', $pem_persetujuan->nip) }}"></div> --}}
                      </div>
                    </div>
                  </div>

                  <div>
                    <h4>Ambil Gambar</h4>
                  </div>
                  <div class="card card-primary card-outline">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-12 text-left">
                            <div class="col-sm-12">
                                <div class="row justify-content-around">
                                    <a href="{{ route('ambil-gambar-persetujuan', ['getUrl' => 'persetujuantindakan', 'noPernyataan' => $pem_persetujuan->no_pernyataan, 'noRawat' => $detailpasien[0]->no_rawat]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary" style="width: 45%; font-size: 14px;">Ambil Gambar</a>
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

    //script data template versi 1_1
    function pilih_template1_1(kode_template) {
        $.ajax({
            url: '{{ route("ambil-template") }}',
            type: 'GET',
            data: { kode_template: kode_template },
            dataType: 'json',
            success: function(response) {
                // fix response
                if (!response.success || !response.data) {
                    alert(response.message || 'Data template tidak ditemukan.');
                    return;
                }
                const d = response.data;

                // mengisi nilai input dengan data dari template
                $('textarea[name="diagnosa"]').val(d.diagnosa ?? '');
                $('textarea[name="indikasi_tindakan"]').val(d.indikasi_tindakan ?? '');
                $('textarea[name="tujuan"]').val(d.tujuan ?? '');
                $('textarea[name="komplikasi"]').val(d.komplikasi ?? '');
                $('textarea[name="alternatif_dan_risikonya"]').val(d.alternatif_dan_risikonya ?? '');
                $('textarea[name="tindakan"]').val(d.tindakan ?? '');
                $('textarea[name="tata_cara"]').val(d.tata_cara ?? '');
                $('textarea[name="risiko"]').val(d.risiko ?? '');
                $('textarea[name="prognosis"]').val(d.prognosis ?? '');
                $('textarea[name="lain_lain"]').val(d.lain_lain ?? '');
                $('textarea[name="biaya"]').val(d.biaya ?? '');

                // menutup modal setelah memilih template
                $('#dataTemplate').modal('hide');
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText || error);
            }
        });
    }
</script>
</body>
</html>
