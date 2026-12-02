<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 * @property Admin_Model $Admin_Model
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_Model');
    }

    public function login()
    {
        if ($this->session->userdata('is_admin_logged_in') === TRUE) {
            redirect('admin');
            return;
        }

        $this->load->view('auth/login');
    }

    public function proses_login()
    {
        if (strtoupper((string) $this->input->method()) !== 'POST') {
            redirect('login');
            return;
        }

        $email = strtolower(trim((string) $this->input->post('email', TRUE)));
        $password = (string) $this->input->post('password');

        if ($email === '' || $password === '') {
            $this->session->set_flashdata('error', 'Email dan password wajib diisi.');
            redirect('login');
            return;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email tidak valid.');
            redirect('login');
            return;
        }

        $admin = $this->Admin_Model->get_by_email($email);

        if (! is_array($admin) || ! isset($admin['password']) || ! password_verify($password, (string) $admin['password'])) {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('login');
            return;
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata([
            'is_admin_logged_in' => TRUE,
            'admin_id'           => (int) $admin['id'],
            'admin_name'         => (string) $admin['name'],
            'admin_email'        => (string) $admin['email'],
        ]);

        $this->session->set_flashdata('success', 'Selamat datang, ' . (string) $admin['name'] . '.');
        redirect('admin');
    }

    public function logout()
    {
        $this->session->unset_userdata([
            'is_admin_logged_in',
            'admin_id',
            'admin_name',
            'admin_email',
        ]);

        $this->session->set_flashdata('success', 'Anda telah keluar.');
        redirect('login');
    }
}