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
                <h3 class="card-title">::[ Konsultasi Medik ]::</h3>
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
                  <div class="col-sm-6 pt-3">
                    {{-- <a href="{{ route('form/listdata', ['no_rawat' => $detailpasien[0]->no_rawat, 'tabel' => 'PemeriksaanEKG']) }}" class="btn btn-warning btn-sm">Riwayat Pemeriksaan EKG</a> --}}
                  </div>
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
                      <div class="col-xs-6 pt-1">&emsp;&emsp; Dokter &emsp;: {{$nama_dokter}} &emsp;&emsp;</div>
                      <input type="text" name="no_rawat" class="form-control" value="{{$detailpasien[0]->no_rawat}}" hidden>
                      <input type="text" name="nip" class="form-control" value="{{ Auth::guard('pegawai')->user()->nik}}" hidden>
                      {{-- <input type="text" name="niplama" class="form-control" value="{{ $edukasi->nik }}" hidden> --}}
                      <input type="text" name="tabel" class="form-control" value="KonsulMedik" hidden>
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
                      <div class="row text-sm"> 
                        <div class="col-sm-6"> 
                          Permintaan
                          <select class="form-control form-control-sm" name="jenis_permintaan" id="jenis_permintaan">
                            <option value="Konsultasi" {{ old('jenis_permintaan', $listkonsulmedik->jenis_permintaan) == 'Konsultasi' ? 'selected':'' }}>Konsultasi</option>
                            <option value="Evaluasi" {{ old('jenis_permintaan', $listkonsulmedik->jenis_permintaan) == 'Evaluasi' ? 'selected':'' }}>Evaluasi</option>
                            <option value="Rawat Bersama" {{ old('jenis_permintaan', $listkonsulmedik->jenis_permintaan) == 'Rawat Bersama' ? 'selected':'' }}>Rawat Bersama</option>
                            <option value="Alih Rawat" {{ old('jenis_permintaan', $listkonsulmedik->jenis_permintaan) == 'Alih Rawat' ? 'selected':'' }}>Alih Rawat</option>
                            <option value="Pre/Post Operasi" {{ old('jenis_permintaan', $listkonsulmedik->jenis_permintaan) == 'Pre/Post Operasi' ? 'selected':'' }}>Pre/Post Operasi</option>
                          </select>
                        </div>
                        <div class="col-sm-6"> 
                          Diagnosa Kerja
                          <div class="input-group-append" >
                            <input type="text" name="diagnosa_kerja" class="form-control form-control-sm" autocomplete="off" value="{{ old('diagnosa_kerja', $listkonsulmedik->diagnosa_kerja) }}">
                          </div>
                        </div>
                        <div class="col-sm-6"> 
                          Dokter yang Dikonsuli
                          <div class="input-group-append" >
                            <select class="form-control form-control-sm select2" id="kd_dokter_dikonsuli" name="kd_dokter_dikonsuli" required>
                              <option value="" disabled selected>Pilih Dokter</option> 
                              @foreach ($listdokter as $key)
                                <option value="{{ $key->kd_dokter }}">{{$key->nm_dokter}}</option> 
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-12"> 
                          Uraian
                          <textarea class="form-control" rows="3 name="uraian_konsultasi" autocomplete="off" style="width: 100%" required>{{ old('uraian_konsultasi', $listkonsulmedik->uraian_konsultasi) }}</textarea>
                        </div>
                      </div>
                    </div>
                  </div>
                  {{-- <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah yakin ingin menghapus data?')" name="action" value="hapus"><i class="fas fa-trash"></i></button> --}}
                  <button type="submit" class="btn btn-info float-right ml-3" name="action" value="simpan">Simpan</button>
                  {{-- <button type="submit" class="btn btn-warning float-right ml-3" name="action" value="update_with_time">Ganti</button> --}}
                </div>
                <!-- /.card-body -->
                <!-- /.card-footer -->
              </form>
              <div class="card-footer">
                <div class="row">
                @foreach ($riwayatkonsul as $key => $value)
                  <div class="col-sm-12 pt-3">
                    <div class="form-inline bg-info p-1"><a class="btn text-primary"><b>{{ $value->no_permintaan }} - {{ $value->tanggal }}</b></a></div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-inline">
                      Pengirim : <b>{{ $value->nm_dokter }}</b>
                    </div>
                    <div class="form-inline pt-2">Jenis Permintaan : <b>{{$value->jenis_permintaan }}</b></div>
                    <div class="form-inline">Diagnosa : <b>{{$value->diagnosa_kerja}}</b></div>
                    <div class="form-inline">Uraian : 
                      <textarea disabled class="form-control form-control-sm" rows="4" name="diagnosa_kerja" autocomplete="off" style="width: 100%">{{ $value->uraian_konsultasi}}</textarea>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-inline">
                      Yang Dikonsuli : <b>{{ $value->nm_dokter_dikonsuli }}</b>
                    </div>
                    <div class="form-inline"> 
                      @if ($value->kd_dokter_dikonsuli == $kd_dokter )
                        @if ($value->diagnosa_kerja_jawaban)
                        <a href="#" 
                          class="form-control-sm btn btn-block btn-success btn-xs btn-jawab" 
                          data-id="{{ $key + 1 }}"
                          data-no="{{ $value->no_permintaan }}"
                          data-tanggal="{{ $value->tanggal }}"
                          data-diagnosa-jawaban="{{ $value->diagnosa_kerja_jawaban }}"
                          data-uraian-jawaban="{{ $value->uraian_jawaban }}">
                          Update Konsul
                        </a>
                        @else
                        <a href="#" 
                          class="form-control-sm btn btn-block btn-warning btn-xs btn-jawab" 
                          data-id="{{ $key + 1 }}"
                          data-no="{{ $value->no_permintaan }}"
                          data-tanggal="{{ $value->tanggal }}"
                          data-diagnosa-jawaban="{{ $value->diagnosa_kerja_jawaban }}"
                          data-uraian-jawaban="{{ $value->uraian_jawaban }}">
                          Jawab Konsul
                        </a>
                        @endif
                      @endif
                    </div>
                    <div class="form-inline">Diagnosa Jawaban : <b>{{$value->diagnosa_kerja_jawaban}}</b></div>
                    <div class="form-inline">Uraian : 
                      <textarea disabled class="form-control form-control-sm" rows="4" name="diagnosa_kerja_jawaban" autocomplete="off" style="width: 100%">{{ $value->uraian_jawaban}}</textarea>
                    </div>
                  </div>
                @endforeach
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <div class="modal fade" id="modalJawabKonsul" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Jawab Konsultasi</h5>
            </div>
            <!-- Masukkan CSRF Token di bagian atas file Blade atau di dalam <head> -->
            <meta name="csrf-token" content="{{ csrf_token() }}">

            <!-- Tambahkan input tersembunyi (hidden) di dalam modal-body untuk menampung No Permintaan -->
            <div class="modal-body">
                <input type="hidden" id="pop-no-input"> <!-- Untuk dikirim ke database -->
                <p><strong>No. Permintaan:</strong> <span id="pop-no"></span></p>
                <div class="form-group">
                    <label for="diagnosa_kerja">Diagnosa Kerja:</label>
                    <input class="form-control" id="diagnosa_kerja" rows="1" placeholder="Masukkan diagnosa"/>
                </div>
                <div class="form-group">
                    <label for="jawaban">Tulis Jawaban:</label>
                    <textarea class="form-control" id="jawaban" rows="3" placeholder="Masukkan jawaban medis..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-simpan">Simpan Jawaban</button>
            </div>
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
    myFunction();
  });

  var myFunction = function(){
    //Initialize Select2 Elements
    $('.select2').select2()

    //Initialize Select2 Elements
    $('.select2bs4').select2({
      theme: 'bootstrap4'
    })

// 1. Saat tombol Jawab Konsul diklik
    $('.btn-jawab').on('click', function(e) {
        e.preventDefault();

        var noPermintaan = $(this).data('no');
        var diagnosa = $(this).data('diagnosa-jawaban');
        var jawaban = $(this).data('uraian-jawaban');
        
        $('#pop-no').text(noPermintaan);
        $('#pop-no-input').val(noPermintaan); // Simpan nomor untuk dikirim
        $('#diagnosa_kerja').val(diagnosa); // Reset isi text area sebelumnya
        $('#jawaban').val(jawaban);
        
        $('#modalJawabKonsul').modal('show');
    });

    // 2. Saat tombol Simpan Jawaban diklik
    $('#btn-simpan').on('click', function() {
        var noPermintaan = $('#pop-no-input').val();
        var isiJawaban = $('#jawaban').val();
        var diagnosaKerja = $('#diagnosa_kerja').val();

        if (isiJawaban.trim() === '') {
            alert('Jawaban tidak boleh kosong!');
            return;
        }
        if (diagnosaKerja.trim() === '') {
            alert('Diagnosa tidak boleh kosong!');
            return;
        }

        // Jalankan AJAX POST
        $.ajax({
            url: "{{route('konsul.simpan')}}",
            type: "POST",
            dataType: "json",
            data: {
                no_permintaan: noPermintaan,
                jawaban: isiJawaban,
                diagnosa: diagnosaKerja,
                _token: $('meta[name="csrf-token"]').attr('content') // CSRF Token Laravel
            },
            success: function(response) {
                if (response.success) {
                    // alert(response.message);
                    $('#modalJawabKonsul').modal('hide'); // Tutup modal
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
  }
</script>
</body>
</html>