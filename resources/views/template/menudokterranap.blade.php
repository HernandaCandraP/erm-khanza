@if(Session::get('nm_sps') == 'Obsgyn')
  <div class="col-sm-2 pt-2">
    <a href="{{ route('formri-mediskebidanan', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/mediskebidanan') ? 'active' : '' }}">Medis Kebidanan & Kandungan</a>
  </div>
@else
  <div class="col-sm-2 pt-2">
    <a href="{{ route('formri-medisumum', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/medisumum') ? 'active' : '' }}">Awal Medis</a>
  </div>
@endif
<div class="col-sm-2 pt-2">
  <a href="{{ route('formri-soap', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/soap') ? 'active' : '' }}">SOAP RI</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('formri-resume', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/resume') ? 'active' : '' }}">Resume</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('formri-konsulmedik', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/konsulmedik') ? 'active' : '' }}">Konsul Medik</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('ekgranap', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/ekg') ? 'active' : '' }}">EKG/CTG</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('ranap-persetujuan', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/persetujuan') ? 'active' : '' }}">Persetujuan</a>
</div>
@if(Session::get('username') == '0058' || Session::get('username') == '0092' || Session::get('username') == '0084')   
  <div class="col-sm-2 pt-2">
    <a href="{{ route('ranap-operasi', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/operasi') ? 'active' : '' }}">Laporan Operasi</a>
  </div>
@endif
@if(Session::get('username') == '0092')
  <div class="col-sm-2 pt-2">
    <a href="{{ route('ranap-slit-lamp', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/slit_lamp') ? 'active' : '' }}">Pemeriksaan Slit Lamp</a>
  </div>
  <div class="col-sm-2 pt-2">
    <a href="{{ route('ranap-oct', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/oct') ? 'active' : '' }}">Pemeriksaan OCT</a>
  </div>
@endif
@if(Session::get('username') == '0100')
  <div class="col-sm-2 pt-2">
    <a href="{{ route('ranap-usg', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/usg') ? 'active' : '' }}">USG</a>
  </div>
@endif
@if(Session::get('nm_sps') == '-')
  <div class="col-sm-2 pt-2">
    <a href="{{ route('edukasi', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/edukasi') ? 'active' : '' }}">Edukasi</a>
  </div>
@endif
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('formri-penanganandokter', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/penanganandokter') ? 'active' : '' }}">Penanganan Dokter</a>
</div> --}}
{{-- <div class="col-sm-2 pt-2">
  <a href="{{ route('formri-permintaanlab', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/permintaanlab') ? 'active' : '' }}">Permintaan Lab</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('formri-permintaanrad', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/permintaanrad') ? 'active' : '' }}">Permintaan Rad</a>
</div>
<div class="col-sm-2 pt-2">
  <a href="{{ route('formri-resep', ['no_rawat' => $no_rawat]) }}" class="btn btn-sm btn-block btn-outline-info {{ Request::is('menu-ranap/resep') ? 'active' : '' }}">Resep Dokter</a>
</div> --}}
