<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingController extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $data =
        [
            'activeKey' => 'setting',
            'crumbs'    => 'Operasional | Settings',
        ];
        $data['settings'] = $this->settingModel->findAll();
        return view('pages/admin/settings/index', $data);
    }

    public function store()
    {
        $rules = [
            'setting_key' => 'required|max_length[50]|is_unique[settings.setting_key]',
            'setting_value' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/settings')->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'create');
        }

        $data = [
            'setting_key' => $this->request->getPost('setting_key'),
            'setting_value' => $this->request->getPost('setting_value'),
            'updated_by' => session()->get('user_id'),
        ];

        if ($this->settingModel->insert($data)) {
            return redirect()->to('/admin/settings')->with('success', 'Setting berhasil ditambahkan.');
        }

        return redirect()->to('/admin/settings')->withInput()->with('error', 'Gagal menambahkan setting.')->with('modal', 'create');
    }

    public function update($key)
    {
        $setting = $this->settingModel->find($key);

        if (!$setting) {
            return redirect()->to('/admin/settings')->with('error', 'Setting tidak ditemukan.');
        }

        $rules = [
            'setting_value' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/settings')->withInput()->with('errors', $this->validator->getErrors())->with('modal', 'edit')->with('edit_key', $key);
        }

        $value = trim((string) $this->request->getPost('setting_value'));

        if (in_array($key, ['show_time_session_1', 'show_time_session_2'], true)) {
            if (!preg_match('/^([01]?\d|2[0-3]):([0-5]\d)\s*-\s*([01]?\d|2[0-3]):([0-5]\d)$/', $value, $matches)) {
                return redirect()->to('/admin/settings')
                    ->withInput()
                    ->with('errors', ['setting_value' => 'Format jam pertunjukan harus HH:MM - HH:MM (contoh: 17:00 - 18:00).'])
                    ->with('modal', 'edit')
                    ->with('edit_key', $key);
            }

            $startMinutes = ((int) $matches[1] * 60) + (int) $matches[2];
            $endMinutes   = ((int) $matches[3] * 60) + (int) $matches[4];

            if ($endMinutes <= $startMinutes) {
                return redirect()->to('/admin/settings')
                    ->withInput()
                    ->with('errors', ['setting_value' => 'Jam selesai harus lebih besar dari jam mulai.'])
                    ->with('modal', 'edit')
                    ->with('edit_key', $key);
            }

            $value = sprintf('%02d:%02d - %02d:%02d', (int) $matches[1], (int) $matches[2], (int) $matches[3], (int) $matches[4]);
        }

        $data = [
            'setting_value' => $value,
            'updated_by' => session()->get('user_id'),
        ];

        if ($this->settingModel->update($key, $data)) {
            return redirect()->to('/admin/settings')->with('success', 'Setting berhasil diperbarui.');
        }

        return redirect()->to('/admin/settings')->withInput()->with('error', 'Gagal memperbarui setting.')->with('modal', 'edit')->with('edit_key', $key);
    }

    public function delete($key)
    {
        $setting = $this->settingModel->find($key);

        if (!$setting) {
            return redirect()->to('/admin/settings')->with('error', 'Setting tidak ditemukan.');
        }

        if ($this->settingModel->delete($key)) {
            return redirect()->to('/admin/settings')->with('success', 'Setting berhasil dihapus.');
        }

        return redirect()->to('/admin/settings')->with('error', 'Gagal menghapus setting.');
    }
}
