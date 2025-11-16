<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DataVitamin extends CI_Model
{
    // Menampilkan semua data vitamin berdasarkan kode posyandu
 public function printVitamin($spesifik_kode) {
    $this->db->select('*');
    $this->db->from('data_vitamin');
    $this->db->where('kode_posyandu', $spesifik_kode);
    $query = $this->db->get();
    return $query->result_array();  // Pastikan data dikembalikan sebagai array
}


public function saveData($getNik, $getNama, $getTanggal)
{
    // Menyimpan data vitamin
    $data_vitamin = [
        'nik_anak'          => $getNik,
        'nama'              => $getNama,
        'tanggal_lahir'     => $getTanggal,
        'nama_vitamin'      => $this->input->post('nama_vitamin'),
        'dosis'             => $this->input->post('dosis'),
        'tanggal_pemberian' => $this->input->post('tanggal_pemberian')
    ];

    // Menyimpan data ke dalam tabel
    $this->db->insert('data_vitamin', $data_vitamin);
}

public function printVitaminId($id)
{
    // Mengambil data berdasarkan ID
    $this->db->select('*');
    $this->db->from('data_vitamin');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->result_array();
}

public function countVitamin($spesifik_kode)
{
    // Menghitung jumlah data vitamin untuk posyandu tertentu
    $this->db->from('data_vitamin');
    return $this->db->count_all_results();
}

    // Mengubah data vitamin berdasarkan ID
    public function ubahData($id)
    {
        $nik_anak = $this->input->post('nik_anak');
        $nama_vitamin = $this->input->post('nama_vitamin');
        $dosis = $this->input->post('dosis');
        $tanggal_pemberian = $this->input->post('tanggal_pemberian');
        
        $data_vitamin = [
            'nik_anak' => $nik_anak,
            'nama_vitamin' => $nama_vitamin,
            'dosis' => $dosis,
            'tanggal_pemberian' => $tanggal_pemberian
        ];
        
        $this->db->where('id', $id);
        $this->db->update('data_vitamin', $data_vitamin);
    }

    // Menghapus data vitamin berdasarkan ID
    public function hapusData($id)
    {
        $this->db->delete('data_vitamin', ['id' => $id]);
    }
}
?>
