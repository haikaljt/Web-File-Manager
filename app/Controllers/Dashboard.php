<?php

namespace App\Controllers;

use App\Libraries\Fungsi;
use App\Models\Mod_file;

class Dashboard extends BaseController
{
    protected $Mod_file;
    protected $Fungsi;
    public function __construct()
    {
        $this->Mod_file = new Mod_file();
        $this->Fungsi = new Fungsi();
        helper(['form', 'my_helper']);
    }

    private function _cek_status()
    {
        $logged_in = session()->get('logged_in');
        return $this->Fungsi->ValidasiLogin($logged_in);
    }

    public function index()
    {
        // Jika _cek_status mengembalikan redirect, kita lanjutkan dengan redirect tersebut
        if ($this->_cek_status() instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $this->_cek_status();
        }

        $data['judul'] = 'All Files';

        $data['kategori'] = $this->db->query("SELECT category FROM tbl_file group by category")->getResult();
        $data['type_file'] = $this->db->query("SELECT type_file FROM tbl_file group by type_file")->getResult();
        $data['periode'] = $this->db->query("SELECT periode FROM tbl_file group by periode")->getResult();
        $data['owner'] =  $this->db->query("SELECT b.nama as nama_owner FROM tbl_file a LEFT JOIN tbl_user b ON a.user_created=b.id_user group by b.nama")->getResult();

        $data['modal_filter'] = show_my_modal('dashboard/modal_filter', $data);
        $data['modal_file'] = show_my_modal('dashboard/modal_file', $data);
        $data['js'] = view('dashboard/home-js', $data);
        return view('dashboard/home', $data);
    }

    public function file_ajax_list()
    {
        $id_parent = $this->request->getVar('id_parent');
        $nama = $this->request->getVar('nama');
        $filter_category = $this->request->getVar('filter_category');
        $filter_type_file = $this->request->getVar('filter_type_file');
        $filter_periode = $this->request->getVar('filter_periode');
        $filter_user_created = $this->request->getVar('filter_user_created');

        $param_category = null;
        if ($filter_category) {
            $param_category = "AND a.category='" . $filter_category . "'";
        }
        $param_type_file = null;
        if ($filter_type_file) {
            $param_type_file = "AND a.type_file='" . $filter_type_file . "'";
        }
        $param_periode = null;
        if ($filter_periode) {
            $param_periode = "AND date(a.created_at)='" . date("Y-m-d", strtotime($filter_periode)) . "'";
        }
        $param_user_created = null;
        if ($filter_user_created) {
            $param_user_created = "AND b.nama='" . $filter_user_created . "'";
        }

        $param_nama = null;
        if ($nama) {
            $param_nama = "AND a.nama like '%" . $nama . "%'";
        }

        ini_set('memory_limit', '512M');
        set_time_limit(3600);

        $str_query = "SELECT a.*,a.updated_at as last_modified, b.nama as created_by FROM tbl_file a LEFT JOIN tbl_user b ON a.user_created=b.id_user  WHERE a.nama != 'NULL'  " . $param_category . " " . $param_type_file . " " . $param_periode . " " . $param_user_created . " " . $param_nama . " " . ($_POST['search']['value'] != "" ? "AND a.nama like '%" . $_POST['search']['value'] . "%'" : "");

        $count = $this->db->query($str_query);
        $query = $this->db->query($str_query . " ORDER BY " . ($_POST['draw'] == "1" ? " id DESC" : " id DESC") . " LIMIT " . $_POST['length'] . " OFFSET " . $_POST['start']);

        $data = array();
        $no = $_POST['start'];
        foreach ($query->getResult() as $tampil) {
            $no++;
            $row = array();
            $row[] = $tampil->nama;
            $row[] = $tampil->keterangan;
            $row[] = $tampil->category;
            $row[] = $tampil->periode;
            $row[] = $tampil->divisi;
            $row[] = $tampil->departemen;
            $row[] = $tampil->created_by;
            $row[] = $tampil->id;
            $row[] = $tampil->type_file;
            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsFiltered" => $count->getNumRows(),
            "recordsTotal" => $count->getNumRows(),
            "data" => $data
        );

        //output to json format
        echo json_encode($output);
    }

    public function convert_filesize($bytes, $decimals = 2)
    {
        $size = array(' B', ' kB', ' MB', ' GB', ' TB', ' PB', ' EB', ' ZB', ' YB');
        $factor = floor((strlen($bytes) - 1) / 3);
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) . @$size[$factor];
    }

    public function edit($id)
    {
        $data = $this->Mod_file->getById($id);
        echo json_encode($data);
    }

    public function get_data_file()
    {
        $id_parent = $this->request->getVar('id_parent');
        $nama = $this->request->getVar('nama');
        $filter_category = $this->request->getVar('filter_category');
        $filter_type_file = $this->request->getVar('filter_type_file');
        $filter_periode = $this->request->getVar('filter_periode');
        $filter_user_created = $this->request->getVar('filter_user_created');

        $param_category = null;
        if ($filter_category) {
            $param_category = 'AND a.category="' . $filter_category . '"';
        }
        $param_type_file = null;
        if ($filter_type_file) {
            $param_type_file = 'AND a.type_file="' . $filter_type_file . '"';
        }
        $param_periode = null;
        if ($filter_periode) {
            $param_periode = 'AND date(a.created_at)="' . date('Y-m-d', strtotime($filter_periode)) . '"';
        }
        $param_user_created = null;
        if ($filter_user_created) {
            $param_user_created = 'AND b.nama="' . $filter_user_created . '"';
        }
        $param_nama = null;
        if ($nama) {
            $param_nama = 'AND a.nama like "%' . $nama . '%"';
        }


        $data = $this->db->query('SELECT a.*,b.nama as nama_created FROM tbl_file a JOIN tbl_user b ON a.user_created=b.id_user WHERE a.nama != "NULL" ' . $param_category . ' ' . $param_type_file . ' ' . $param_periode . ' ' . $param_user_created . ' ' . $param_nama . ' ORDER BY id DESC')->getResult();
        $response = array(
            "status" => 'sukses',
            "data" => $data
        );

        echo json_encode($response);
    }

    public function get_data_file_byType()
    {
        $nama = $this->request->getVar('nama');
        $id_parent = $this->request->getVar('id_parent');
        $data = $this->Mod_file->getFile($id_parent, 'file', $nama);

        $response = array(
            "status" => 'sukses',
            "data" => $data
        );

        echo json_encode($response);
    }

    public function save()
    {
        $builder = $this->db->table('tbl_file');
        $method = $this->request->getVar('method');
        $id = $this->request->getVar('id');
        $id_parent = $this->request->getVar('id_parent');
        $file = $this->request->getFile('file');

        $rules = [
            'nama' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Nama tidak boleh kosong.',
                ],
            ],
            'keterangan' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Keterangan tidak boleh kosong.',
                ],
            ],
            'category' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kategori tidak boleh kosong.',
                ],
            ],
            'periode' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Periode tidak boleh kosong.',
                ],
            ],

            'divisi' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Divisi tidak boleh kosong.',
                ],
            ],

            'departemen' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Departemen tidak boleh kosong.',
                ],
            ],

        ];

        if ($method === 'add') {
            $rules['file'] = [
                'rules'  => 'uploaded[file]',
                'errors' => [
                    'uploaded' => 'File tidak boleh kosong.',
                ]
            ];
        }


        if (!$this->validate($rules)) {
            $data = [
                'status'    => false,
                'errors'    => [
                    'nama' => $this->validator->getError('nama'),
                    'keterangan' => $this->validator->getError('keterangan'),
                    'category'  => $this->request->getVar('category'),
                    'periode' => $this->validator->getError('periode'),
                    'divisi' => $this->validator->getError('divisi'),
                    'departemen' => $this->validator->getError('departemen'),
                    'validasi_file' => $this->validator->getError('file'),
                ]
            ];
            echo json_encode($data);
        } else {
            $save  = array(
                'nama' => $this->request->getVar('nama'),
                'keterangan'  => $this->request->getVar('keterangan'),
                'category'  => $this->request->getVar('category'),
                'periode' => $this->request->getVar('periode'),
                'divisi' => $this->request->getVar('divisi'),
                'departemen' => $this->request->getVar('departemen'),
            );

            $get = $builder->where(['id' => $id])->get()->getRow();
            $dir = str_replace("\\", "/", FCPATH . 'uploads/file');
            if (!empty($_FILES['file']['name'])) {
                if ($file->isValid() && !$file->hasMoved()) {

                    $newName = $file->getRandomName();
                    $file->move($dir, $newName, true);

                    $save['file'] = $newName;
                    $save['size_file_kb'] = $file->getSize();
                    $save['type_file'] = $file->getClientExtension();

                    if ($method === 'edit') {
                        if ($get->file != null) {
                            //hapus file yg ada diserver
                            unlink($dir . '/' . $get->file);
                        }
                    }
                }
            }

            date_default_timezone_set('Asia/Jakarta');

            if ($method === 'add') {
                $save['user_created'] = session()->get('id_user');
                $save['updated_at'] = date('Y-m-d H:i:s');
                $action = $builder->insert($save);
            } else {
                $save['updated_at'] = date('Y-m-d H:i:s');
                $action = $builder->update($save, ['id' => $id]);
            }
            if ($action) {
                echo json_encode(['status' => TRUE]);
            } else {
                echo json_encode(['status' => FALSE]);
            }
        }
    }
    public function delete()
    {
        $id = $this->request->getVar('id');
        $builder = $this->db->table('tbl_file');
        $get = $builder->getWhere(['id' => $id])->getRow();
        $dir = str_replace("\\", "/", FCPATH . 'uploads/file');

        if ($get->file != null) {
            //hapus gambar yg ada diserver
            unlink($dir . '/' . $get->file);
        }

        $action = $builder->delete(['id' => $id]);
        if ($action) {
            echo json_encode(['status' => TRUE]);
        } else {
            echo json_encode(['status' => FALSE]);
        }
    }
    public function filter()
    {
        $model = new Mod_file();

        // Ambil data dari form
        $category = $this->request->getPost('filter_category');
        $type_file = $this->request->getPost('type_file');
        $periode = $this->request->getPost('periode');
        $owner = $this->request->getPost('user_created');

        // Ambil data berdasarkan filter
        $data = $model->getFilteredData($category, $type_file, $periode, $owner);

        // Kirim data sebagai JSON
        return $this->response->setJSON([
            'success' => true,
            'data'    => $data
        ]);
    }
}
