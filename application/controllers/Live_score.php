<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Live_score extends CI_Controller
{

    public function __construct()
    {

        parent::__construct();
        $this->load->helper('url');
    }

    public function index()
    {

        $page['controller'] = "Live_score";
        $page['function'] = "index";
        $page['main_heading'] = "live-score";
        $page['sub_heading'] = "live-score";
        $page['dataval'] = "";

        $this->load->view('layout/common_header', $page);
        $this->load->view('layout/common_nav', $page);
        $this->load->view('Frontend/match/live-score', $page);
        $this->load->view('layout/common_footer', $page);
        $this->load->view('layout/common_foot_link', $page);
    }

    public function upcoming()
    {

        $page['controller'] = "Live_score";
        $page['function'] = "upcoming";
        $page['main_heading'] = "upcoming match";
        $page['sub_heading'] = "upcoming match";
        $page['dataval'] = "";

        $this->load->view('layout/common_header', $page);
        $this->load->view('layout/common_nav', $page);
        $this->load->view('Frontend/match/upcoming', $page);
        $this->load->view('layout/common_footer', $page);
        $this->load->view('layout/common_foot_link', $page);
    }


    public function tournment()
    {

        $page['controller'] = "Live_score";
        $page['function'] = "tournment";
        $page['main_heading'] = "tournment match";
        $page['sub_heading'] = "tournment match";
        $page['dataval'] = "";

        $this->load->view('layout/common_header', $page);
        $this->load->view('layout/common_nav', $page);
        $this->load->view('Frontend/match/tournment', $page);
        $this->load->view('layout/common_footer', $page);
        $this->load->view('layout/common_foot_link', $page);
    }
}
