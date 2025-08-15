<?php

namespace App\Models;

use CodeIgniter\Database\ConnectionInterface;
use CodeIgniter\Model;

class Mod_file extends Model
{
    public function cekUsername($username)
    {
        $query = $this->db->table('tbl_user')
            ->where('username', $username)
            ->get();
        return $query;
    }

    public function cekFile($nama)
    {
        $query = $this->db->table('tbl_file')
            ->where('nama', $nama)
            ->get();
        return $query;
    }

    public function getById($id)
    {
        $query = $this->db->table('tbl_file')
            ->where('id', $id)
            ->get()->getRow();
        return $query;
    }

    public function getByIdParent($filter_category = null, $filter_periode = null, $filter_user_created = null)
    {

        $query = $this->db->table('tbl_file a');
        $query->select('a.*,b.nama as nama_created');
        $query->join('tbl_user b ', 'a.user_created=b.id_user');
        $query->orderBy('id', 'desc');
        $query->get()->getResult();

        return $query;
    }

    public function getFilteredData($category, $periode, $type_file, $owner)
    {
        $builder = $this->builder();

        if (!empty($category)) {
            $builder->where('category', $category);
        }

        if (!empty($periode)) {
            $builder->where('periode', $periode);
        }
        
        if (!empty($type_file)) {
            $builder->where('type_file', $type_file);
        }

        if (!empty($owner)) {
            $builder->where('owner', $owner);
        }

        return $builder->get()->getResultArray();
    }

    public function getFile($id_parent = null, $type = null, $type_file = null, $nama = null)
    {
        if ($id_parent) {
            if ($nama) {
                $query = $this->db->table('tbl_file a')
                    ->select('a.*,b.nama as nama_created')
                    ->join('tbl_user b ', 'a.user_created=b.id_user')
                    ->where('a.id_parent', $id_parent)
                    ->where('a.type', $type)
                    ->like('a.nama', $nama)
                    ->where('a.type_file', $type_file)
                    ->get()->getResult();
            } else {
                $query = $this->db->table('tbl_file a')
                    ->select('a.*,b.nama as nama_created')
                    ->join('tbl_user b ', 'a.user_created=b.id_user')
                    ->where('a.id_parent', $id_parent)
                    ->where('a.type', $type)
                    ->where('a.type_file', $type_file)
                    ->get()->getResult();
            }
        } else {
            if ($nama) {
                $query = $this->db->table('tbl_file a')
                    ->select('a.*,b.nama as nama_created')
                    ->join('tbl_user b ', 'a.user_created=b.id_user')
                    ->where('a.type', $type)
                    ->like('a.nama', $nama)
                    ->where('a.type_file', $type_file)
                    ->get()->getResult();
            } else {
                $query = $this->db->table('tbl_file a')
                    ->select('a.*,b.nama as nama_created')
                    ->join('tbl_user b ', 'a.user_created=b.id_user')
                    ->where('a.type', $type)
                    ->where('a.type_file', $type_file)
                    ->get()->getResult();
            }
        }
        return $query;
    }
}
