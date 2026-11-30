<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_account extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper', 'text']);
        $this->load->model(['address_model', 'order_model']);
        if (!$this->ion_auth->logged_in()) { redirect('login'); }
        $this->data['user'] = $this->ion_auth->user()->row();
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
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function index() { $this->profile(); }

    public function profile()
    {
        $this->render('profile', 'My Profile');
    }

    public function update_profile()
    {
        $update = [
            'username' => $this->input->post('username', true),
            'email' => $this->input->post('email', true),
        ];
        update_details($update, ['id' => $this->data['user']->id], 'users');
        $this->session->set_flashdata('message', 'Profile updated');
        redirect('my-account/profile');
    }

    public function orders()
    {
        $orders = fetch_details('orders', ['user_id' => $this->data['user']->id]);
        usort($orders, function ($a, $b) { return $b['id'] <=> $a['id']; });
        foreach ($orders as &$o) {
            $items = fetch_details('order_items', ['order_id' => $o['id']]);
            $o['item_count'] = count($items);
            $o['active_status'] = $o['active_status'] ?? 'received';
        }
        $this->data['orders'] = $orders;
        $this->render('orders', 'My Orders');
    }

    public function order_details($id = null)
    {
        $order = fetch_details('orders', ['id' => $id, 'user_id' => $this->data['user']->id]);
        if (empty($order)) { show_404(); }
        $this->data['order'] = $order[0];
        $items = fetch_details('order_items', ['order_id' => $id]);
        foreach ($items as &$it) {
            $v = fetch_details('product_variants', ['id' => $it['product_variant_id']]);
            if (!empty($v)) {
                $p = fetch_details('products', ['id' => $v[0]['product_id']]);
                $it['product_name'] = $p[0]['name'] ?? '';
                $it['product_slug'] = $p[0]['slug'] ?? '';
                $it['product_image'] = (!empty($p[0]['image'])) ? base_url($p[0]['image']) : '';
            }
        }
        $this->data['items'] = $items;
        $this->render('order-details', 'Order #' . $id);
    }

    public function notifications()
    {
        $this->data['notifications'] = fetch_details('system_notification', [], '*', [], 20, 0, 'id', 'DESC');
        $this->render('notifications', 'Notifications');
    }

    public function favorites()
    {
        $this->data['favorites'] = get_favorites($this->data['user']->id);
        $this->render('favorites', 'My Favorites');
    }

    public function wallet()
    {
        $this->data['balance'] = $this->data['user']->balance ?? 0;
        $this->data['transactions'] = fetch_details('transactions', ['user_id' => $this->data['user']->id, 'transaction_type' => 'wallet'], '*', [], 20, 0, 'id', 'DESC');
        $this->render('wallet', 'My Wallet');
    }

    public function transactions()
    {
        $this->data['transactions'] = fetch_details('transactions', ['user_id' => $this->data['user']->id], '*', [], 30, 0, 'id', 'DESC');
        $this->render('transactions', 'Transactions');
    }

    public function addresses()
    {
        $this->data['addresses'] = $this->address_model->get_address($this->data['user']->id);
        $this->render('addresses', 'My Addresses');
    }

    public function add_address()
    {
        $data = [
            'user_id' => $this->data['user']->id,
            'type' => $this->input->post('type', true) ?: 'Home',
            'name' => $this->input->post('name', true),
            'country_code' => '+91',
            'mobile' => $this->input->post('mobile', true),
            'address' => $this->input->post('address', true),
            'landmark' => $this->input->post('landmark', true),
            'city_name' => $this->input->post('city', true),
            'pincode' => $this->input->post('pincode', true),
            'state' => $this->input->post('state', true),
            'country' => 'India',
            'is_default' => $this->input->post('is_default', true) ?: 0,
        ];
        $this->address_model->set_address($data);
        redirect($this->input->post('back_to') ?: 'my-account/addresses');
    }

    public function delete_address($id = null)
    {
        $this->address_model->delete_address(['id' => $id, 'user_id' => $this->data['user']->id]);
        redirect('my-account/addresses');
    }

    public function set_default_address($id = null)
    {
        update_details(['is_default' => 0], ['user_id' => $this->data['user']->id], 'addresses');
        update_details(['is_default' => 1], ['id' => $id, 'user_id' => $this->data['user']->id], 'addresses');
        redirect('my-account/addresses');
    }
}
