<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 */
class Admin_Model extends CI_Model
{
    protected $table = 'admins';

    public function get_by_email($email)
    {
        $cleanEmail = strtolower(trim((string) $email));
        $row = $this->db
            ->where('LOWER(email) = ' . $this->db->escape($cleanEmail), NULL, FALSE)
            ->limit(1)
            ->get($this->table)
            ->row_array();

        return is_array($row) ? $row : null;
    }

    public function get_by_id($id)
    {
        $cleanId = (int) $id;
        $row = $this->db
            ->where('id', $cleanId)
            ->limit(1)
            ->get($this->table)
            ->row_array();

        return is_array($row) ? $row : null;
    }
}