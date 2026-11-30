<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="app-content">
  <div class="container-fluid px-0">
    <?php if (session()->get('success')): ?>
      <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <?= session()->get('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>
    <?php if (session()->get('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <?= session()->get('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php
    $headers = ['Pengaturan', 'Nilai', 'Diperbarui', 'Aksi'];
    $rows = [];
    $keyLabels = [
        'show_time_session_1'              => 'Sesi Pertunjukan 1',
        'show_time_session_2'              => 'Sesi Pertunjukan 2',
        'show_time_entry_buffer_minutes'   => 'Batas Masuk Sesi (Menit)',
        'ticket_price_domestic_adult'      => 'Harga Domestik Dewasa',
        'ticket_price_domestic_child'      => 'Harga Domestik Anak',
        'ticket_price_international_adult' => 'Harga Internasional Dewasa',
        'ticket_price_international_child' => 'Harga Internasional Anak',
        'max_group_members'                => 'Maks. Tiket Rombongan',
        'business_name'                    => 'Nama Usaha',
        'business_address'                 => 'Alamat Usaha',
        'receipt_footer'                   => 'Catatan Akhir Struk',
        'guide_fee_adult'                  => 'Komisi Guide ( Dewasa )',
        'guide_fee_child'                  => 'Komisi Guide ( Anak )',
        'login_max_attempts'               => 'Maks. Percobaan Login',
        'login_lock_minutes'               => 'Durasi Kunci Login (Menit)',
    ];

    foreach ($settings as $s) {
      $cleanLabel = $keyLabels[$s['setting_key']] ?? ucwords(str_replace('_', ' ', $s['setting_key']));
      $rows[] = [
        '<div class="fw-semibold text-dark">' . esc($cleanLabel) . '</div>',
        '<div>' . esc($s['setting_value']) . '</div>',
        $s['updated_at'] ?? '-',
        '<button type="button" class="btn btn-sm btn-outline-warning btn-edit" title="Edit Pengaturan" data-bs-toggle="modal" data-bs-target="#settingModal" '
          . 'data-key="' . esc($s['setting_key']) . '" data-label="' . esc($cleanLabel) . '" data-value="' . esc($s['setting_value']) . '"><i class="bi bi-pencil"></i></button>',
      ];
    }
    ?>

    <?= view('components/data-table', [
        'title'                 => 'Kelola Pengaturan',
        'subtitle'              => 'Konfigurasi sistem aplikasi.',
        'headers'               => $headers,
        'rows'                  => $rows,
        'create_disabled'       => true,
        'create_disabled_title' => 'Penambahan pengaturan baru dinonaktifkan',
        'create_text'           => 'Tambah Setting',
        'empty_message'         => 'Belum ada data pengaturan.',
    ]) ?>
  </div>
</div>

<div class="modal fade" id="settingModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="settingForm" method="POST" action="" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" id="setting_key" name="setting_key" value="<?= old('setting_key') ?>">
        <div class="modal-header">
          <h5 class="modal-title" id="settingModalTitle">Edit Pengaturan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?php if (session()->get('errors')): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach (session()->get('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label text-muted small mb-1">Nama Pengaturan</label>
            <div class="form-control bg-light fw-bold text-dark border-0 py-2" id="setting_label_display">-</div>
          </div>
          <div class="mb-3">
            <label for="setting_value" class="form-label fw-semibold">Nilai Pengaturan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="setting_value" name="setting_value" rows="3" placeholder="Masukkan nilai pengaturan" required maxlength="255"><?= old('setting_value') ?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  const keyLabelMap = <?= json_encode($keyLabels) ?>;

  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function() {
      const form = document.getElementById('settingForm');
      form.action = '<?= base_url('admin/settings/') ?>' + encodeURIComponent(this.dataset.key) + '/update';
      document.getElementById('settingModalTitle').innerText = 'Edit Pengaturan';
      document.getElementById('setting_key').value = this.dataset.key;
      document.getElementById('setting_label_display').innerText = this.dataset.label || this.dataset.key;
      document.getElementById('setting_value').value = this.dataset.value;
    });
  });

  const settingModalEl = document.getElementById('settingModal');
  settingModalEl.addEventListener('hidden.bs.modal', function() {
    const form = document.getElementById('settingForm');
    form.reset();
    document.getElementById('setting_label_display').innerText = '-';
  });

  <?php if (session()->has('modal')): ?>
    <?php
    $oldKey = old('setting_key') ?? session()->get('edit_key');
    $oldLabel = $keyLabels[$oldKey] ?? ucwords(str_replace('_', ' ', (string)$oldKey));
    ?>
    document.getElementById('setting_key').value = <?= json_encode($oldKey ?? '') ?>;
    document.getElementById('setting_label_display').innerText = <?= json_encode($oldLabel ?: '-') ?>;
    document.getElementById('settingForm').action = '<?= base_url('admin/settings/') ?>' + encodeURIComponent(<?= json_encode($oldKey ?? '') ?>) + '/update';
    new bootstrap.Modal(settingModalEl).show();
  <?php endif; ?>
</script>

<?= $this->endSection() ?>
