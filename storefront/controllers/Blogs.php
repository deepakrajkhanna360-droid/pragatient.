<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Blogs extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language']);
        $this->load->model('blog_model');
        $this->data['settings'] = get_settings('system_settings', true);
        $this->data['web_settings'] = get_settings('web_settings', true);
        $this->data['username'] = $this->session->userdata('username');
    }

    private function render($page, $title_suffix = '')
    {
        $this->data['main_page'] = $page;
        $this->data['title'] = $title_suffix . ' | ' . (isset($this->data['web_settings']['site_title']) ? $this->data['web_settings']['site_title'] : 'Shop');
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function index()
    {
        $this->data['blogs'] = $this->blog_model->get_blogs(null, null, null, null);
        $this->render('blogs', 'Blogs');
    }
}
