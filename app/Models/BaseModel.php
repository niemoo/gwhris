<?php
namespace App\Models;
use CodeIgniter\Model;

class BaseModel extends Model
{
    public function __construct()
    {
        parent::__construct();

        $activePT = session()->get('active_pt');

        if ($activePT) {
            $this->db = \Config\Database::connect($activePT);
        }
    }
}