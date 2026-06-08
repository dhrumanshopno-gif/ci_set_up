<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['session', 'form_validation']);
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER - GET
    |--------------------------------------------------------------------------
    */
    public function register()
    {
        // Already logged in → redirect
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        $this->load->view('auth/register');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER - POST
    |--------------------------------------------------------------------------
    */
    public function register_post()
    {
        header('Content-Type: application/json');

        $this->form_validation->set_rules('name',     'Name',     'required|trim|min_length[2]');
        $this->form_validation->set_rules('email',    'Email',    'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'errors' => [
                    'name'     => strip_tags(form_error('name')),
                    'email'    => strip_tags(form_error('email')),
                    'password' => strip_tags(form_error('password')),
                ]
            ]);
            return;
        }

        $email = $this->input->post('email');

        // ✅ Email already exists check
        $existing = $this->db->get_where('users', ['email' => $email])->row();
        if ($existing) {
            echo json_encode([
                'status' => 'error',
                'errors' => ['email' => 'This email is already registered.']
            ]);
            return;
        }

        // ✅ Insert user
        $this->db->insert('users', [
            'name'     => $this->input->post('name'),
            'email'    => $email,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
        ]);

        echo json_encode([
            'status'  => 'success',
            'message' => 'Account created successfully! Please login.',
            'redirect'=> base_url('auth/login')
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN - GET
    |--------------------------------------------------------------------------
    */
    public function login()
    {
        // Already logged in → redirect
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN - POST
    |--------------------------------------------------------------------------
    */
    public function login_post()
    {
        header('Content-Type: application/json');

        $this->form_validation->set_rules('email',    'Email',    'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => 'error',
                'errors' => [
                    'email'    => strip_tags(form_error('email')),
                    'password' => strip_tags(form_error('password')),
                ]
            ]);
            return;
        }

        $email    = $this->input->post('email');
        $password = $this->input->post('password');

        // ✅ Find user
        $user = $this->db->get_where('users', ['email' => $email])->row();

        if (!$user || !password_verify($password, $user->password)) {
            echo json_encode([
                'status' => 'error',
                'errors' => ['email' => 'Invalid email or password.']
            ]);
            return;
        }

        // ✅ Set session
        $this->session->set_userdata([
            'user_id'   => $user->id,
            'user_name' => $user->name,
            'user_email'=> $user->email,
            'logged_in' => TRUE,
        ]);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'Login successful!',
            'redirect' => base_url('dashboard')
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}