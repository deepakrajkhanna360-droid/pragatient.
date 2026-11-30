<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language']);
        $this->data['is_logged_in'] = ($this->ion_auth->logged_in()) ? 1 : 0;
        $this->data['settings'] = get_settings('system_settings', true);
        $this->data['web_settings'] = get_settings('web_settings', true);
        $this->data['username'] = $this->session->userdata('username');
        $this->data['csrfName'] = $this->security->get_csrf_token_name();
        $this->data['csrfHash'] = $this->security->get_csrf_hash();
    }

    public function index()
    {
        if ($this->data['is_logged_in']) { redirect('my-account'); }
        $this->data['main_page'] = 'login';
        $this->data['title'] = 'Login';
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function register_page()
    {
        if ($this->data['is_logged_in']) { redirect('my-account'); }
        $this->data['main_page'] = 'register';
        $this->data['title'] = 'Create Account';
        $this->load->view('front-end/' . THEME . '/template', $this->data);
    }

    public function login_check()
    {
        $identity = $this->input->post('identity', true);
        $password = $this->input->post('password', true);
        if (empty($identity) || empty($password)) {
            echo json_encode(['error' => true, 'message' => 'Mobile/email and password are required']);
            return;
        }
        // route identity to the right column (same pattern as Home::login)
        if (preg_match('/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i', $identity)) {
            $this->ion_auth_model->identity_column = 'email';
        } else {
            $this->ion_auth_model->identity_column = 'mobile';
        }
        if ($this->ion_auth->login($identity, $password, false, 'phone')) {
            $u = $this->ion_auth->user()->row();
            $this->session->set_userdata('username', $u->username ?? '');
            echo json_encode(['error' => false, 'message' => 'Logged in successfully', 'redirect' => base_url('my-account')]);
        } else {
            echo json_encode(['error' => true, 'message' => strip_tags($this->ion_auth->errors()) ?: 'Invalid credentials']);
        }
    }

    public function register()
    {
        $name = $this->input->post('name', true);
        $email = strtolower($this->input->post('email', true));
        $mobile = $this->input->post('mobile', true);
        $password = $this->input->post('password', true);
        if (empty($name) || empty($email) || empty($mobile) || empty($password)) {
            echo json_encode(['error' => true, 'message' => 'All fields are required']);
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['error' => true, 'message' => 'Invalid email address']);
            return;
        }
        if (!is_exist(['mobile' => $mobile], 'users') == false || fetch_details('users', ['mobile' => $mobile])) {
            echo json_encode(['error' => true, 'message' => 'Mobile number already registered']);
            return;
        }
        $identity_column = $this->config->item('identity', 'ion_auth');
        $identity = ($identity_column == 'mobile') ? $mobile : $email;
        $referral = substr(str_shuffle(str_repeat("AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSsTtUuVvWwXxYyZz1234567890", 8)), 0, 8);
        $additional_data = [
            'username' => $name,
            'mobile' => $mobile,
            'country_code' => '91',
            'referral_code' => $referral,
            'active' => 1,
            'type' => 'phone',
        ];
        $res = $this->ion_auth->register($identity, $password, $email, $additional_data, ['2']);
        if ($res) {
            update_details(['active' => 1], [$identity_column => $identity], 'users');
            echo json_encode(['error' => false, 'message' => 'Account created. Please login.', 'redirect' => base_url('login')]);
        } else {
            echo json_encode(['error' => true, 'message' => strip_tags($this->ion_auth->errors()) ?: 'Registration failed']);
        }
    }

    public function logout()
    {
        $this->ion_auth->logout();
        $this->session->unset_userdata('username');
        redirect(base_url());
    }
}
