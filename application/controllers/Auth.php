<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {

        parent::__construct();
        $this->load->model('auth_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {

        $page['controller'] = "auth";
        $page['function'] = "index";
        $page['main_heading'] = "Auth_portal";
        $page['sub_heading'] = "Auth_portal";
        $page['dataval'] = "";
        $page['method'] = "login";
        $page['page_title'] = "login/register";
        $page['page_btn'] = "login";

        $this->load->view('layout/common_header', $page);
        $this->load->view('Frontend/auth', $page);
        $this->load->view('layout/common_foot_link', $page);
    }


    public function register()
    {
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email|is_unique[users_register.email]',
            ['is_unique' => 'This email is already registered.']
        );
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');

        if ($this->form_validation->run() == FALSE) {
            if ($this->input->is_ajax_request()) {
                echo json_encode([
                    'success' => false,
                    'errors' => $this->form_validation->error_array()
                ]);
                return;
            } else {
                $this->session->set_flashdata('error_reg', validation_errors());
                $this->index();
            }
        } else {
            $data = [
                'username' => trim($this->input->post('username')),
                'email' => trim($this->input->post('email')),
                'password' => password_hash(trim($this->input->post('password')), PASSWORD_BCRYPT),
            ];

            if ($this->auth_model->insert_user($data)) {
                if ($this->input->is_ajax_request()) {
                    echo json_encode(['success' => true]);
                } else {
                    $this->session->set_flashdata('success', 'Registration successful. Please login.');
                    redirect('auth');
                }
            } else {
                if ($this->input->is_ajax_request()) {
                    echo json_encode(['success' => false, 'message' => 'Registration failed. Try again.']);
                } else {
                    $this->session->set_flashdata('error_reg', 'Registration failed. Try again.');
                    redirect('auth');
                }
            }
        }
    }
    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['success' => false, 'message' => validation_errors()]);
            return;
        }

        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        $user_login = $this->auth_model->check_login($email, $password);

        if ($user_login) {
            $this->session->set_userdata([
                'user_id' => $user_login->id,
                'email' => $user_login->email,
                'logged_in' => true
            ]);

            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
    }


    public function logout()
    {
        // Only proceed if user is logged in
        if ($this->session->userdata('logged_in')) {
            $this->session->unset_userdata(['user_id', 'email', 'logged_in']);
            $this->session->sess_destroy();
            $this->session->set_flashdata('success', 'You have been logged out successfully.');
        } else {
            $this->session->set_flashdata('login_error', 'Without login you cannot access the page');
        }

        redirect('auth'); // Redirect to login page
    }
}
