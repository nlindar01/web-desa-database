<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
require_once ('dbwbsrv.php'); $conn = new Database(); $result = $conn->check_connection();
if ($result['ErrCode']==1) {echo json_encode($result);} else {$data = json_decode(file_get_contents("php://input"),false); 

/* Menu Management System */

// if ($data->fungsi == 'GetMenu') {
//   $result = $conn->execute_sp('menuGet', array('keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES), 
//             'upper'=>htmlspecialchars(trim($data->upper), ENT_QUOTES), 'status'=>htmlspecialchars(trim($data->status), ENT_QUOTES), 
//             'menu'=>htmlspecialchars(trim($data->menu), ENT_QUOTES), 'pengguna'=>htmlspecialchars(trim($data->pengguna), ENT_QUOTES), 
//             'password'=>htmlspecialchars(trim($data->password), ENT_QUOTES), 'lokasi'=>htmlspecialchars(trim($data->lokasi), ENT_QUOTES)));}


/* PRODUK HUKUM */
// GET Master Produk Hukum Jenis
if ($data->fungsi == 'GetProdukHukumJenis') {
  $result = $conn->execute_sp('produkHukumJenisGet', 
            array('keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES),
            'kondisi'=>htmlspecialchars(trim($data->kondisi), ENT_QUOTES)
  ));
}

if ($data->fungsi == 'SetProdukHukumJenis') {
  $result = $conn->execute_sp('produkHukumJenisSet', array(
    'idPHJenis' => htmlspecialchars(trim($data->kode), ENT_QUOTES),
    'namaPHJenis' => htmlspecialchars(trim($data->nama), ENT_QUOTES),
    'statusPHJenis' => htmlspecialchars(trim($data->statusPHJenis), ENT_QUOTES),
    'menu' => htmlspecialchars(trim($data->menu), ENT_QUOTES),
    'pengguna' => htmlspecialchars(trim($data->pengguna), ENT_QUOTES),
    'pass' => htmlspecialchars(trim($data->pass), ENT_QUOTES),
    'lokasi' => htmlspecialchars(trim($data->lokasi), ENT_QUOTES)
  ));
}

if ($data->fungsi == 'DeleteProdukHukumJenis') {
  $result = $conn->execute_sp('produkHukumJenisDelete', array(
    'idPHJenis' => htmlspecialchars(trim($data->idPHJenis), ENT_QUOTES)
  ));
}

// GET Produk Hukum
if ($data->fungsi == 'GetProdukHukum') {
  $result = $conn->execute_sp('produkHukumGet', 
            array('keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES),
                  'kondisi'=>htmlspecialchars(trim($data->kondisi), ENT_QUOTES)
  ));
}

// SET Produk Hukum
if ($data->fungsi == 'SetProdukHukum') {
  $result = $conn->execute_sp('produkHukumSet', array(
    'idPH' => htmlspecialchars(trim($data->idPH), ENT_QUOTES),
    'judulPH' => htmlspecialchars(trim($data->judulPH), ENT_QUOTES), 
    'jenisPH' => htmlspecialchars(trim($data->jenisPH), ENT_QUOTES),
    'nomorPH' => htmlspecialchars(trim($data->nomorPH), ENT_QUOTES), 
    'tahunPH' => htmlspecialchars(trim($data->tahunPH), ENT_QUOTES),
    'tentangPH' => htmlspecialchars(trim($data->tentangPH), ENT_QUOTES), 
    'periodePH' => htmlspecialchars(trim($data->periodePH), ENT_QUOTES), 
    'keteranganPH' => htmlspecialchars(trim($data->keteranganPH), ENT_QUOTES),
    'dokumenPH' => htmlspecialchars(trim($data->dokumenPH), ENT_QUOTES),
    'statusPH' => htmlspecialchars(trim($data->statusPH), ENT_QUOTES),
    'menu' => htmlspecialchars(trim($data->menu), ENT_QUOTES),
    'pengguna' => htmlspecialchars(trim($data->pengguna), ENT_QUOTES),
    'pass' => htmlspecialchars(trim($data->pass), ENT_QUOTES),
    'lokasi' => htmlspecialchars(trim($data->lokasi), ENT_QUOTES)
  ));
}

// DELETE Produk Hukum
if ($data->fungsi == 'DeleteProdukHukum') {
  $result = $conn->execute_sp('produkHukumDelete', array(
    'idPH' => htmlspecialchars(trim($data->idPH), ENT_QUOTES)
  ));
}

/* INFORMASI PUBLIK */

if ($data->fungsi == 'GetInformasiPublik') {
  $result = $conn->execute_sp('informasiPublikGet', 
            array('keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES)
  ));
}

if ($data->fungsi == 'SetInformasiPublik') {
  $result = $conn->execute_sp('informasiPublikSet', array(
  'idIP' => htmlspecialchars(trim($data->idIP), ENT_QUOTES),
  'judulIP' => htmlspecialchars(trim($data->judulIP), ENT_QUOTES), 
  'tahunIP' => htmlspecialchars(trim($data->tahunIP), ENT_QUOTES),
  'kategoriIP' => htmlspecialchars(trim($data->kategoriIP), ENT_QUOTES)
  ));
}

if ($data->fungsi == 'DeleteInformasiPublik') {
  $result = $conn->execute_sp('informasiPublikDelete', array(
    'idIP' => htmlspecialchars(trim($data->idIP), ENT_QUOTES)
  ));
}

// MASTER 
if ($data->fungsi == 'GetInformasiPublikKategori') {
  $result = $conn->execute_sp('informasiPublikKategoriGet', 
            array('keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES)
  ));
}

/* AGENDA KEGIATAN */

// GET Agenda Kegiatan
if ($data->fungsi == 'GetAgendaKegiatan') {
  $result = $conn->execute_sp('agendaKegiatanGet', array(
  'keyword'=>htmlspecialchars(trim($data->keyword), ENT_QUOTES),
  'kondisi'=>htmlspecialchars(trim($data->kondisi), ENT_QUOTES)
  ));
}

// SET Agenda Kegiatan
if ($data->fungsi == 'SetAgendaKegiatan') {
  $result = $conn->execute_sp('agendaKegiatanSet', array(
  'idAK' => htmlspecialchars(trim($data->idAK), ENT_QUOTES),
  'tglMulaiAK' => htmlspecialchars(trim($data->tglMulaiAK), ENT_QUOTES), 
  'tglSelesaiAK' => htmlspecialchars(trim($data->tglSelesaiAK), ENT_QUOTES), 
  'acaraAK' => htmlspecialchars(trim($data->acaraAK), ENT_QUOTES),
  'tempatAK' => htmlspecialchars(trim($data->tempatAK), ENT_QUOTES),
  'hadirinAK' => htmlspecialchars(trim($data->hadirinAK), ENT_QUOTES),
  'statusAK' => htmlspecialchars(trim($data->statusAK), ENT_QUOTES),
  'menu' => htmlspecialchars(trim($data->menu), ENT_QUOTES),
  'pengguna' => htmlspecialchars(trim($data->pengguna), ENT_QUOTES),
  'pass' => htmlspecialchars(trim($data->pass), ENT_QUOTES),
  'lokasi' => htmlspecialchars(trim($data->lokasi), ENT_QUOTES)
));
}

// DELETE Agenda Kegiatan
if ($data->fungsi == 'DeleteAgendaKegiatan') {
  $result = $conn->execute_sp('agendaKegiatanDelete', array(
    'idAK' => htmlspecialchars(trim($data->idAK), ENT_QUOTES)
  ));
}

echo json_encode($result);}
?>     