<?php

namespace App\Controllers;

use Config\Database;

class Toko extends BaseController
{
    public function index(): string
    {
        $db = Database::connect();
        $store = $db->table('toko')->orderBy('id_toko', 'ASC')->get(1)->getRowArray();
        if (! $store) {
            $store = ['id_toko' => 'TOKO001', 'nama_toko' => 'MR.DIY Entrop', 'alamat_toko' => 'Jalan Kelapa Dua, Entrop, Jayapura'];
        }
        return $this->page('toko/index', [
            'title' => 'Profil Toko | WEB KASIR MR.DIY',
            'store' => $store,
        ]);
    }

    public function update()
    {
        if (! $this->validate(['nama_toko' => 'required|min_length[3]|max_length[100]', 'alamat_toko' => 'required|min_length[8]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $db = Database::connect();
        $store = $db->table('toko')->orderBy('id_toko', 'ASC')->get(1)->getRowArray();
        $data = ['nama_toko' => trim((string) $this->request->getPost('nama_toko')), 'alamat_toko' => trim((string) $this->request->getPost('alamat_toko')), 'updated_at' => date('Y-m-d H:i:s')];
        if ($store) {
            $db->table('toko')->where('id_toko', $store['id_toko'])->update($data);
        } else {
            $db->table('toko')->insert(array_merge(['id_toko' => 'TOKO001', 'created_at' => date('Y-m-d H:i:s')], $data));
        }
        return redirect()->to(site_url('toko'))->with('success', 'Profil toko berhasil diperbarui.');
    }
}
