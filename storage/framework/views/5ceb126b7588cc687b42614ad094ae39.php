<?php $__env->startSection('title', 'Isi Absensi Rapat'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-0">

    <div class="row mb-4">
        <div class="col-12">
            <h3 class="text-white font-weight-bold">Pengisian Absensi Rapat</h3>
            <p class="text-secondary">Silakan isi kehadiran Anda untuk agenda rapat hari ini atau mendatang.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            
            <?php if(count($agendas) - count($filledAgendaIds) <= 0): ?>
                <div class="glass-card text-center py-5">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                        <i class="bi bi-calendar-check-fill" style="font-size: 2rem;"></i>
                    </div>
                    <h5 class="text-white font-weight-bold">Semua Absensi Terisi!</h5>
                    <p class="text-secondary mb-0">Tidak ada agenda rapat aktif saat ini yang perlu Anda isi absensinya.</p>
                </div>
            <?php else: ?>
                <div class="glass-card">
                    <h5 class="card-title-premium">
                        <i class="bi bi-pencil-square"></i> Formulir Absensi Anggota
                    </h5>

                    <form action="<?php echo e(route('anggota.absensi.store')); ?>" method="POST" enctype="multipart/form-data" class="mt-4" id="absensi-form">
                        <?php echo csrf_field(); ?>
                        
                        <div class="mb-3">
                            <label for="id_agenda" class="form-label text-secondary">Pilih Agenda Rapat <span class="text-danger">*</span></label>
                            <select name="id_agenda" id="id_agenda" class="form-select <?php $__errorArgs = ['id_agenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="" disabled selected>-- Pilih Agenda Rapat --</option>
                                <?php $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!in_array($agenda->id_agenda, $filledAgendaIds)): ?>
                                        <option value="<?php echo e($agenda->id_agenda); ?>" <?php echo e(old('id_agenda') == $agenda->id_agenda ? 'selected' : ''); ?>>
                                            <?php echo e($agenda->judul_agenda); ?> (<?php echo e(date('d M Y', strtotime($agenda->tanggal_rapat))); ?>)
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['id_agenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary d-block mb-3">Status Kehadiran <span class="text-danger">*</span></label>
                            <div class="row g-3">
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-sm-6">
                                        <div class="border border-secondary border-opacity-15 rounded-3 p-3 bg-secondary bg-opacity-10 h-100 d-flex align-items-center">
                                            <input class="form-check-input me-3 status-radio" type="radio" name="id_status" id="status_<?php echo e($status->id_status); ?>" value="<?php echo e($status->id_status); ?>" <?php echo e(old('id_status') == $status->id_status ? 'checked' : ''); ?> required>
                                            <label class="form-check-label text-white cursor-pointer w-100" for="status_<?php echo e($status->id_status); ?>">
                                                <span class="d-block font-weight-bold mb-1"><?php echo e($status->nama_status); ?></span>
                                                <small class="text-secondary">Bobot: <?php echo e((float)$status->bobot_kehadiran); ?></small>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <?php $__errorArgs = ['id_status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block mt-2"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Conditional Permission Fields (Izin) -->
                        <div id="izin-fields" class="d-none border border-secondary border-opacity-20 rounded-4 p-4 mb-4 bg-secondary bg-opacity-5">
                            <h6 class="text-warning font-weight-semibold mb-3">
                                <i class="bi bi-info-circle-fill me-1"></i> Rincian Izin Rapat
                            </h6>
                            
                            <div class="mb-3">
                                <label for="alasan" class="form-label text-secondary">Alasan Izin <span class="text-danger">*</span></label>
                                <textarea name="alasan" id="alasan" rows="3" class="form-control <?php $__errorArgs = ['alasan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Tulis alasan tidak dapat menghadiri rapat secara lengkap..."><?php echo e(old('alasan')); ?></textarea>
                                <?php $__errorArgs = ['alasan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div>
                                <label for="bukti_file" class="form-label text-secondary">Upload Bukti (Opsional)</label>
                                <input type="file" name="bukti_file" id="bukti_file" class="form-control <?php $__errorArgs = ['bukti_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                <small class="text-muted mt-1 d-block">Format file: JPG, JPEG, PNG, atau PDF. Maksimal 2MB.</small>
                                <?php $__errorArgs = ['bukti_file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?php echo e(route('anggota.dashboard')); ?>" class="btn btn-outline-premium">Batal</a>
                            <button type="submit" class="btn btn-premium">Kirim Absensi</button>
                        </div>

                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(document).ready(function() {
        function toggleIzinFields() {
            // id_status = 4 is "Izin"
            if ($('#status_4').is(':checked')) {
                $('#izin-fields').removeClass('d-none');
                $('#alasan').prop('required', true);
            } else {
                $('#izin-fields').addClass('d-none');
                $('#alasan').prop('required', false);
            }
        }

        $('.status-radio').on('change', toggleIzinFields);
        
        // Run on load to support validation error backfills
        toggleIzinFields();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Absensi_MPM\resources\views/absensi/create.blade.php ENDPATH**/ ?>