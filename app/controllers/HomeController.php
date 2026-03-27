<?php

class HomeController extends Controller {

    public function index() {
        $this->lists();
    }

    public function lists()
    {
        // Reset session
        Session::removeSession('form_data');
        Session::removeSession('current_step');
        Session::removeSession('max_step');
        Session::removeSession('csrf_token');

        // Load model
        $stepModel = $this->model('StepModel');

        // Lấy dữ liệu từ DB
        $orders = $stepModel->getAll();

        // Flash message
        $msg = Session::getFlashSession('msg');

        // Truyền sang view
        $data = [
            'orders' => $orders,
            'msg' => $msg
        ];

        $this->view('lists', $data);
    }

}
