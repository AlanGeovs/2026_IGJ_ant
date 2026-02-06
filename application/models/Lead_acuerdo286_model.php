<?php defined('BASEPATH') or exit('No direct script access allowed');

class Lead_acuerdo286_model extends CI_Model
{

    private $table = 'leads_acuerdo286';

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
