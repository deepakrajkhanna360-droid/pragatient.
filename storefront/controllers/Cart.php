<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cart extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper', 'text']);
        $this->load->model(['cart_model', 'order_model', 'address_model']);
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
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function index()
    {
        $this->data['cart'] = [];
        $this->data['cart_summary'] = [];
        if ($this->data['is_logged_in']) {
            $this->data['cart'] = $this->cart_model->get_user_cart($this->data['user']->id);
        }
        $this->render('cart', 'Shopping Cart');
    }

    public function manage()
    {
        if (!$this->data['is_logged_in']) {
            echo json_encode(['error' => true, 'message' => 'Please login to add items to cart']);
            return;
        }
        $variant_id = $this->input->post('product_variant_id', true);
        $qty = (int) $this->input->post('qty', true) ?: 1;
        if (empty($variant_id)) {
            echo json_encode(['error' => true, 'message' => 'Invalid product']);
            return;
        }
        $res = $this->cart_model->add_to_cart(
            ['product_variant_id' => $variant_id, 'qty' => $qty, 'user_id' => $this->data['user']->id],
            false
        );
        echo json_encode($res);
    }

    public function remove()
    {
        if (!$this->data['is_logged_in']) { redirect('cart'); }
        $variant_id = $this->input->post('product_variant_id', true) ?: $this->input->get('variant_id');
        if (!empty($variant_id)) {
            $this->cart_model->remove_from_cart(['product_variant_id' => $variant_id, 'user_id' => $this->data['user']->id]);
        }
        redirect('cart');
    }

    public function checkout()
    {
        if (!$this->data['is_logged_in']) { redirect('login'); }
        $this->data['cart'] = $this->cart_model->get_user_cart($this->data['user']->id);
        if (empty($this->data['cart'])) { redirect('cart'); }
        $this->data['addresses'] = $this->address_model->get_address($this->data['user']->id);
        $payment_settings = get_settings('payment_method', true);
        $this->data['payment_settings'] = is_array($payment_settings) ? $payment_settings : [];
        $total = 0;
        foreach ($this->data['cart'] as $c) { $total += $c['sub_total']; }
        $this->data['cart_total'] = $total;
        $this->render('checkout', 'Checkout');
    }

    public function validate_promo_code()
    {
        if (!$this->data['is_logged_in']) { echo json_encode(['error' => true, 'message' => 'Login required']); return; }
        $code = $this->input->post('promo_code', true);
        $total = $this->input->post('final_total', true);
        echo json_encode(validate_promo_code($code, $this->data['user']->id, $total));
    }

    public function place_order()
    {
        if (!$this->data['is_logged_in']) { redirect('login'); }
        $cart = $this->cart_model->get_user_cart($this->data['user']->id);
        if (empty($cart)) { redirect('cart'); }

        $variant_ids = array_column($cart, 'product_variant_id');
        $quantities = array_column($cart, 'qty');
        $total = 0; $tax_amount = 0;
        foreach ($cart as $c) { $total += $c['sub_total']; $tax_amount += $c['tax_amount'] * $c['qty']; }

        $settings = $this->data['settings'];
        $delivery_charge = isset($settings['shipping_default_delivery_charge']) ? (float) $settings['shipping_default_delivery_charge'] : 0;
        $promo_discount = 0;
        $promo_code = $this->input->post('promo_code', true);
        if (!empty($promo_code)) {
            $v = validate_promo_code($promo_code, $this->data['user']->id, $total);
            if (empty($v['error']) && isset($v['data'][0]['final_total'])) {
                $promo_discount = (float) $v['discounted_amount'];
            }
        }
        $final_total = $total + $delivery_charge - $promo_discount;

        $data = [
            'user_id' => $this->data['user']->id,
            'mobile' => $this->data['user']->mobile ?? '',
            'email' => $this->data['user']->email ?? '',
            'product_variant_id' => implode(',', $variant_ids),
            'quantity' => implode(',', $quantities),
            'total' => $total,
            'delivery_charge' => $delivery_charge,
            'tax_amount' => $tax_amount,
            'tax_percentage' => 0,
            'final_total' => $final_total,
            'promo_code' => $promo_code ?: '',
            'promo_discount' => $promo_discount,
            'payment_method' => $this->input->post('payment_method', true) ?: 'COD',
            'address_id' => $this->input->post('address_id', true),
            'delivery_date' => $this->input->post('delivery_date', true) ?: date('Y-m-d'),
            'delivery_time' => $this->input->post('delivery_time', true) ?: 'Any Time',
            'order_note' => $this->input->post('order_note', true) ?: '',
            'is_wallet_used' => 0,
            'wallet_balance_used' => 0,
            'active_status' => 'received',
        ];

        $res = $this->order_model->place_order($data);
        if (isset($res['error']) && $res['error'] == true) {
            $this->session->set_flashdata('order_error', isset($res['message']) ? $res['message'] : 'Could not place order');
            redirect('cart/checkout');
        }
        foreach ($cart as $c) {
            $this->cart_model->remove_from_cart(['product_variant_id' => $c['product_variant_id'], 'user_id' => $this->data['user']->id]);
        }
        $this->session->set_flashdata('order_success', 'Order placed successfully!');
        redirect('payment/success');
    }
}
