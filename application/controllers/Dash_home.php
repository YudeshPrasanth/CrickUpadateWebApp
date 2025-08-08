<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dash_home extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('login_error', 'Without login you cannot access the dashboard');
            redirect('auth');
            return;
        }

        $email = $this->session->userdata('email');

        $page['controller'] = "Dash_home";
        $page['function'] = "index";
        $page['main_heading'] = "Dashboard_home";
        $page['sub_heading'] = "Dashboard_home";
        $page['dataval'] = "";
        $page['email'] = $email;

        $this->load->view('dash_layout/dash_header', $page);
        $this->load->view('user_dash/dash-home', $page);
        $this->load->view('dash_layout/dash_footer', $page);
    }

    public function logout()
    {
        if ($this->session->userdata('logged_in')) {
            $this->session->unset_userdata(['user_id', 'email', 'logged_in']);
            $this->session->sess_destroy();
            $this->session->set_flashdata('success', 'You have been logged out successfully.');
        } else {
            $this->session->set_flashdata('login_error', 'Without login you cannot access the page');
        }

        redirect('auth');
    }
}
