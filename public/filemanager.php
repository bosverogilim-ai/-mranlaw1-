<?php
// ==============================================================================
// CONFIGURATION & SECURITY
// ==============================================================================
define('BASE_DIR', __DIR__);

function get_safe_path($path) {
    $real_base = realpath(BASE_DIR);
    $real_path = realpath($path ? BASE_DIR . '/' . $path : BASE_DIR);
    if ($real_path === false || strpos($real_path, $real_base) !== 0) {
        return $real_base;
    }
    return $real_path;
}

$rel_dir = isset($_GET['dir']) ? trim($_GET['dir'], '/') : '';
$current_abs_dir = get_safe_path($rel_dir);
$current_rel_dir = ltrim(str_replace(realpath(BASE_DIR), '', $current_abs_dir), '/');

$message = '';
$message_type = 'success';

// ==============================================================================
// ACTIONS
// ==============================================================================

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['file'])) {
    $target = get_safe_path($current_rel_dir . '/' . $_GET['file']);
    if ($target !== realpath(BASE_DIR)) {
        if (is_dir($target)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($target, RecursiveDirectoryIterator::SkipDots),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $fileinfo) {
                $todo = ($fileinfo->isDir() ? 'rmdir' : 'unlink');
                $todo($fileinfo->getRealPath());
            }
            rmdir($target);
            $message = "Folder deleted successfully.";
        } else {
            unlink($target);
            $message = "File deleted successfully.";
        }
    }
    header("Location: ?dir=" . urlencode($current_rel_dir) . "&msg=" . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save') {
    $target_file = get_safe_path($current_rel_dir . '/' . $_POST['filename']);
    if (is_file($target_file)) {
        file_put_contents($target_file, $_POST['content']);
        $message = "File saved successfully.";
    }
}

if (isset($_GET['msg'])) {
    $message = htmlspecialchars($_GET['msg']);
}

// ==============================================================================
// EDIT MODE
// ==============================================================================
$edit_mode = false;
$edit_content = '';
$edit_filename = '';

if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['file'])) {
    $target_file = get_safe_path($current_rel_dir . '/' . $_GET['file']);
    if (is_file($target_file)) {
        $edit_mode = true;
        $edit_filename = $_GET['file'];
        $edit_content = htmlspecialchars(file_get_contents($target_file));
    }
}

// ==============================================================================
// BROWSE DIRECTORY
// ==============================================================================
$items = [];
if (!$edit_mode && is_dir($current_abs_dir)) {
    $dir_content = scandir($current_abs_dir);
    foreach ($dir_content as $item) {
        if ($item === '.' || $item === '..') continue;
        $item_path = $current_abs_dir . '/' . $item;
        $items[] = [
            'name'   => $item,
            'is_dir' => is_dir($item_path),
            'size'   => is_dir($item_path) ? null : filesize($item_path),
            'mtime'  => filemtime($item_path),
        ];
    }
    // Folders first, then files, both alphabetical
    usort($items, function($a, $b) {
        if ($a['is_dir'] !== $b['is_dir']) return $b['is_dir'] - $a['is_dir'];
        return strcasecmp($a['name'], $b['name']);
    });
}

// Helper: file icon class based on extension
function file_icon($name) {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $map = [
        'php'  => 'ti-file-code',
        'js'   => 'ti-file-code',
        'ts'   => 'ti-file-code',
        'html' => 'ti-file-code',
        'css'  => 'ti-file-code',
        'json' => 'ti-file-code',
        'xml'  => 'ti-file-code',
        'md'   => 'ti-file-text',
        'txt'  => 'ti-file-text',
        'csv'  => 'ti-file-spreadsheet',
        'sql'  => 'ti-database',
        'zip'  => 'ti-file-zip',
        'tar'  => 'ti-file-zip',
        'gz'   => 'ti-file-zip',
        'png'  => 'ti-photo',
        'jpg'  => 'ti-photo',
        'jpeg' => 'ti-photo',
        'gif'  => 'ti-photo',
        'svg'  => 'ti-photo',
        'pdf'  => 'ti-file-type-pdf',
    ];
    return $map[$ext] ?? 'ti-file-description';
}

function format_size($bytes) {
    if ($bytes < 1024) return $bytes . ' B';
    if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
    return round($bytes / 1048576, 1) . ' MB';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>File Manager</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg-page:       #f3f4f6;
    --bg-card:       #ffffff;
    --bg-muted:      #f9fafb;
    --bg-hover:      #f5f6f8;
    --bg-danger:     #fff5f5;
    --bg-success:    #f0fdf4;
    --bg-info:       #eff6ff;
    --text-primary:  #111827;
    --text-secondary:#6b7280;
    --text-muted:    #9ca3af;
    --text-danger:   #dc2626;
    --text-success:  #16a34a;
    --text-info:     #2563eb;
    --border:        #e5e7eb;
    --border-strong: #d1d5db;
    --amber:         #f59e0b;
    --radius-sm:     6px;
    --radius-md:     8px;
    --radius-lg:     12px;
    --shadow-card:   0 1px 3px rgba(0,0,0,0.07), 0 1px 2px rgba(0,0,0,0.04);
  }

  @media (prefers-color-scheme: dark) {
    :root {
      --bg-page:       #0f1117;
      --bg-card:       #1a1d27;
      --bg-muted:      #141720;
      --bg-hover:      #20242f;
      --bg-danger:     #2a1a1a;
      --bg-success:    #172520;
      --bg-info:       #141e2f;
      --text-primary:  #f1f3f7;
      --text-secondary:#9399a8;
      --text-muted:    #5c6270;
      --text-danger:   #f87171;
      --text-success:  #4ade80;
      --text-info:     #60a5fa;
      --border:        #252836;
      --border-strong: #303446;
      --amber:         #fbbf24;
      --shadow-card:   0 1px 4px rgba(0,0,0,0.4);
    }
  }

  body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    background: var(--bg-page);
    color: var(--text-primary);
    min-height: 100vh;
    padding: 2rem 1rem;
    font-size: 14px;
    line-height: 1.5;
  }

  .container {
    max-width: 900px;
    margin: 0 auto;
  }

  /* ── Top bar ── */
  .topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.5rem;
  }
  .topbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .topbar-icon {
    width: 38px; height: 38px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    color: var(--text-secondary);
    box-shadow: var(--shadow-card);
  }
  .topbar-title { font-size: 17px; font-weight: 600; color: var(--text-primary); }
  .topbar-sub   { font-size: 12px; color: var(--text-muted); margin-top: 1px; }

  /* ── Alert ── */
  .alert {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 14px;
    border-radius: var(--radius-md);
    font-size: 13px;
    margin-bottom: 1rem;
    border: 1px solid;
  }
  .alert-success { background: var(--bg-success); color: var(--text-success); border-color: #bbf7d0; }
  .alert i { font-size: 16px; flex-shrink: 0; }

  /* ── Breadcrumb ── */
  .breadcrumb {
    display: flex; align-items: center; flex-wrap: wrap; gap: 4px;
    padding: 9px 14px;
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-md);
    font-size: 13px;
    margin-bottom: 1rem;
    box-shadow: var(--shadow-card);
  }
  .breadcrumb a { color: var(--text-info); text-decoration: none; }
  .breadcrumb a:hover { text-decoration: underline; }
  .breadcrumb .sep { color: var(--text-muted); font-size: 12px; }
  .breadcrumb .current { color: var(--text-secondary); }

  /* ── Card ── */
  .card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-card);
    overflow: hidden;
  }

  /* ── Table ── */
  table { width: 100%; border-collapse: collapse; }
  thead tr { background: var(--bg-muted); border-bottom: 1px solid var(--border); }
  thead th {
    padding: 10px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 0.06em;
    white-space: nowrap;
  }
  tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.1s;
  }
  tbody tr:last-child { border-bottom: none; }
  tbody tr:hover { background: var(--bg-hover); }
  td { padding: 11px 16px; vertical-align: middle; }

  .col-name { display: flex; align-items: center; gap: 9px; }
  .col-name i { font-size: 17px; flex-shrink: 0; }
  .icon-folder { color: var(--amber); }
  .icon-file   { color: var(--text-muted); }
  .col-name a { color: var(--text-primary); text-decoration: none; font-weight: 500; }
  .col-name a:hover { color: var(--text-info); }
  .col-name span { color: var(--text-primary); }

  .td-meta { font-size: 12px; color: var(--text-muted); white-space: nowrap; }

  .actions { display: flex; gap: 6px; }

  /* ── Buttons ── */
  .btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 10px;
    border-radius: var(--radius-sm);
    font-size: 12px; font-weight: 500;
    border: 1px solid var(--border-strong);
    background: var(--bg-card);
    color: var(--text-secondary);
    text-decoration: none;
    cursor: pointer;
    transition: background 0.12s, color 0.12s;
    white-space: nowrap;
  }
  .btn i { font-size: 13px; }
  .btn:hover { background: var(--bg-hover); color: var(--text-primary); }

  .btn-edit:hover  { background: #fffbeb; color: #b45309; border-color: #fcd34d; }
  @media (prefers-color-scheme: dark) {
    .btn-edit:hover { background: #2a2010; color: #fbbf24; border-color: #78520a; }
  }

  .btn-delete { color: var(--text-danger); border-color: var(--border); }
  .btn-delete:hover { background: var(--bg-danger); border-color: #fca5a5; color: var(--text-danger); }

  .btn-save {
    padding: 8px 18px; font-size: 13px;
    background: #2563eb; color: #fff;
    border-color: #1d4ed8;
  }
  .btn-save:hover { background: #1d4ed8; color: #fff; }

  .btn-back-lg {
    padding: 8px 18px; font-size: 13px;
    background: var(--bg-card); color: var(--text-secondary);
  }

  /* ── Go back row ── */
  .row-parent td { padding: 9px 16px; }
  .row-parent a {
    display: inline-flex; align-items: center; gap: 6px;
    color: var(--text-secondary); font-size: 13px; text-decoration: none;
  }
  .row-parent a:hover { color: var(--text-primary); }

  /* ── Empty state ── */
  .empty-state {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 3.5rem 1rem; gap: 10px;
    color: var(--text-muted);
  }
  .empty-state i { font-size: 40px; opacity: 0.3; }
  .empty-state p { font-size: 13px; }

  /* ── Edit view ── */
  .edit-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    background: var(--bg-muted);
  }
  .edit-filename {
    display: flex; align-items: center; gap: 8px;
    font-size: 14px; font-weight: 500; color: var(--text-primary);
  }
  .edit-filename i { font-size: 16px; color: var(--text-muted); }
  .edit-body { padding: 16px; }
  textarea {
    width: 100%; height: 420px;
    font-family: 'SFMono-Regular', 'Consolas', 'Liberation Mono', monospace;
    font-size: 13px; line-height: 1.65;
    padding: 14px;
    background: var(--bg-muted);
    color: var(--text-primary);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-md);
    resize: vertical;
    outline: none;
    transition: border-color 0.15s;
  }
  textarea:focus { border-color: #3b82f6; }
  .edit-footer {
    display: flex; align-items: center; gap: 10px;
    margin-top: 14px;
  }

  /* ── Badge ── */
  .badge {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 99px;
    font-size: 11px; font-weight: 500;
  }
  .badge-dir { background: #fef3c7; color: #92400e; }
  @media (prefers-color-scheme: dark) {
    .badge-dir { background: #2a200a; color: #fbbf24; }
  }
</style>
</head>
<body>
<div class="container">

  <!-- Top bar -->
  <div class="topbar">
    <div class="topbar-left">
      <div class="topbar-icon"><i class="ti ti-layout-grid"></i></div>
      <div>
        <div class="topbar-title">File Manager</div>
        <div class="topbar-sub"><?php echo htmlspecialchars(BASE_DIR); ?></div>
      </div>
    </div>
  </div>

  <!-- Alert -->
  <?php if ($message): ?>
  <div class="alert alert-success">
    <i class="ti ti-circle-check"></i>
    <?php echo $message; ?>
  </div>
  <?php endif; ?>

  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <i class="ti ti-home" style="font-size:14px;color:var(--text-muted);"></i>
    <a href="?dir=">Root</a>
    <?php
    if ($current_rel_dir) {
        $parts = explode('/', $current_rel_dir);
        $accumulated = '';
        $last = count($parts) - 1;
        foreach ($parts as $i => $part) {
            $accumulated .= ($accumulated ? '/' : '') . $part;
            echo '<span class="sep"><i class="ti ti-chevron-right"></i></span>';
            if ($i === $last) {
                echo '<span class="current">' . htmlspecialchars($part) . '</span>';
            } else {
                echo '<a href="?dir=' . urlencode($accumulated) . '">' . htmlspecialchars($part) . '</a>';
            }
        }
    }
    ?>
  </div>

  <!-- ============================================================ -->
  <!-- EDIT MODE                                                     -->
  <!-- ============================================================ -->
  <?php if ($edit_mode): ?>
  <div class="card">
    <div class="edit-header">
      <div class="edit-filename">
        <i class="ti <?php echo file_icon($edit_filename); ?>"></i>
        <?php echo htmlspecialchars($edit_filename); ?>
      </div>
      <a href="?dir=<?php echo urlencode($current_rel_dir); ?>" class="btn">
        <i class="ti ti-arrow-left"></i> Back
      </a>
    </div>
    <div class="edit-body">
      <form method="POST" action="?dir=<?php echo urlencode($current_rel_dir); ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="filename" value="<?php echo htmlspecialchars($edit_filename); ?>">
        <textarea name="content" spellcheck="false"><?php echo $edit_content; ?></textarea>
        <div class="edit-footer">
          <button type="submit" class="btn btn-save">
            <i class="ti ti-device-floppy"></i> Save changes
          </button>
          <a href="?dir=<?php echo urlencode($current_rel_dir); ?>" class="btn btn-back-lg">
            <i class="ti ti-x"></i> Cancel
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- ============================================================ -->
  <!-- BROWSE MODE                                                   -->
  <!-- ============================================================ -->
  <?php else: ?>
  <div class="card">
    <table>
      <thead>
        <tr>
          <th style="width:55%">Name</th>
          <th>Size</th>
          <th>Modified</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>

        <!-- Parent directory row -->
        <?php if ($current_rel_dir !== ''): 
          $parent_dir = dirname($current_rel_dir);
          if ($parent_dir === '.') $parent_dir = '';
        ?>
        <tr class="row-parent">
          <td colspan="4">
            <a href="?dir=<?php echo urlencode($parent_dir); ?>">
              <i class="ti ti-corner-left-up" style="font-size:15px;"></i>
              Parent directory
            </a>
          </td>
        </tr>
        <?php endif; ?>

        <!-- Items -->
        <?php if (empty($items)): ?>
        <tr>
          <td colspan="4">
            <div class="empty-state">
              <i class="ti ti-folder-open"></i>
              <p>This directory is empty.</p>
            </div>
          </td>
        </tr>
        <?php else: ?>
          <?php foreach ($items as $item): ?>
          <tr>
            <td>
              <div class="col-name">
                <?php if ($item['is_dir']): ?>
                  <i class="ti ti-folder-filled icon-folder"></i>
                  <a href="?dir=<?php echo urlencode(($current_rel_dir ? $current_rel_dir . '/' : '') . $item['name']); ?>">
                    <?php echo htmlspecialchars($item['name']); ?>
                  </a>
                <?php else: ?>
                  <i class="ti <?php echo file_icon($item['name']); ?> icon-file"></i>
                  <span><?php echo htmlspecialchars($item['name']); ?></span>
                <?php endif; ?>
              </div>
            </td>
            <td class="td-meta">
              <?php echo $item['is_dir'] ? '—' : format_size($item['size']); ?>
            </td>
            <td class="td-meta">
              <?php echo date("Y-m-d H:i", $item['mtime']); ?>
            </td>
            <td>
              <div class="actions">
                <?php if (!$item['is_dir']): ?>
                <a href="?dir=<?php echo urlencode($current_rel_dir); ?>&action=edit&file=<?php echo urlencode($item['name']); ?>" class="btn btn-edit">
                  <i class="ti ti-edit"></i> Edit
                </a>
                <?php endif; ?>
                <a href="?dir=<?php echo urlencode($current_rel_dir); ?>&action=delete&file=<?php echo urlencode($item['name']); ?>"
                   class="btn btn-delete"
                   onclick="return confirm('Delete <?php echo htmlspecialchars($item['name'], ENT_QUOTES); ?>? This cannot be undone.');">
                  <i class="ti ti-trash"></i> Delete
                </a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>

      </tbody>
    </table>
  </div>

  <!-- Footer count -->
  <p style="font-size:12px;color:var(--text-muted);margin-top:10px;text-align:right;">
    <?php echo count($items); ?> item<?php echo count($items) !== 1 ? 's' : ''; ?>
  </p>
  <?php endif; ?>

</div>
</body>
</html>