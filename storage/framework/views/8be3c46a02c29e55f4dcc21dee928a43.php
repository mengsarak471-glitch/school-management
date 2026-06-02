

<?php $__env->startPush('styles'); ?>
<style>
/* ── CSS Variables ── */
:root {
    --lr-bg:       #0F172A;
    --lr-card:     #1E293B;
    --lr-border:   #334155;
    --lr-primary:  #6366F1;
    --lr-success:  #10B981;
    --lr-danger:   #EF4444;
    --lr-warning:  #F59E0B;
    --lr-text:     #F8FAFC;
    --lr-muted:    #94A3B8;
    --lr-hover:    #263548;
}

/* ── Base ── */
.lr-section { background: var(--lr-bg); min-height: 100vh; padding: 24px 0; }
.lr-card {
    background: var(--lr-card);
    border: 1px solid var(--lr-border);
    border-radius: 16px;
    transition: all 0.2s ease;
    color: var(--lr-text);
}

/* ── Stats bar ── */
.lr-stat-box {
    background: var(--lr-card);
    border: 1px solid var(--lr-border);
    border-radius: 14px;
    padding: 16px 20px;
    display: flex; align-items: center; gap: 14px;
}
.lr-stat-box .stat-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; flex-shrink: 0;
}
.lr-stat-box .stat-val { font-size: 1.4rem; font-weight: 800; color: var(--lr-text); line-height: 1; }
.lr-stat-box .stat-lbl { font-size: 0.72rem; color: var(--lr-muted); text-transform: uppercase; letter-spacing: 0.5px; margin-top: 3px; }

/* ── Search bar ── */
.lr-search-bar {
    background: var(--lr-card);
    border: 1px solid var(--lr-border);
    border-radius: 14px;
    padding: 14px 20px;
    margin-bottom: 20px;
}
.lr-search-bar .form-control,
.lr-search-bar .form-select {
    background: #0F172A !important;
    border: 1px solid var(--lr-border) !important;
    color: var(--lr-text) !important;
    border-radius: 10px;
}
.lr-search-bar .form-control:focus,
.lr-search-bar .form-select:focus {
    border-color: var(--lr-primary) !important;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.2) !important;
}
.lr-search-bar .form-control::placeholder { color: #475569 !important; }

/* ── Breadcrumb ── */
.lr-breadcrumb {
    background: var(--lr-card);
    border: 1px solid var(--lr-border);
    border-radius: 12px;
    padding: 10px 16px;
    margin-bottom: 16px;
    font-size: 0.82rem;
}
.lr-breadcrumb a { color: var(--lr-primary); text-decoration: none; }
.lr-breadcrumb a:hover { text-decoration: underline; }
.lr-breadcrumb .separator { color: var(--lr-muted); margin: 0 8px; }
.lr-breadcrumb .current { color: var(--lr-text); font-weight: 600; }

/* ── Folder Grid ── */
.folder-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 14px; margin-bottom: 24px; }

.folder-card {
    background: var(--lr-card);
    border: 1.5px solid var(--lr-border);
    border-radius: 14px;
    padding: 18px 16px;
    cursor: pointer;
    transition: all 0.18s;
    text-decoration: none;
    display: flex; flex-direction: column; align-items: center; text-align: center;
    position: relative;
}
.folder-card:hover {
    border-color: var(--lr-primary);
    background: rgba(99,102,241,0.06);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(99,102,241,0.15);
}
.folder-card .fi { font-size: 2.2rem; margin-bottom: 10px; }
.folder-card .fn { font-size: 0.85rem; font-weight: 600; color: var(--lr-text); line-height: 1.3; margin-bottom: 4px; word-break: break-word; }
.folder-card .fc { font-size: 0.72rem; color: var(--lr-muted); }
.folder-card .folder-menu {
    position: absolute; top: 8px; right: 8px;
    opacity: 0; transition: opacity 0.15s;
}
.folder-card:hover .folder-menu { opacity: 1; }
.folder-menu-btn {
    width: 26px; height: 26px; border-radius: 6px;
    background: rgba(99,102,241,0.15);
    border: 1px solid rgba(99,102,241,0.3);
    color: #A5B4FC; display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; cursor: pointer; transition: all 0.15s;
}
.folder-menu-btn:hover { background: var(--lr-primary); color: white; }

/* ── Document Table ── */
.doc-table { width: 100%; border-collapse: separate; border-spacing: 0; }
.doc-table thead th {
    background: #131E2E;
    color: var(--lr-muted);
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--lr-border);
}
.doc-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #1E2D3E;
    color: var(--lr-text);
    font-size: 0.875rem;
    vertical-align: middle;
}
.doc-table tbody tr:hover td { background: var(--lr-hover); }
.doc-table tbody tr:last-child td { border-bottom: none; }

/* File type icon */
.file-icon-box {
    width: 38px; height: 38px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; flex-shrink: 0;
}

/* Action buttons in table */
.doc-action-btn {
    width: 32px; height: 32px; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.85rem; cursor: pointer; transition: all 0.15s;
    border: 1px solid var(--lr-border); text-decoration: none;
    background: transparent; color: var(--lr-muted);
}
.doc-action-btn:hover { background: rgba(99,102,241,0.1); border-color: var(--lr-primary); color: #A5B4FC; }
.doc-action-btn.danger:hover { background: rgba(239,68,68,0.1); border-color: var(--lr-danger); color: #F87171; }
.doc-action-btn.success:hover { background: rgba(16,185,129,0.1); border-color: var(--lr-success); color: #34D399; }

/* Upload zone */
.upload-zone {
    border: 2px dashed var(--lr-border);
    border-radius: 14px; padding: 32px 20px;
    text-align: center; cursor: pointer;
    transition: all 0.2s; background: transparent;
    color: var(--lr-muted);
}
.upload-zone:hover, .upload-zone.drag-over {
    border-color: var(--lr-primary);
    background: rgba(99,102,241,0.05);
    color: #A5B4FC;
}

/* Modal dark */
.modal-dark .modal-content {
    background: var(--lr-card);
    border: 1px solid var(--lr-border);
    border-radius: 20px;
    color: var(--lr-text);
}
.modal-dark .modal-header {
    background: linear-gradient(135deg, #6366F1, #8B5CF6);
    border-radius: 19px 19px 0 0;
    border-bottom: none;
}
.modal-dark .modal-title { color: white; font-weight: 700; }
.modal-dark .btn-close { filter: invert(1); }
.modal-dark .modal-footer { border-color: var(--lr-border); }
.modal-dark .form-control,
.modal-dark .form-select {
    background: #0F172A !important;
    border: 1px solid var(--lr-border) !important;
    color: var(--lr-text) !important;
    border-radius: 10px;
}
.modal-dark .form-control:focus,
.modal-dark .form-select:focus {
    border-color: var(--lr-primary) !important;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.2) !important;
}
.modal-dark .form-control::placeholder { color: #475569 !important; }
.modal-dark label { color: var(--lr-muted); font-size: 0.82rem; font-weight: 600; }

/* Pill buttons */
.btn-lr {
    padding: 9px 18px; border-radius: 10px; font-weight: 600;
    font-size: 0.85rem; border: none; cursor: pointer;
    display: inline-flex; align-items: center; gap: 7px;
    transition: all 0.18s; text-decoration: none;
}
.btn-lr-primary { background: var(--lr-primary); color: white; }
.btn-lr-primary:hover { background: #4F46E5; color: white; box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
.btn-lr-ghost { background: rgba(99,102,241,0.1); color: #A5B4FC; border: 1px solid rgba(99,102,241,0.25); }
.btn-lr-ghost:hover { background: rgba(99,102,241,0.2); color: #C7D2FE; }
.btn-lr-danger { background: rgba(239,68,68,0.1); color: #F87171; border: 1px solid rgba(239,68,68,0.25); }
.btn-lr-danger:hover { background: var(--lr-danger); color: white; }

/* Section header */
.section-title {
    font-size: 0.72rem; font-weight: 700; color: var(--lr-muted);
    text-transform: uppercase; letter-spacing: 1px;
    display: flex; align-items: center; gap: 8px; margin-bottom: 14px;
}

/* Empty state */
.empty-state {
    text-align: center; padding: 48px 20px;
    color: var(--lr-muted);
}
.empty-state i { font-size: 3rem; opacity: 0.25; display: block; margin-bottom: 12px; }

/* Subject tag */
.subject-tag {
    font-size: 0.7rem; padding: 2px 8px; border-radius: 6px;
    font-weight: 600;
}

@media(max-width:768px) {
    .folder-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
    .doc-table thead th:nth-child(4),
    .doc-table tbody td:nth-child(4) { display: none; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="lr-section">
<div class="container-fluid" style="max-width:1300px;">

    
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h3 class="mb-1" style="color:var(--lr-text);font-weight:700;">
                <i class="bi bi-folder2-open me-2" style="color:var(--lr-primary);"></i>ធនធានសិក្សា
            </h3>
            <p class="mb-0" style="color:var(--lr-muted);font-size:0.875rem;">
                ជ្រើស រក្សាទុក និងចែករំលែកឯកសារសិក្សា
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn-lr btn-lr-ghost" data-bs-toggle="modal" data-bs-target="#folderModal">
                <i class="bi bi-folder-plus"></i> ថតថ្មី
            </button>
            <button class="btn-lr btn-lr-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload-fill"></i> បង្ហោះឯកសារ
            </button>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <?php $__currentLoopData = [
            ['icon'=>'bi-folder-fill',    'color'=>'#6366F1', 'bg'=>'rgba(99,102,241,0.15)',  'val'=>$stats['total_folders'],   'lbl'=>'ថតសរុប'],
            ['icon'=>'bi-files',           'color'=>'#10B981', 'bg'=>'rgba(16,185,129,0.15)',  'val'=>$stats['total_documents'], 'lbl'=>'ឯកសារ'],
            ['icon'=>'bi-download',        'color'=>'#F59E0B', 'bg'=>'rgba(245,158,11,0.15)',  'val'=>$stats['total_downloads'], 'lbl'=>'ការទាញយក'],
            ['icon'=>'bi-clock-history',   'color'=>'#8B5CF6', 'bg'=>'rgba(139,92,246,0.15)', 'val'=>$stats['recent_uploads'],  'lbl'=>'ថ្ងៃ 7 ចុងក្រោយ'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-6 col-md-3">
            <div class="lr-stat-box">
                <div class="stat-icon" style="background:<?php echo e($s['bg']); ?>;">
                    <i class="bi <?php echo e($s['icon']); ?>" style="color:<?php echo e($s['color']); ?>;"></i>
                </div>
                <div>
                    <div class="stat-val"><?php echo e(number_format($s['val'])); ?></div>
                    <div class="stat-lbl"><?php echo e($s['lbl']); ?></div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="lr-search-bar">
        <form method="GET" action="<?php echo e(route('resources.index')); ?>" class="row g-2 align-items-center">
            <input type="hidden" name="folder_id" value="<?php echo e($folderId); ?>">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text" style="background:#0F172A;border:1px solid var(--lr-border);color:var(--lr-muted);">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control"
                           placeholder="ស្វែងរកឯកសារ..." value="<?php echo e($search); ?>">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="type" class="form-select" onchange="this.form.submit()">
                    <option value="">-- ប្រភេទ --</option>
                    <?php $__currentLoopData = ['pdf'=>'PDF','docx'=>'Word','pptx'=>'PowerPoint','xlsx'=>'Excel','jpg'=>'រូបភាព']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v=>$l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($v); ?>" <?php echo e(request('type')==$v?'selected':''); ?>><?php echo e($l); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <button type="submit" class="btn-lr btn-lr-primary w-100">
                    <i class="bi bi-funnel-fill"></i> Filter
                </button>
            </div>
            <?php if($search || request('type')): ?>
            <div class="col-6 col-md-2">
                <a href="<?php echo e(route('resources.index', ['folder_id'=>$folderId])); ?>" class="btn-lr btn-lr-ghost w-100">
                    <i class="bi bi-x-circle"></i> Clear
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>

    
    <?php if(count($breadcrumbs) > 0): ?>
    <div class="lr-breadcrumb d-flex align-items-center flex-wrap">
        <i class="bi bi-folder-fill me-2" style="color:var(--lr-primary);"></i>
        <a href="<?php echo e(route('resources.index')); ?>">ធនធានទាំងអស់</a>
        <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $crumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <span class="separator">/</span>
            <?php if(!$loop->last): ?>
                <a href="<?php echo e(route('resources.index', ['folder_id'=>$crumb->id])); ?>"><?php echo e($crumb->name); ?></a>
            <?php else: ?>
                <span class="current"><?php echo e($crumb->name); ?></span>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    
    <?php if($folders->count() > 0): ?>
    <div class="section-title"><i class="bi bi-folder-fill" style="color:var(--lr-warning);"></i> ថត (<?php echo e($folders->count()); ?>)</div>
    <div class="folder-grid">
        <?php $__currentLoopData = $folders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $folder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('resources.index', ['folder_id'=>$folder->id])); ?>" class="folder-card" style="border-top:3px solid <?php echo e($folder->color); ?>;">
            <div class="folder-menu" onclick="event.preventDefault();">
                <div class="dropdown">
                    <div class="folder-menu-btn" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end" style="background:#1E293B;border:1px solid #334155;border-radius:10px;">
                        <li>
                            <button class="dropdown-item" style="color:#94A3B8;"
                                    onclick="editFolder(<?php echo e($folder->id); ?>, '<?php echo e(addslashes($folder->name)); ?>', '<?php echo e(addslashes($folder->description)); ?>', '<?php echo e($folder->icon); ?>', '<?php echo e($folder->color); ?>', <?php echo e($folder->subject_id ?? 'null'); ?>)">
                                <i class="bi bi-pencil me-2"></i>កែប្រែ
                            </button>
                        </li>
                        <li><hr class="dropdown-divider" style="border-color:#334155;"></li>
                        <li>
                            <form action="<?php echo e(route('resources.folders.destroy', $folder)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="dropdown-item text-danger"
                                        onclick="return confirm('លុបថត <?php echo e($folder->name); ?>?')">
                                    <i class="bi bi-trash me-2"></i>លុប
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="fi"><i class="bi <?php echo e($folder->icon); ?>" style="color:<?php echo e($folder->color); ?>;"></i></div>
            <div class="fn"><?php echo e($folder->name); ?></div>
            <div class="fc">
                <?php echo e($folder->documents_count); ?> ឯកសារ
                <?php if($folder->subject): ?>
                    · <span class="subject-tag" style="background:rgba(99,102,241,0.15);color:#A5B4FC;"><?php echo e($folder->subject->name); ?></span>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        
        <button class="folder-card" style="border-style:dashed;cursor:pointer;"
                data-bs-toggle="modal" data-bs-target="#folderModal">
            <div class="fi"><i class="bi bi-folder-plus" style="color:var(--lr-muted);"></i></div>
            <div class="fn" style="color:var(--lr-muted);">ថតថ្មី</div>
        </button>
    </div>
    <?php endif; ?>

    
    <div class="section-title"><i class="bi bi-files" style="color:var(--lr-primary);"></i>
        ឯកសារ (<?php echo e($documents->total()); ?>)
    </div>

    <div class="lr-card" style="overflow:hidden;">
        <?php if($documents->count() > 0): ?>
        <div style="overflow-x:auto;">
        <table class="doc-table">
            <thead>
                <tr>
                    <th style="width:42px;"></th>
                    <th>ចំណងជើង</th>
                    <th>ប្រភេទ</th>
                    <th>ទំហំ</th>
                    <th>ថ្ងៃបង្ហោះ</th>
                    <th>ទាញយក</th>
                    <th style="width:120px; text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <div class="file-icon-box" style="background:<?php echo e($doc->type_color); ?>20;">
                            <i class="bi <?php echo e($doc->type_icon); ?>" style="color:<?php echo e($doc->type_color); ?>;"></i>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;line-height:1.3;"><?php echo e($doc->title); ?></div>
                        <?php if($doc->description): ?>
                            <div style="font-size:0.75rem;color:var(--lr-muted);"><?php echo e(Str::limit($doc->description,60)); ?></div>
                        <?php endif; ?>
                        <?php if($doc->uploader): ?>
                            <div style="font-size:0.72rem;color:#475569;margin-top:2px;">
                                <i class="bi bi-person me-1"></i><?php echo e($doc->uploader->name); ?>

                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="background:<?php echo e($doc->type_color); ?>20;color:<?php echo e($doc->type_color); ?>;
                                     border:1px solid <?php echo e($doc->type_color); ?>40;
                                     border-radius:6px;padding:2px 8px;font-size:0.72rem;font-weight:700;">
                            <?php echo e(strtoupper($doc->file_type)); ?>

                        </span>
                    </td>
                    <td style="color:var(--lr-muted);font-size:0.82rem;"><?php echo e($doc->file_size_formatted); ?></td>
                    <td style="color:var(--lr-muted);font-size:0.82rem;">
                        <?php echo e($doc->created_at->format('d/m/Y')); ?>

                    </td>
                    <td>
                        <span style="font-size:0.8rem;color:var(--lr-muted);">
                            <i class="bi bi-download me-1"></i><?php echo e(number_format($doc->download_count)); ?>

                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <?php if($doc->is_previewable): ?>
                            <a href="<?php echo e(route('resources.preview', $doc)); ?>" target="_blank"
                               class="doc-action-btn" title="Preview PDF">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('resources.download', $doc)); ?>"
                               class="doc-action-btn success" title="Download">
                                <i class="bi bi-download"></i>
                            </a>
                            <button class="doc-action-btn" title="Rename"
                                    onclick="renameDoc(<?php echo e($doc->id); ?>, '<?php echo e(addslashes($doc->title)); ?>', '<?php echo e(addslashes($doc->description)); ?>')">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="doc-action-btn" title="Move"
                                    onclick="moveDoc(<?php echo e($doc->id); ?>, <?php echo e($doc->folder_id ?? 'null'); ?>)">
                                <i class="bi bi-arrows-move"></i>
                            </button>
                            <form action="<?php echo e(route('resources.documents.destroy', $doc)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="doc-action-btn danger" title="Delete"
                                        onclick="return confirm('លុបឯកសារ <?php echo e(addslashes($doc->title)); ?>?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <?php if($documents->hasPages()): ?>
        <div style="padding:14px 16px;border-top:1px solid var(--lr-border);">
            <?php echo e($documents->links()); ?>

        </div>
        <?php endif; ?>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-folder-x"></i>
            <h6 style="color:#475569;margin-bottom:8px;">មិនទាន់មានឯកសារ</h6>
            <p style="font-size:0.875rem;margin-bottom:16px;">
                <?php echo e($search ? 'រកមិនឃើញ "'.$search.'"' : 'ចុច "បង្ហោះឯកសារ" ដើម្បីចាប់ផ្ដើម'); ?>

            </p>
            <button class="btn-lr btn-lr-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-cloud-upload-fill"></i> បង្ហោះឯកសារ
            </button>
        </div>
        <?php endif; ?>
    </div>

</div>
</div>


<div class="modal fade modal-dark" id="folderModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="folderModalTitle">
                    <i class="bi bi-folder-plus me-2"></i>ថតថ្មី
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="folderForm" method="POST" action="<?php echo e(route('resources.folders.store')); ?>">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="_method" id="folderMethod" value="POST">
                <input type="hidden" name="parent_id" value="<?php echo e($folderId); ?>">
                <div class="modal-body" style="padding:24px;">
                    <div class="mb-3">
                        <label>ឈ្មោះថត *</label>
                        <input type="text" name="name" id="folderName" class="form-control"
                               placeholder="ឧ. Mathematics Chapter 1" required>
                    </div>
                    <div class="mb-3">
                        <label>ការពិពណ៌នា</label>
                        <textarea name="description" id="folderDesc" class="form-control" rows="2"
                                  placeholder="ពិពណ៌នាអំពីថត..."></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Icon (Bootstrap Icons)</label>
                            <select name="icon" id="folderIcon" class="form-select">
                                <?php $__currentLoopData = [
                                    'bi-folder-fill'           => 'ថតទូទៅ',
                                    'bi-book-fill'             => 'សៀវភៅ',
                                    'bi-journal-text'          => 'ជីតសំគាល់',
                                    'bi-file-earmark-pdf-fill' => 'PDF',
                                    'bi-pencil-square'         => 'ប្រឡង',
                                    'bi-house-door-fill'       => 'ផ្ទះការ',
                                    'bi-trophy-fill'           => 'Final Exam',
                                    'bi-calculator-fill'       => 'គណិត',
                                    'bi-flask-fill'            => 'វិទ្យាសាស្ត្រ',
                                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($icon); ?>"><?php echo e($lbl); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>ពណ៌</label>
                            <input type="color" name="color" id="folderColor" class="form-control form-control-color w-100"
                                   value="#6366F1" style="height:42px;">
                        </div>
                        <div class="col-md-3">
                            <label>Preview</label>
                            <div style="height:42px;display:flex;align-items:center;justify-content:center;background:#0F172A;border-radius:10px;border:1px solid #334155;">
                                <i class="bi bi-folder-fill" id="folderIconPreview" style="font-size:1.5rem;color:#6366F1;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label>មុខវិជ្ជា</label>
                        <select name="subject_id" id="folderSubject" class="form-select">
                            <option value="">-- ជ្រើស --</option>
                            <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sub->id); ?>"><?php echo e($sub->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:#334155;">
                    <button type="button" class="btn-lr btn-lr-ghost" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn-lr btn-lr-primary">
                        <i class="bi bi-check-circle me-1"></i>រក្សាទុក
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade modal-dark" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-cloud-upload-fill me-2"></i>បង្ហោះឯកសារ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('resources.documents.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body" style="padding:24px;">

                    
                    <div class="upload-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                        <i class="bi bi-cloud-upload" style="font-size:2.5rem;display:block;margin-bottom:10px;"></i>
                        <div style="font-size:0.9rem;font-weight:600;" id="dropText">ចុចឬទាញឯកសារទីនេះ</div>
                        <div style="font-size:0.75rem;margin-top:6px;">PDF, Word, PowerPoint, Excel, រូបភាព · អតិបរមា 50MB</div>
                    </div>
                    <input type="file" id="fileInput" name="file" class="d-none"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.webp"
                           required onchange="fileSelected(this)">

                    <div class="row g-3 mt-2">
                        <div class="col-12">
                            <label>ចំណងជើង *</label>
                            <input type="text" name="title" id="docTitle" class="form-control"
                                   placeholder="ចំណងជើងឯកសារ" required>
                        </div>
                        <div class="col-12">
                            <label>ការពិពណ៌នា</label>
                            <textarea name="description" class="form-control" rows="2"
                                      placeholder="ពិពណ៌នា..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label>ថត (ជ្រើសរើស)</label>
                            <select name="folder_id" class="form-select">
                                <option value="">-- Root --</option>
                                <?php $__currentLoopData = \App\Models\Folder::roots()->with('children')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($f->id); ?>" <?php echo e($folderId==$f->id?'selected':''); ?>>
                                        📁 <?php echo e($f->name); ?>

                                    </option>
                                    <?php $__currentLoopData = $f->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($cf->id); ?>" <?php echo e($folderId==$cf->id?'selected':''); ?>>
                                            &nbsp;&nbsp;&nbsp;└ <?php echo e($cf->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_public" value="1" checked>
                                <label class="form-check-label">សាធារណៈ</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:#334155;">
                    <button type="button" class="btn-lr btn-lr-ghost" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn-lr btn-lr-primary">
                        <i class="bi bi-upload me-1"></i>បង្ហោះ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade modal-dark" id="renameModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>ប្ដូរឈ្មោះ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="renameForm" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="modal-body" style="padding:24px;">
                    <div class="mb-3">
                        <label>ចំណងជើងថ្មី *</label>
                        <input type="text" name="title" id="renameTitle" class="form-control" required>
                    </div>
                    <div>
                        <label>ការពិពណ៌នា</label>
                        <textarea name="description" id="renameDesc" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-color:#334155;">
                    <button type="button" class="btn-lr btn-lr-ghost" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn-lr btn-lr-primary"><i class="bi bi-check me-1"></i>រក្សាទុក</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade modal-dark" id="moveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-arrows-move me-2"></i>ផ្លាស់ប្ដូរ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="moveForm" method="POST">
                <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                <div class="modal-body" style="padding:24px;">
                    <label>ជ្រើសថតគោលដៅ</label>
                    <select name="folder_id" class="form-select mt-2">
                        <option value="">-- Root (គ្មានថត) --</option>
                        <?php $__currentLoopData = \App\Models\Folder::roots()->with('children')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($f->id); ?>">📁 <?php echo e($f->name); ?></option>
                            <?php $__currentLoopData = $f->children; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($cf->id); ?>">&nbsp;&nbsp;&nbsp;└ <?php echo e($cf->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="modal-footer" style="border-color:#334155;">
                    <button type="button" class="btn-lr btn-lr-ghost" data-bs-dismiss="modal">បោះបង់</button>
                    <button type="submit" class="btn-lr btn-lr-primary"><i class="bi bi-arrows-move me-1"></i>ផ្លាស់ប្ដូរ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
/* ── Folder icon/color preview ── */
document.getElementById('folderIcon').addEventListener('change', function() {
    const prev = document.getElementById('folderIconPreview');
    prev.className = 'bi ' + this.value;
    prev.style.fontSize = '1.5rem';
});
document.getElementById('folderColor').addEventListener('input', function() {
    document.getElementById('folderIconPreview').style.color = this.value;
});

/* ── Edit folder ── */
function editFolder(id, name, desc, icon, color, subjectId) {
    document.getElementById('folderModalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>កែប្រែថត';
    const form = document.getElementById('folderForm');
    form.action = '/resources/folders/' + id;
    document.getElementById('folderMethod').value = 'PUT';
    document.getElementById('folderName').value = name;
    document.getElementById('folderDesc').value = desc;
    document.getElementById('folderIcon').value = icon;
    document.getElementById('folderColor').value = color;
    if (subjectId) document.getElementById('folderSubject').value = subjectId;
    const prev = document.getElementById('folderIconPreview');
    prev.className = 'bi ' + icon;
    prev.style.color = color;
    new bootstrap.Modal(document.getElementById('folderModal')).show();
}

/* ── Rename document ── */
function renameDoc(id, title, desc) {
    document.getElementById('renameForm').action = '/resources/documents/' + id + '/rename';
    document.getElementById('renameTitle').value = title;
    document.getElementById('renameDesc').value  = desc;
    new bootstrap.Modal(document.getElementById('renameModal')).show();
}

/* ── Move document ── */
function moveDoc(id, currentFolderId) {
    document.getElementById('moveForm').action = '/resources/documents/' + id + '/move';
    if (currentFolderId) {
        const sel = document.querySelector('#moveModal select[name="folder_id"]');
        if (sel) sel.value = currentFolderId;
    }
    new bootstrap.Modal(document.getElementById('moveModal')).show();
}

/* ── File drop zone ── */
const dropZone = document.getElementById('dropZone');
const fileInput = document.getElementById('fileInput');
const dropText  = document.getElementById('dropText');
const docTitle  = document.getElementById('docTitle');

dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
dropZone.addEventListener('drop', e => {
    e.preventDefault();
    dropZone.classList.remove('drag-over');
    const dt = new DataTransfer();
    dt.items.add(e.dataTransfer.files[0]);
    fileInput.files = dt.files;
    fileSelected(fileInput);
});

function fileSelected(input) {
    if (input.files.length > 0) {
        const f = input.files[0];
        const size = f.size < 1048576 ? Math.round(f.size/1024)+'KB' : Math.round(f.size/1048576*10)/10+'MB';
        dropText.textContent = '✅ ' + f.name + ' (' + size + ')';
        dropZone.style.borderColor = '#10B981';
        // Auto-fill title from filename
        if (!docTitle.value) {
            docTitle.value = f.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
        }
    }
}

/* ── Reset folder modal on close ── */
document.getElementById('folderModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('folderModalTitle').innerHTML = '<i class="bi bi-folder-plus me-2"></i>ថតថ្មី';
    document.getElementById('folderForm').action = '<?php echo e(route("resources.folders.store")); ?>';
    document.getElementById('folderMethod').value = 'POST';
    document.getElementById('folderName').value = '';
    document.getElementById('folderDesc').value  = '';
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Testing_code\resources\views/resources/index.blade.php ENDPATH**/ ?>