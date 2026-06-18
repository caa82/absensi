<?php $__env->startSection('title', 'Daftar Agenda Rapat'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-0">

    <div class="row mb-4 align-items-center">
        <div class="col-sm-6">
            <h3 class="text-white font-weight-bold">Kelola Agenda Rapat</h3>
            <p class="text-secondary mb-0">Buat dan atur jadwal rapat pengurus serta pantau absensinya.</p>
        </div>
        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
            <a href="<?php echo e(route('sekretaris.agenda.create')); ?>" class="btn btn-premium">
                <i class="bi bi-calendar-plus me-1"></i> Buat Agenda Baru
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="glass-card">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <h5 class="card-title-premium mb-0">
                <i class="bi bi-list-task"></i> Daftar Agenda Rapat
            </h5>
            
            <form action="<?php echo e(route('sekretaris.agenda.index')); ?>" method="GET" class="d-flex">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari agenda..." value="<?php echo e($search); ?>" style="width: 200px;">
                    <button class="btn btn-premium btn-sm" type="submit">Cari</button>
                    <?php if($search): ?>
                        <a href="<?php echo e(route('sekretaris.agenda.index')); ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-x"></i></a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="agenda-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Judul Agenda</th>
                        <th>Tanggal Rapat</th>
                        <th>Waktu</th>
                        <th>Lokasi</th>
                        <th class="text-center" style="width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center text-white"><?php echo e($agendas->firstItem() + $index); ?></td>
                            <td>
                                <span class="text-white font-weight-semibold d-block"><?php echo e($agenda->judul_agenda); ?></span>
                                <small class="text-secondary d-inline-block text-truncate" style="max-width: 300px;"><?php echo e($agenda->deskripsi ?? 'Tidak ada deskripsi.'); ?></small>
                            </td>
                            <td><?php echo e(date('d F Y', strtotime($agenda->tanggal_rapat))); ?></td>
                            <td><?php echo e(substr($agenda->waktu_mulai, 0, 5)); ?> - <?php echo e(substr($agenda->waktu_selesai, 0, 5)); ?> WIB</td>
                            <td>
                                <span class="text-secondary"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo e($agenda->lokasi); ?></span>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo e(route('sekretaris.absensi.detail', $agenda->id_agenda)); ?>" class="btn btn-sm btn-info bg-opacity-20 text-info border-info border-opacity-30 me-1" title="Lihat Detail Absensi">
                                    <i class="bi bi-people-fill"></i> Absensi
                                </a>

                                <?php
                                    $today = date('Y-m-d');
                                    $isPast = $agenda->tanggal_rapat < $today;
                                ?>

                                <?php if(!$isPast): ?>
                                    <a href="<?php echo e(route('sekretaris.agenda.edit', $agenda->id_agenda)); ?>" class="btn btn-sm btn-warning bg-opacity-20 text-warning border-warning border-opacity-30 me-1" title="Edit Agenda">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary disabled me-1" title="Agenda sudah lewat" style="opacity: 0.5;">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                <?php endif; ?>

                                <form action="<?php echo e(route('sekretaris.agenda.destroy', $agenda->id_agenda)); ?>" method="POST" class="d-inline delete-form">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-sm btn-danger bg-opacity-20 text-danger border-danger border-opacity-30 btn-delete" title="Hapus Agenda">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-secondary">Tidak ada data agenda rapat ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">
            <div class="text-secondary small">
                Menampilkan <?php echo e($agendas->firstItem() ?? 0); ?> sampai <?php echo e($agendas->lastItem() ?? 0); ?> dari <?php echo e($agendas->total()); ?> agenda
            </div>
            <div>
                <?php echo e($agendas->appends(['search' => $search])->links('pagination::bootstrap-5')); ?>

            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(document).ready(function() {
        // Confirmation before deleting
        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            const form = $(this).closest('.delete-form');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data agenda dan seluruh riwayat absensinya akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                background: '#1e293b',
                color: '#f8fafc',
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Absensi_MPM\resources\views/agenda/index.blade.php ENDPATH**/ ?>