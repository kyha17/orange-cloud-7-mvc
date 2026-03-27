<?php

class StepController extends Controller
{
    public function add($step = 1)
    {
        $step = $this->normalizeStep($step);

        if (!Session::getSession('form_data')) {
            Session::setSession('current_step', 1);
            Session::setSession('max_step', 1);
            Session::setSession('form_data', []);
        }

        $formData = Session::getSession('form_data') ?? [];

        if (isPost()) {
            verifyCSRF();
            $currentStep = $this->normalizeStep($_POST['current_step'] ?? 1);
            $this->handleAddSubmit($currentStep, $formData);
            return;
        }

        $maxStep = (int) (Session::getSession('max_step') ?? 1);
        if ($step > $maxStep) {
            $step = $maxStep;
        }

        Session::setSession('current_step', $step);
        $this->renderStepView('add', $step, null, $formData);
    }

    public function edit($id = null, $step = 1)
    {
        $id = (int) $id;
        if ($id <= 0) {
            redirect(_WEB_HOST_ROOT . '/step/lists');
        }

        $stepModel = $this->model('StepModel');
        $step = $this->normalizeStep($step);

        if (!Session::getSession('form_data')) {
            $orderDetail = $stepModel->first('*', 'id = :id', ['id' => $id]);
            if (empty($orderDetail)) {
                redirect(_WEB_HOST_ROOT . '/step/lists');
            }

            Session::setSession('form_data', [0 => $orderDetail]);
            Session::setSession('current_step', 1);
            Session::setSession('max_step', 1);
        }

        $formData = Session::getSession('form_data') ?? [];

        if (isPost()) {
            verifyCSRF();
            $currentStep = $this->normalizeStep($_POST['current_step'] ?? 1);
            $this->handleEditSubmit($id, $currentStep, $formData);
            return;
        }

        Session::setSession('current_step', $step);
        $this->renderStepView('edit', $step, $id, $formData);
    }

    public function lists()
    {
        Session::removeSession('form_data');
        Session::removeSession('current_step');
        Session::removeSession('max_step');
        Session::removeSession('csrf_token');
        Session::removeSession('errors');

        $stepModel = $this->model('StepModel');
        $orders = $stepModel->getAll();
        $msg = Session::getFlashSession('msg');

        $data = [
            'orders' => $orders,
            'msg' => $msg,
        ];

        $this->view('lists', $data);
    }

    private function renderStepView(string $action, int $step, ?int $id, array $formData): void
    {
        $partialMap = [
            1 => 'step/partials/form_step_1',
            2 => 'step/partials/form_step_2',
            3 => 'step/partials/form_step_3',
        ];

        $oldFlash = Session::getFlashSession('old');
        $old = (!empty($oldFlash) && is_array($oldFlash)) ? $oldFlash : ($formData[0] ?? []);

        $data = [
            'step' => $step,
            'action' => $action,
            'id' => $id,
            'viewFile' => $partialMap[$step],
            'errors' => Session::getFlashSession('errors') ?? [],
            'old' => $old,
            'formData' => $formData,
            'msg' => Session::getFlashSession('msg'),
        ];

        $this->view('step/index', $data);
    }

    private function handleAddSubmit(int $currentStep, array $formData): void
    {
        $stepModel = $this->model('StepModel');

        if ($currentStep === 1) {
            $body = getBody();
            $errors = $this->validateStep1($body);

            if (!empty($errors)) {
                Session::setFlashSession('msg', 'Vui long kiem tra du lieu nhap vao');
                Session::setFlashSession('errors', $errors);
                Session::setFlashSession('old', $body);
                redirect(_WEB_HOST_ROOT . '/step/add/1');
            }

            $formData[0] = $body;
            Session::setSession('form_data', $formData);
            Session::setSession('current_step', 2);
            Session::setSession('max_step', 2);
            $this->renderStepView('add', 2, null, $formData);
            return;
        }

        if ($currentStep === 2) {
            $body = getBody();
            if (!empty($body['step1_payload'])) {
                $decoded = json_decode(base64_decode((string) $body['step1_payload']), true);
                if (is_array($decoded) && !empty($decoded)) {
                    $formData[0] = $decoded;
                }
            }

            $userIdRaw = trim((string) ($body['user_id'] ?? ''));
            if ($userIdRaw !== '' && !ctype_digit($userIdRaw)) {
                Session::setFlashSession('msg', 'User ID chi duoc nhap so.');
                $this->renderStepView('add', 2, null, $formData);
                return;
            }

            $formData[1] = [];
            if ($userIdRaw !== '') {
                $formData[1]['user_id'] = (int) $userIdRaw;
            }

            $passwordRaw = trim((string) ($body['password'] ?? ''));
            if ($passwordRaw !== '') {
                $formData[1]['password'] = $passwordRaw;
            }

            Session::setSession('form_data', $formData);
            Session::setSession('current_step', 3);
            Session::setSession('max_step', 3);
            $this->renderStepView('add', 3, null, $formData);
            return;
        }

        if (!empty($_POST['all_steps_payload'])) {
            $decodedAll = json_decode(base64_decode((string) $_POST['all_steps_payload']), true);
            if (is_array($decodedAll) && !empty($decodedAll)) {
                $formData = $decodedAll;
                Session::setSession('form_data', $formData);
            }
        }

        if (empty($formData[0]) || !is_array($formData[0])) {
            Session::setFlashSession('msg', 'Du lieu buoc 1 da mat, vui long nhap lai tu dau.');
            Session::setSession('form_data', []);
            Session::setSession('current_step', 1);
            Session::setSession('max_step', 1);
            redirect(_WEB_HOST_ROOT . '/step/add/1');
        }

        $allData = [];
        foreach ($formData as $stepData) {
            $allData = array_merge($allData, $stepData);
        }

        $allData['created_at'] = date('Y-m-d H:i:s');
        unset($allData['csrf_token'], $allData['current_step']);

        try {
            if ($stepModel->insert($allData)) {
                $insertId = (int) $stepModel->lastInsertId();
                Session::removeSession('csrf_token');
                Session::removeSession('form_data');
                Session::removeSession('current_step');
                Session::removeSession('max_step');

                if ($insertId > 0) {
                    Session::setFlashSession('msg', 'Dang ky thanh cong! ID: ' . $insertId);
                } else {
                    Session::setFlashSession('msg', 'Dang ky thanh cong!');
                }

                redirect(_WEB_HOST_ROOT . '/step/lists');
            }
        } catch (Throwable $e) {
            Session::setFlashSession('msg', 'Loi insert: ' . $e->getMessage());
            redirect(_WEB_HOST_ROOT . '/step/add/3');
        }

        Session::setFlashSession('msg', 'He thong dang gap su co, vui long thu lai!');
        redirect(_WEB_HOST_ROOT . '/step/add/3');
    }

    private function handleEditSubmit(int $id, int $currentStep, array $formData): void
    {
        $stepModel = $this->model('StepModel');

        if ($currentStep === 1) {
            $body = getBody();
            $errors = $this->validateStep1($body);

            if (!empty($errors)) {
                Session::setFlashSession('msg', 'Vui long kiem tra du lieu nhap vao');
                Session::setFlashSession('errors', $errors);
                Session::setFlashSession('old', $body);
                redirect(_WEB_HOST_ROOT . '/step/edit/' . $id . '/1');
            }

            $formData[0] = array_merge($formData[0] ?? [], $body);
            Session::setSession('form_data', $formData);
            Session::setSession('current_step', 2);
            Session::setSession('max_step', 2);
            $this->renderStepView('edit', 2, $id, $formData);
            return;
        }

        if ($currentStep === 2) {
            $body = getBody();
            if (!empty($body['step1_payload'])) {
                $decoded = json_decode(base64_decode((string) $body['step1_payload']), true);
                if (is_array($decoded) && !empty($decoded)) {
                    $formData[0] = $decoded;
                }
            }

            $userIdRaw = trim((string) ($body['user_id'] ?? ''));
            if ($userIdRaw !== '' && !ctype_digit($userIdRaw)) {
                Session::setFlashSession('msg', 'User ID chi duoc nhap so.');
                $this->renderStepView('edit', 2, $id, $formData);
                return;
            }

            $formData[1] = [];
            if ($userIdRaw !== '') {
                $formData[1]['user_id'] = (int) $userIdRaw;
            }

            $passwordRaw = trim((string) ($body['password'] ?? ''));
            if ($passwordRaw !== '') {
                $formData[1]['password'] = $passwordRaw;
            }

            Session::setSession('form_data', $formData);
            Session::setSession('current_step', 3);
            Session::setSession('max_step', 3);
            $this->renderStepView('edit', 3, $id, $formData);
            return;
        }

        if (!empty($_POST['all_steps_payload'])) {
            $decodedAll = json_decode(base64_decode((string) $_POST['all_steps_payload']), true);
            if (is_array($decodedAll) && !empty($decodedAll)) {
                $formData = $decodedAll;
                Session::setSession('form_data', $formData);
            }
        }

        if (empty($formData[0]) || !is_array($formData[0])) {
            Session::setFlashSession('msg', 'Du lieu buoc 1 da mat khi sua, vui long nhap lai.');
            Session::setSession('form_data', []);
            Session::setSession('current_step', 1);
            Session::setSession('max_step', 1);
            redirect(_WEB_HOST_ROOT . '/step/edit/' . $id . '/1');
        }

        $allData = [];
        foreach ($formData as $stepData) {
            $allData = array_merge($allData, $stepData);
        }

        $allData['updated_at'] = date('Y-m-d H:i:s');
        unset($allData['csrf_token'], $allData['current_step']);

        try {
            $before = $stepModel->first('*', 'id = :id', ['id' => $id]);
            if ($stepModel->update($allData, 'id = :id', ['id' => $id])) {
                $after = $stepModel->first('*', 'id = :id', ['id' => $id]);
                $changedFields = [];

                if (is_array($before) && is_array($after)) {
                    foreach ($allData as $key => $value) {
                        if (!array_key_exists($key, $before) || !array_key_exists($key, $after)) {
                            continue;
                        }
                        if ((string) $before[$key] !== (string) $after[$key]) {
                            $changedFields[] = $key;
                        }
                    }
                }

                Session::removeSession('csrf_token');
                Session::removeSession('form_data');
                Session::removeSession('current_step');
                Session::removeSession('max_step');

                if (!empty($changedFields)) {
                    Session::setFlashSession('msg', 'Cap nhat thanh cong: ' . implode(', ', $changedFields));
                } else {
                    Session::setFlashSession('msg', 'Cap nhat da chay, nhung khong co cot nao thay doi. Kiem tra mapping ten cot trong DB.');
                }

                redirect(_WEB_HOST_ROOT . '/step/lists');
            }
        } catch (Throwable $e) {
            Session::setFlashSession('msg', 'Loi update: ' . $e->getMessage());
            redirect(_WEB_HOST_ROOT . '/step/edit/' . $id . '/3');
        }

        Session::setFlashSession('msg', 'Loi he thong!');
        redirect(_WEB_HOST_ROOT . '/step/edit/' . $id . '/3');
    }

    private function validateStep1(array $body): array
    {
        $errors = [];
        $paymentMethod = trim($body['payment_method'] ?? '');

        if (empty(trim($body['plan_type'] ?? ''))) {
            $errors['plan_type']['required'] = 'Loai khoa hoc bat buoc phai chon';
        }

        if ($paymentMethod === '') {
            $errors['payment_method']['required'] = 'Phuong thuc thanh toan bat buoc phai chon';
        }

        if ($paymentMethod === 'credit_card') {
            if (empty(trim($body['card_number'] ?? ''))) {
                $errors['card_number']['required'] = 'So the bat buoc phai nhap';
            }
            if (empty(trim($body['exp_month'] ?? ''))) {
                $errors['exp_month']['required'] = 'Thang bat buoc phai chon';
            }
            if (empty(trim($body['exp_year'] ?? ''))) {
                $errors['exp_year']['required'] = 'Nam bat buoc phai chon';
            }
            if (empty(trim($body['security_code'] ?? ''))) {
                $errors['security_code']['required'] = 'Ma bao mat bat buoc phai nhap';
            }
        }

        if (empty(trim($body['first_name'] ?? ''))) {
            $errors['first_name']['required'] = 'Ten bat buoc phai nhap';
        }
        if (empty(trim($body['last_name'] ?? ''))) {
            $errors['last_name']['required'] = 'Ho bat buoc phai nhap';
        }
        if (empty(trim($body['first_name_pronunciation'] ?? ''))) {
            $errors['first_name_pronunciation']['required'] = 'Phat am ten bat buoc phai nhap';
        }
        if (empty(trim($body['last_name_pronunciation'] ?? ''))) {
            $errors['last_name_pronunciation']['required'] = 'Phat am ho bat buoc phai nhap';
        }

        if (empty(trim($body['email'] ?? ''))) {
            $errors['email']['required'] = 'Email bat buoc phai nhap';
        } elseif (!isEmail(trim($body['email']))) {
            $errors['email']['isEmail'] = 'Email khong hop le';
        }

        if (empty(trim($body['city'] ?? ''))) {
            $errors['city']['required'] = 'Thanh pho bat buoc phai chon';
        }
        if (empty(trim($body['address_specific'] ?? ''))) {
            $errors['address_specific']['required'] = 'Dia chi cu the bat buoc phai nhap';
        }

        if (empty(trim($body['phone'] ?? ''))) {
            $errors['phone']['required'] = 'So dien thoai bat buoc phai nhap';
        } elseif (!isPhone(trim($body['phone']))) {
            $errors['phone']['isPhone'] = 'So dien thoai khong hop le';
        }

        if (!isset($body['agreement'])) {
            $errors['agreement']['required'] = 'Ban phai dong y voi dieu khoan';
        }

        return $errors;
    }

    private function normalizeStep($step): int
    {
        $step = (int) $step;
        if ($step < 1 || $step > 3) {
            return 1;
        }
        return $step;
    }
}
