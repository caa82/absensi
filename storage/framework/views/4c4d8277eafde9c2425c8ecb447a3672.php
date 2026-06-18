<?php $__env->startSection('title', 'Dashboard Sekretaris'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid p-0">

    <!-- Header Row -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="text-white font-weight-bold">Dashboard Sekretaris</h3>
            <p class="text-secondary">Statistik tingkat kehadiran dan ringkasan aktivitas organisasi MPM.</p>
        </div>
    </div>

    <!-- Statistics Cards Grid -->
    <div class="row mb-4 g-4">
        
        <!-- Total Anggota -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card d-flex align-items-center">
                <div class="rounded-circle bg-primary bg-opacity-25 p-3 text-primary me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-people-fill" style="font-size: 1.6rem;"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Total Anggota</h6>
                    <h3 class="text-white mb-0 font-weight-bold"><?php echo e($total_anggota); ?></h3>
                </div>
            </div>
        </div>

        <!-- Total Agenda -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card d-flex align-items-center">
                <div class="rounded-circle bg-warning bg-opacity-25 p-3 text-warning me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-calendar2-week-fill" style="font-size: 1.6rem;"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Total Agenda</h6>
                    <h3 class="text-white mb-0 font-weight-bold"><?php echo e($total_agenda); ?></h3>
                </div>
            </div>
        </div>

        <!-- Total Absensi -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card d-flex align-items-center">
                <div class="rounded-circle bg-success bg-opacity-25 p-3 text-success me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-check2-circle" style="font-size: 1.6rem;"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Total Absensi</h6>
                    <h3 class="text-white mb-0 font-weight-bold"><?php echo e($total_absensi); ?></h3>
                </div>
            </div>
        </div>

        <!-- Rerata Kehadiran -->
        <div class="col-xl-3 col-sm-6">
            <div class="glass-card d-flex align-items-center">
                <div class="rounded-circle bg-info bg-opacity-25 p-3 text-info me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                    <i class="bi bi-percent" style="font-size: 1.6rem;"></i>
                </div>
                <div>
                    <h6 class="text-secondary mb-1">Kehadiran Rata-Rata</h6>
                    <h3 class="text-white mb-0 font-weight-bold"><?php echo e($average_attendance); ?>%</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Active & Inactive Members Cards -->
    <div class="row mb-4 g-4">
        
        <!-- Member Terajin -->
        <div class="col-md-6">
            <div class="glass-card h-100">
                <h5 class="card-title-premium text-success">
                    <i class="bi bi-trophy-fill text-success"></i> Anggota Terajin
                </h5>
                <?php if($anggota_terajin): ?>
                    <div class="d-flex align-items-center mt-3">
                        <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center text-success font-weight-bold me-3" style="width: 55px; height: 55px; font-size: 1.5rem;">
                            <?php echo e(strtoupper(substr($anggota_terajin['nama'], 0, 1))); ?>

                        </div>
                        <div>
                            <h6 class="text-white mb-0 font-weight-semibold"><?php echo e($anggota_terajin['nama']); ?></h6>
                            <small class="text-secondary"><?php echo e($anggota_terajin['jabatan']); ?> (NIM: <?php echo e($anggota_terajin['nim']); ?>)</small>
                            <div class="mt-1">
                                <span class="badge bg-success bg-opacity-25 text-success">Kehadiran: <?php echo e($anggota_terajin['percentage']); ?>%</span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-secondary mt-3">Belum ada data kehadiran.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Paling Sering Absen -->
        <div class="col-md-6">
            <div class="glass-card h-100">
                <h5 class="card-title-premium text-danger">
                    <i class="bi bi-exclamation-octagon-fill text-danger"></i> Paling Sering Tidak Hadir
                </h5>
                <?php if($anggota_tidak_hadir): ?>
                    <div class="d-flex align-items-center mt-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center text-danger font-weight-bold me-3" style="width: 55px; height: 55px; font-size: 1.5rem;">
                            <?php echo e(strtoupper(substr($anggota_tidak_hadir['nama'], 0, 1))); ?>

                        </div>
                        <div>
                            <h6 class="text-white mb-0 font-weight-semibold"><?php echo e($anggota_tidak_hadir['nama']); ?></h6>
                            <small class="text-secondary"><?php echo e($anggota_tidak_hadir['jabatan']); ?> (NIM: <?php echo e($anggota_tidak_hadir['nim']); ?>)</small>
                            <div class="mt-1">
                                <span class="badge bg-danger bg-opacity-25 text-danger">Kehadiran: <?php echo e($anggota_tidak_hadir['percentage']); ?>%</span>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="text-secondary mt-3">Belum ada data kehadiran.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Charts Row -->
    <div class="row mb-4 g-4">
        
        <!-- Attendance Trend Chart -->
        <div class="col-lg-8">
            <div class="glass-card h-100">
                <h5 class="card-title-premium">
                    <i class="bi bi-graph-up-arrow"></i> Grafik Kehadiran Bulanan (%)
                </h5>
                <div style="height: 300px; position: relative;">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Distribution Chart -->
        <div class="col-lg-4">
            <div class="glass-card h-100">
                <h5 class="card-title-premium">
                    <i class="bi bi-pie-chart-fill"></i> Statistik Status Absensi
                </h5>
                <div style="height: 300px; position: relative; display: flex; align-items: center; justify-content: center;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- Upcoming Agendas & Recent Links -->
    <div class="row g-4">
        
        <div class="col-12">
            <div class="glass-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title-premium mb-0">
                        <i class="bi bi-hourglass-split"></i> Agenda Rapat Terdekat
                    </h5>
                    <a href="<?php echo e(route('sekretaris.agenda.index')); ?>" class="btn btn-sm btn-outline-premium">Kelola Agenda</a>
                </div>
                
                <?php if($upcoming_agendas->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Judul Agenda</th>
                                    <th>Tanggal Rapat</th>
                                    <th>Waktu</th>
                                    <th>Lokasi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $upcoming_agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agenda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <span class="text-white font-weight-semibold"><?php echo e($agenda->judul_agenda); ?></span>
                                        </td>
                                        <td><?php echo e(date('d M Y', strtotime($agenda->tanggal_rapat))); ?></td>
                                        <td><?php echo e(substr($agenda->waktu_mulai, 0, 5)); ?> - <?php echo e(substr($agenda->waktu_selesai, 0, 5)); ?> WIB</td>
                                        <td>
                                            <span class="text-secondary"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?php echo e($agenda->lokasi); ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?php echo e(route('sekretaris.absensi.detail', $agenda->id_agenda)); ?>" class="btn btn-sm btn-premium py-1 px-3">
                                                Detail Absen
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-secondary mb-0">Tidak ada agenda rapat terdekat.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    $(document).ready(function() {
        // Trend Chart
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        const trendLabels = <?php echo json_encode($chart_trend['labels']); ?>;
        const trendData = <?php echo json_encode($chart_trend['data']); ?>;
        
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: trendLabels.length > 0 ? trendLabels : ['Belum Ada Data'],
                datasets: [{
                    label: 'Persentase Kehadiran',
                    data: trendData.length > 0 ? trendData : [0],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        min: 0,
                        max: 100,
                        ticks: { color: '#94a3b8' },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        ticks: { color: '#94a3b8' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Status Chart
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusLabels = <?php echo json_encode($chart_status['labels']); ?>;
        const statusData = <?php echo json_encode($chart_status['data']); ?>;

        const defaultColors = ['#10b981', '#6366f1', '#ef4444', '#f59e0b'];

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: statusLabels.length > 0 ? statusLabels : ['Belum Ada Data'],
                datasets: [{
                    data: statusData.length > 0 ? statusData : [100],
                    backgroundColor: statusData.length > 0 ? defaultColors.slice(0, statusLabels.length) : ['#334155'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94a3b8',
                            boxWidth: 12,
                            padding: 15
                        }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Absensi_MPM\resources\views/dashboard/sekretaris.blade.php ENDPATH**/ ?>