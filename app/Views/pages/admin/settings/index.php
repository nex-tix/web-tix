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
        'title'         => 'Kelola Pengaturan',
        'subtitle'      => 'Konfigurasi sistem aplikasi.',
        'headers'       => $headers,
        'rows'          => $rows,
        'empty_message' => 'Belum ada data pengaturan.',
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
          <div class="mb-3" id="textValueGroup">
            <label for="setting_value" class="form-label fw-semibold">Nilai Pengaturan <span class="text-danger">*</span></label>
            <textarea class="form-control" id="setting_value" name="setting_value" rows="3" placeholder="Masukkan nilai pengaturan" required maxlength="255"><?= old('setting_value') ?></textarea>
          </div>
          <div class="mb-3 d-none" id="timeRangeGroup">
            <label class="form-label fw-semibold">Jam Pertunjukan (Format 24 Jam) <span class="text-danger">*</span></label>
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label small text-muted mb-1">Jam Mulai</label>
                <div class="input-group">
                  <select class="form-select text-center fw-semibold" id="start_hour" aria-label="Jam Mulai">
                    <?php for ($h = 0; $h < 24; $h++): $hh = str_pad((string)$h, 2, '0', STR_PAD_LEFT); ?>
                      <option value="<?= $hh ?>"><?= $hh ?></option>
                    <?php endfor; ?>
                  </select>
                  <span class="input-group-text fw-bold">:</span>
                  <select class="form-select text-center fw-semibold" id="start_minute" aria-label="Menit Mulai">
                    <?php for ($m = 0; $m < 60; $m++): $mm = str_pad((string)$m, 2, '0', STR_PAD_LEFT); ?>
                      <option value="<?= $mm ?>"><?= $mm ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
              </div>
              <div class="col-sm-6">
                <label class="form-label small text-muted mb-1">Jam Selesai</label>
                <div class="input-group">
                  <select class="form-select text-center fw-semibold" id="end_hour" aria-label="Jam Selesai">
                    <?php for ($h = 0; $h < 24; $h++): $hh = str_pad((string)$h, 2, '0', STR_PAD_LEFT); ?>
                      <option value="<?= $hh ?>"><?= $hh ?></option>
                    <?php endfor; ?>
                  </select>
                  <span class="input-group-text fw-bold">:</span>
                  <select class="form-select text-center fw-semibold" id="end_minute" aria-label="Menit Selesai">
                    <?php for ($m = 0; $m < 60; $m++): $mm = str_pad((string)$m, 2, '0', STR_PAD_LEFT); ?>
                      <option value="<?= $mm ?>"><?= $mm ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="invalid-feedback d-none mt-1" id="timeRangeError">
              Jam selesai harus lebih besar dari jam mulai.
            </div>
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
  const timeRangeKeys = ['show_time_session_1', 'show_time_session_2'];

  function parseTimeRange(val) {
    if (!val) {
      return { startHour: '00', startMin: '00', endHour: '00', endMin: '00' };
    }
    const match = String(val).match(/(\d{1,2})[:.](\d{2})\s*-\s*(\d{1,2})[:.](\d{2})/);
    if (!match) {
      return { startHour: '00', startMin: '00', endHour: '00', endMin: '00' };
    }
    return {
      startHour: match[1].padStart(2, '0'),
      startMin: match[2].padStart(2, '0'),
      endHour: match[3].padStart(2, '0'),
      endMin: match[4].padStart(2, '0'),
    };
  }

  function clearTimeValidationState() {
    const timeError = document.getElementById('timeRangeError');
    timeError.classList.add('d-none');
    timeError.classList.remove('d-block');
    ['start_hour', 'start_minute', 'end_hour', 'end_minute'].forEach(id => {
      document.getElementById(id).classList.remove('is-invalid');
    });
  }

  function configureModalInput(key, value) {
    const isTimeRange = timeRangeKeys.includes(key);
    const textGroup = document.getElementById('textValueGroup');
    const timeGroup = document.getElementById('timeRangeGroup');
    const textarea = document.getElementById('setting_value');

    clearTimeValidationState();

    if (isTimeRange) {
      textGroup.classList.add('d-none');
      timeGroup.classList.remove('d-none');
      textarea.required = false;

      const parsed = parseTimeRange(value);
      document.getElementById('start_hour').value = parsed.startHour;
      document.getElementById('start_minute').value = parsed.startMin;
      document.getElementById('end_hour').value = parsed.endHour;
      document.getElementById('end_minute').value = parsed.endMin;
      textarea.value = value || '';
    } else {
      timeGroup.classList.add('d-none');
      textGroup.classList.remove('d-none');
      textarea.required = true;
      textarea.value = value || '';
    }
  }

  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function() {
      const form = document.getElementById('settingForm');
      const key = this.dataset.key;
      form.action = '<?= base_url('admin/settings/') ?>' + encodeURIComponent(key) + '/update';
      document.getElementById('settingModalTitle').innerText = 'Edit Pengaturan';
      document.getElementById('setting_key').value = key;
      document.getElementById('setting_label_display').innerText = this.dataset.label || key;
      configureModalInput(key, this.dataset.value);
    });
  });

  document.getElementById('settingForm').addEventListener('submit', function(e) {
    const key = document.getElementById('setting_key').value;
    if (!timeRangeKeys.includes(key)) {
      return;
    }

    const startHour = document.getElementById('start_hour').value;
    const startMin = document.getElementById('start_minute').value;
    const endHour = document.getElementById('end_hour').value;
    const endMin = document.getElementById('end_minute').value;
    const startVal = startHour + ':' + startMin;
    const endVal = endHour + ':' + endMin;
    const timeError = document.getElementById('timeRangeError');

    if (endVal <= startVal) {
      e.preventDefault();
      e.stopPropagation();
      timeError.innerText = 'Jam selesai harus lebih besar dari jam mulai.';
      timeError.classList.remove('d-none');
      timeError.classList.add('d-block');
      document.getElementById('end_hour').classList.add('is-invalid');
      document.getElementById('end_minute').classList.add('is-invalid');
      return;
    }

    clearTimeValidationState();
    document.getElementById('setting_value').value = startVal + ' - ' + endVal;
  });

  const settingModalEl = document.getElementById('settingModal');
  settingModalEl.addEventListener('hidden.bs.modal', function() {
    const form = document.getElementById('settingForm');
    form.reset();
    document.getElementById('setting_label_display').innerText = '-';
    clearTimeValidationState();
  });

  <?php if (session()->has('modal')): ?>
    <?php
    $oldKey = old('setting_key') ?? session()->get('edit_key');
    $oldLabel = $keyLabels[$oldKey] ?? ucwords(str_replace('_', ' ', (string)$oldKey));
    $oldValue = old('setting_value') ?? '';
    ?>
    document.getElementById('setting_key').value = <?= json_encode($oldKey ?? '') ?>;
    document.getElementById('setting_label_display').innerText = <?= json_encode($oldLabel ?: '-') ?>;
    document.getElementById('settingForm').action = '<?= base_url('admin/settings/') ?>' + encodeURIComponent(<?= json_encode($oldKey ?? '') ?>) + '/update';
    configureModalInput(<?= json_encode($oldKey ?? '') ?>, <?= json_encode($oldValue) ?>);
    new bootstrap.Modal(settingModalEl).show();
  <?php endif; ?>
</script>

<?= $this->endSection() ?>
