<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Admin_Model $Admin_Model
 */
class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_Model');

        if ($this->session->userdata('is_admin_logged_in') !== TRUE) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
            redirect('login');
            exit;
        }
    }

    public function index()
    {
        $adminId = (int) $this->session->userdata('admin_id');
        $adminData = $adminId > 0 ? $this->Admin_Model->get_by_id($adminId) : null;

        $data = [
            'admin_id'    => $adminId,
            'admin_name'  => is_array($adminData) && isset($adminData['name'])
                ? (string) $adminData['name']
                : (string) $this->session->userdata('admin_name'),
            'admin_email' => is_array($adminData) && isset($adminData['email'])
                ? (string) $adminData['email']
                : (string) $this->session->userdata('admin_email'),
        ];

        $this->load->view('admin/dashboard', $data);
    }
}