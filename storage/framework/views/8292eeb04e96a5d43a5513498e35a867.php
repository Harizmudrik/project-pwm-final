

<?php $__env->startSection('title', 'Regulasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-primary py-7 min-vh-100" style="background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);">
    <div class="container">
        
        <div class="text-center text-white mb-5">
            <h1 class="fw-bold display-5 animated-gradient">📑 Regulasi</h1>
            <p class="fs-4 mb-0 lead text-white-75">Daftar regulasi dan peraturan resmi yang berlaku sebagai pedoman bersama</p>
        </div>

        
        <form method="GET" action="<?php echo e(route('noauth.regulasi.index')); ?>" class="mb-4">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                
                <div class="input-group w-100 w-md-50 order-1 order-md-0">
                    <span class="input-group-text bg-white border-0 rounded-start shadow-sm">🔎</span>
                    <input 
                        type="search" 
                        name="search" 
                        value="<?php echo e($search); ?>" 
                        class="form-control rounded-end shadow-sm"
                        placeholder="Cari nama regulasi, penerbit, atau jenis..."
                        aria-label="Cari regulasi">
                </div>

                
                <div class="d-flex gap-2 align-items-center flex-wrap order-0 order-md-1">
                    <select name="jenis" class="form-select shadow-sm" style="min-width:160px;">
                        <option value="">Semua Jenis</option>
                        <?php $__currentLoopData = $listJenis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($j); ?>" <?php echo e($jenis == $j ? 'selected' : ''); ?>><?php echo e($j); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <select name="penerbit" class="form-select shadow-sm" style="min-width:200px;">
                        <option value="">Semua Penerbit</option>
                        <?php $__currentLoopData = $listPenerbit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p); ?>" <?php echo e($penerbit == $p ? 'selected' : ''); ?>><?php echo e($p); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    
                    <a href="<?php echo e(route('noauth.regulasi.index')); ?>" class="btn btn-outline-light rounded-pill px-3 py-2 shadow-sm">
                        <i class="fas fa-eraser me-1"></i>Reset
                    </a>
                    <button type="submit" class="btn btn-light rounded-pill px-3 py-2 shadow-sm text-primary fw-semibold">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>

        
        <div class="card shadow-xl border-0 rounded-5 overflow-hidden">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-semibold text-primary">
                        <i class="fas fa-list me-2"></i>Daftar Regulasi Terkini
                    </h5>
                </div>
                <div class="text-end">
                    <small class="text-muted d-block">Hasil: <?php echo e($regulasi->total()); ?></small>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center mb-0" id="regulationTable">
                        <thead class="table-primary">
                            <tr>
                                <th class="fw-bold text-white text-start ps-4"><i class="fas fa-tag me-1"></i>Nama Regulasi</th>
                                <th class="fw-bold text-white"><i class="fas fa-calendar me-1"></i>Tanggal Terbit</th>
                                <th class="fw-bold text-white"><i class="fas fa-building me-1"></i>Penerbit</th>
                                <th class="fw-bold text-white"><i class="fas fa-certificate me-1"></i>Jenis</th>
                                <th class="fw-bold text-white"><i class="fas fa-download me-1"></i>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $regulasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="text-start fw-medium ps-4">
                                        <i class="fas fa-file-alt text-primary me-2"></i>
                                        <a href="<?php echo e(route('noauth.regulasi.show', $item->id)); ?>" class="text-decoration-none text-dark fw-semibold">
                                            <?php echo e($item->nama); ?>

                                        </a>
                                    </td>
                                    <td class="text-muted">
                                        <?php echo e($item->tanggal_terbit ? $item->tanggal_terbit->format('d M Y') : '-'); ?>

                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                                            <?php echo e($item->penerbit ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark rounded-pill px-3 py-2">
                                            <?php echo e($item->jenis ?? '-'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php if($item->file): ?>
                                            <a href="<?php echo e(asset('storage/'.$item->file)); ?>" 
                                               target="_blank"
                                               class="btn btn-sm btn-outline-primary rounded-pill shadow-sm">
                                                <i class="fas fa-eye me-1"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        Tidak ada regulasi ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="mt-4">
                    <?php echo e($regulasi->appends(request()->query())->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>


<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .animated-gradient {
        background: linear-gradient(90deg, #fff 0%, #a0d4ff 30%, #fff 60%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: floatTitle 6s ease-in-out infinite;
    }
    @keyframes floatTitle { 0%{transform:translateY(0)} 50%{transform:translateY(-4px)} 100%{transform:translateY(0)} }
    #regulationTable thead {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }
    .card { border-radius: 1.5rem; transition: 0.25s; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(0,123,255,0.15); }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\project-pwm-final\resources\views/noauth/regulasi/index.blade.php ENDPATH**/ ?>