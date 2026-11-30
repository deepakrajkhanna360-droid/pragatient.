<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sellers extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'text']);
        $this->data['is_logged_in'] = ($this->ion_auth->logged_in()) ? 1 : 0;
        $this->data['user'] = ($this->ion_auth->logged_in()) ? $this->ion_auth->user()->row() : array();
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
        $this->data['sellers'] = fetch_details('seller_data', ['status' => '1']);
        $this->render('sellers', 'Sellers');
    }

    public function details($id = null)
    {
        $seller = fetch_details('seller_data', ['user_id' => $id, 'status' => '1']);
        if (empty($seller)) { show_404(); }
        $this->data['seller'] = $seller[0];
        $products = fetch_product(($this->data['is_logged_in'] ? $this->data['user']->id : NULL), null, null, null, 12, 0, null, null, false, null, $id);
        $this->data['products'] = isset($products['product']) ? $products['product'] : [];
        $this->render('seller-details', $seller[0]['store_name']);
    }
}
