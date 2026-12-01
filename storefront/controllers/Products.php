<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Products extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper', 'text']);
        $this->load->model(['category_model', 'cart_model']);
        $this->data['is_logged_in'] = ($this->ion_auth->logged_in()) ? 1 : 0;
        $this->data['user'] = ($this->ion_auth->logged_in()) ? $this->ion_auth->user()->row() : array();
        $this->data['settings'] = get_settings('system_settings', true);
        $this->data['web_settings'] = get_settings('web_settings', true);
        $this->data['username'] = $this->session->userdata('username');
        $this->data['csrfName'] = $this->security->get_csrf_token_name();
        $this->data['csrfHash'] = $this->security->get_csrf_hash();
    }

    private function render($page, $title_suffix = '')
    {
        $this->data['main_page'] = $page;
        $this->data['title'] = $title_suffix . ' | ' . (isset($this->data['web_settings']['site_title']) ? $this->data['web_settings']['site_title'] : 'Shop');
        $this->data['keywords'] = $title_suffix;
        $this->data['description'] = $title_suffix;
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function index()
    {
        $search = $this->input->get('search', true);
        $sort = $this->input->get('sort') ?: 'p.id';
        $order = ($this->input->get('order') == 'asc') ? 'ASC' : 'DESC';
        $limit = 12;
        $offset = (int) $this->input->get('page') ?: 0;
        $min_price = $this->input->get('min_price');
        $max_price = $this->input->get('max_price');

        $filters = array();
        if (!empty($search)) { $filters['search'] = $search; }
        if ($min_price != '') { $filters['min_price'] = $min_price; }
        if ($max_price != '') { $filters['max_price'] = $max_price; }

        $user_id = ($this->data['is_logged_in']) ? $this->data['user']->id : NULL;
        $products = fetch_product($user_id, $filters, null, null, $limit, $offset, $sort, $order);
        $this->data['products'] = isset($products['product']) ? $products['product'] : [];
        $this->data['total'] = isset($products['total']) ? $products['total'] : count($this->data['products']);
        $this->data['filters'] = $products['filters'] ?? [];
        $this->data['search'] = $search;
        $this->data['cur_sort'] = $sort;
        $this->data['cur_order'] = strtolower($order);
        $this->render('products', 'Products');
    }

    public function category($slug = '')
    {
        $slug = urldecode($slug);
        $cat = fetch_details('categories', ['slug' => $slug]);
        if (empty($cat)) { show_404(); }
        $cat = $cat[0];
        $sort = $this->input->get('sort') ?: 'p.id';
        $order = ($this->input->get('order') == 'asc') ? 'ASC' : 'DESC';
        $limit = 12;
        $offset = (int) $this->input->get('page') ?: 0;
        $search = $this->input->get('search', true);
        $filters = array();
        if (!empty($search)) { $filters['search'] = $search; }
        $user_id = ($this->data['is_logged_in']) ? $this->data['user']->id : NULL;
        $products = fetch_product($user_id, $filters, null, [$cat['id']], $limit, $offset, $sort, $order);
        $this->data['category'] = $cat;
        $this->data['products'] = isset($products['product']) ? $products['product'] : [];
        $this->data['total'] = isset($products['total']) ? $products['total'] : count($this->data['products']);
        $this->data['search'] = $search;
        $this->data['cur_sort'] = $sort;
        $this->data['cur_order'] = strtolower($order);
        $this->render('products', $cat['name']);
    }

    public function search()
    {
        $_GET['search'] = $this->input->get('q', true) ?: $this->input->get('search', true);
        $this->index();
    }

    public function details($slug = '')
    {
        $slug = urldecode($slug);
        $row = fetch_details('products', ['slug' => $slug]);
        if (empty($row)) { show_404(); }
        $pid = $row[0]['id'];
        $user_id = ($this->data['is_logged_in']) ? $this->data['user']->id : NULL;
        $products = fetch_product($user_id, null, null, null, 1, 0, null, null, false, null, null, 1);
        $product = null;
        if (isset($products['product']) && !empty($products['product'])) {
            foreach ($products['product'] as $p) { if ($p['id'] == $pid) { $product = $p; break; } }
        }
        if (empty($product)) {
            $all = fetch_product($user_id, null, [$pid], null, 1, 0);
            $product = isset($all['product'][0]) ? $all['product'][0] : null;
        }
        if (empty($product)) { show_404(); }
        $this->data['product'] = $product;
        $this->data['ratings'] = [];
        $rel = fetch_product($user_id, null, null, [$product['category_id']], 8, 0);
        $related = array();
        if (!empty($rel['product'])) {
            foreach ($rel['product'] as $rp) {
                if ($rp['id'] != $product['id']) { $related[] = $rp; }
            }
        }
        $this->data['related'] = $related;
        $this->render('product-details', $product['name']);
    }
}
