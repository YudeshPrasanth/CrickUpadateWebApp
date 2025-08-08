<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Landing extends CI_Controller
{

    public function index()
    {
        $page['controller'] = "landing";
        $page['function'] = "index";
        $page['main_heading'] = "cricket_home";
        $page['sub_heading'] = "cricket_home";
        $page['dataval'] = "";

        $this->load->view('layout/common_header', $page);
        $this->load->view('layout/common_nav', $page);
        $this->load->view('Frontend/home', $page);
        $this->load->view('layout/common_footer', $page);
        $this->load->view('layout/common_foot_link', $page);
    }


        public function teams()
    {
        $page['controller'] = "landing";
        $page['function'] = "teams";
        $page['main_heading'] = "teams";
        $page['sub_heading'] = "teams";
        $page['dataval'] = "";

        $this->load->view('layout/common_header', $page);
        $this->load->view('layout/common_nav', $page);
        $this->load->view('Frontend/teams', $page);
        $this->load->view('layout/common_footer', $page);
        $this->load->view('layout/common_foot_link', $page);
    }


}
