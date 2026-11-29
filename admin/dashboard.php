<?php
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        if (deleteImage($id)) {
            $message = 'Resim silindi.';
            $messageType = 'success';
        } else {
            $message = 'Resim silinemedi.';
            $messageType = 'error';
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'upload') {
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $age = isset($_POST['age']) ? $_POST['age'] : '';
        $height = isset($_POST['height']) ? $_POST['height'] : '';
        $weight = isset($_POST['weight']) ? $_POST['weight'] : '';
        $services = isset($_POST['services']) ? $_POST['services'] : '';
        $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
        $premium = isset($_POST['premium']) ? true : false;
        $vip = isset($_POST['vip']) ? true : false;
        $verified = isset($_POST['verified']) ? true : false;

        if (!isset($_FILES['image']) || empty($_FILES['image']['name'][0])) {
            $message = 'Resim seçin.';
            $messageType = 'error';
        } else {
            $uploadedFiles = array();
            $errors = array();

            foreach ($_FILES['image']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['image']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileData = array(
                        'name' => $_FILES['image']['name'][$key],
                        'type' => $_FILES['image']['type'][$key],
                        'tmp_name' => $tmp_name,
                        'error' => $_FILES['image']['error'][$key],
                        'size' => $_FILES['image']['size'][$key]
                    );
                    $result = uploadImage($fileData);
                    if ($result['success']) {
                        $uploadedFiles[] = $result['filename'];
                    } else {
                        $errors[] = $result['message'];
                    }
                }
            }

            if (!empty($uploadedFiles)) {
                addImage($uploadedFiles[0], $title, $description, $age, $height, $weight, '', $phone, $uploadedFiles, false, $vip, $verified);
                $message = 'Resimler eklendi.';
                $messageType = 'success';
            } else {
                $message = !empty($errors) ? implode(', ', $errors) : 'Resim yüklenemedi.';
                $messageType = 'error';
            }
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $title = isset($_POST['title']) ? $_POST['title'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $age = isset($_POST['age']) ? $_POST['age'] : '';
        $height = isset($_POST['height']) ? $_POST['height'] : '';
        $weight = isset($_POST['weight']) ? $_POST['weight'] : '';
        $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
        $vip = isset($_POST['vip']) ? true : false;
        $verified = isset($_POST['verified']) ? true : false;

        // Handle image uploads
        $newImages = array();
        if (isset($_FILES['new_images']) && !empty($_FILES['new_images']['name'][0])) {
            foreach ($_FILES['new_images']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['new_images']['error'][$key] === UPLOAD_ERR_OK) {
                    $fileData = array(
                        'name' => $_FILES['new_images']['name'][$key],
                        'type' => $_FILES['new_images']['type'][$key],
                        'tmp_name' => $tmp_name,
                        'error' => $_FILES['new_images']['error'][$key],
                        'size' => $_FILES['new_images']['size'][$key]
                    );
                    $result = uploadImage($fileData);
                    if ($result['success']) {
                        $newImages[] = $result['filename'];
                    }
                }
            }
        }

        if (updateImage($id, $title, $description, $age, $height, $weight, '', false, $phone, $newImages, $vip, $verified)) {
            $message = 'Profil düzenlendi.';
            $messageType = 'success';
        } else {
            $message = 'Profil düzenlenemedi.';
            $messageType = 'error';
        }
    }
}

$images = getImages();

// VIP ve diğerlerini ayır
$vipProfiles = array_filter($images, function($img) { return isset($img['vip']) ? $img['vip'] : false; });
$otherProfiles = array_filter($images, function($img) { return !(isset($img['vip']) ? $img['vip'] : false); });

// Get visit statistics
$todayStats = getDailyStats();
$visits = getVisits();
$uniqueVisitors = array();
foreach ($visits as $visit) {
    if (!in_array($visit['visitor_id'], $uniqueVisitors)) {
        $uniqueVisitors[] = $visit['visitor_id'];
    }
}
$totalUniqueVisitors = count($uniqueVisitors);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <header class="admin-header">
        <div class="container admin-header-inner">
            <div class="admin-brand">Admin Paneli</div>
            <nav class="admin-nav">
                <a href="../index.php" target="_blank">Siteye Git</a>
                <a href="logout.php">Çıkış</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="container">
            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>"><?= $message ?></div>
            <?php endif; ?>

            <div class="admin-grid">
                <section class="admin-card stats-card">
                    <h2>📊 Ziyaret İstatistikleri</h2>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-value"><?= $todayStats['total_visitors'] ?></div>
                            <div class="stat-label">Bugünkü Ziyaretçi</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= $todayStats['total_page_views'] ?></div>
                            <div class="stat-label">Bugünkü Sayfa Görüntüleme</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= $totalUniqueVisitors ?></div>
                            <div class="stat-label">Toplam Ziyaretçi</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value"><?= count($visits) ?></div>
                            <div class="stat-label">Toplam Sayfa Görüntüleme</div>
                        </div>
                    </div>
                    <div class="pages-stats">
                        <h3>Sayfalar göre (Bugün)</h3>
                        <?php if (!empty($todayStats['pages'])): ?>
                            <?php foreach ($todayStats['pages'] as $page => $count): ?>
                                <div class="page-stat">
                                    <span class="page-name"><?= htmlspecialchars($page) ?></span>
                                    <span class="page-count"><?= $count ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="empty-text">Bugün henüz ziyaret yok.</p>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="admin-card">
                    <h2>Resim Ekle</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="upload">

                        <div class="form-group">
                            <label for="image">Resimler</label>
                            <div class="file-drop" id="fileDrop">
                                <input type="file" id="image" name="image[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple required>
                                <div class="file-drop-text">Resimler seçin (JPG, PNG, max 5MB, çoklu seçim)</div>
                                <div class="file-preview" id="filePreview"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="title">Başlık</label>
                            <input type="text" id="title" name="title">
                        </div>

                        <div class="form-group">
                            <label for="age">Yaş</label>
                            <input type="text" id="age" name="age" placeholder="Örn: 27">
                        </div>

                        <div class="form-group">
                            <label for="height">Boy</label>
                            <input type="text" id="height" name="height" placeholder="Örn: 170 cm">
                        </div>

                        <div class="form-group">
                            <label for="weight">Kilo</label>
                            <input type="text" id="weight" name="weight" placeholder="Örn: 56 kg">
                        </div>

                        <div class="form-group">
                            <label for="phone">Telefon</label>
                            <input type="text" id="phone" name="phone" placeholder="Örn: +90 555 123 4567">
                        </div>

                        <div class="form-group">
                            <label for="description">Açıklama</label>
                            <textarea id="description" name="description" rows="2"></textarea>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="vip" id="vip">
                                VIP
                            </label>
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="verified" id="verified">
                                Doğrulanmış
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">Yükle</button>
                    </form>
                </section>

                <section class="admin-card">
                    <div class="list-header">
                        <h2>VIP Profiller</h2>
                        <span class="badge"><?= count($vipProfiles) ?> adet</span>
                    </div>

                    <?php if (empty($vipProfiles)): ?>
                        <p class="empty-text">VIP profil yok.</p>
                    <?php else: ?>
                        <div class="admin-image-list">
                            <?php foreach (array_reverse($vipProfiles) as $img): ?>
                                <div class="admin-image-item">
                                    <img src="../uploads/<?= htmlspecialchars($img['filename']) ?>" alt="">
                                    <div class="item-info">
                                        <strong><?= $img['title'] ?: 'İsimsiz' ?></strong>
                                        <small><?= $img['created_at'] ?></small>
                                        <span class="badge badge-premium">VIP</span>
                                    </div>
                                    <div class="item-actions">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="openEditModal('<?= $img['id'] ?>', '<?= addslashes(htmlspecialchars(isset($img['title']) ? $img['title'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['description']) ? $img['description'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['age']) ? $img['age'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['height']) ? $img['height'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['weight']) ? $img['weight'] : '')) ?>', '', '<?= addslashes(htmlspecialchars(isset($img['phone']) ? $img['phone'] : '')) ?>', <?= (isset($img['vip']) ? $img['vip'] : false) ? 'true' : 'false' ?>, <?= (isset($img['verified']) ? $img['verified'] : false) ? 'true' : 'false' ?>)">Düzenle</button>
                                        <form method="POST" onsubmit="return confirm('Silinsin?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>

                <section class="admin-card">
                    <div class="list-header">
                        <h2>Escort İlanları</h2>
                        <span class="badge"><?= count($otherProfiles) ?> adet</span>
                    </div>

                    <?php if (empty($otherProfiles)): ?>
                        <p class="empty-text">Diğer profil yok.</p>
                    <?php else: ?>
                        <div class="admin-image-list">
                            <?php foreach (array_reverse($otherProfiles) as $img): ?>
                                <div class="admin-image-item">
                                    <img src="../uploads/<?= htmlspecialchars($img['filename']) ?>" alt="">
                                    <div class="item-info">
                                        <strong><?= $img['title'] ?: 'İsimsiz' ?></strong>
                                        <small><?= $img['created_at'] ?></small>
                                    </div>
                                    <div class="item-actions">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="openEditModal('<?= $img['id'] ?>', '<?= addslashes(htmlspecialchars(isset($img['title']) ? $img['title'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['description']) ? $img['description'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['age']) ? $img['age'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['height']) ? $img['height'] : '')) ?>', '<?= addslashes(htmlspecialchars(isset($img['weight']) ? $img['weight'] : '')) ?>', '', '<?= addslashes(htmlspecialchars(isset($img['phone']) ? $img['phone'] : '')) ?>', <?= (isset($img['vip']) ? $img['vip'] : false) ? 'true' : 'false' ?>, <?= (isset($img['verified']) ? $img['verified'] : false) ? 'true' : 'false' ?>)">Düzenle</button>
                                        <form method="POST" onsubmit="return confirm('Silinsin?')">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Sil</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
    </main>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Profil Düzenle</h3>
                <button type="button" class="modal-close" onclick="closeEditModal()">&times;</button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editId">

                <div class="form-group">
                    <label for="editTitle">Başlık</label>
                    <input type="text" id="editTitle" name="title">
                </div>

                <div class="form-group">
                    <label for="editAge">Yaş</label>
                    <input type="text" id="editAge" name="age">
                </div>

                <div class="form-group">
                    <label for="editHeight">Boy</label>
                    <input type="text" id="editHeight" name="height">
                </div>

                <div class="form-group">
                    <label for="editWeight">Kilo</label>
                    <input type="text" id="editWeight" name="weight">
                </div>

                <div class="form-group">
                    <label for="editPhone">Telefon</label>
                    <input type="text" id="editPhone" name="phone" placeholder="Örn: +90 555 123 4567">
                </div>

                <div class="form-group">
                    <label for="editDescription">Açıklama</label>
                    <textarea id="editDescription" name="description" rows="2"></textarea>
                </div>

                <div class="form-group">
                    <label for="editNewImages">Yeni Resimler Ekle</label>
                    <div class="file-drop" id="editFileDrop">
                        <input type="file" id="editNewImages" name="new_images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                        <div class="file-drop-text">Yeni resimler seçin (JPG, PNG, max 5MB, çoklu seçim)</div>
                        <div class="file-preview" id="editFilePreview"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="vip" id="editVip">
                        VIP
                    </label>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="verified" id="editVerified">
                        Doğrulanmış
                    </label>
                </div>

                <button type="submit" class="btn btn-primary">Kaydet</button>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(id, title, description, age, height, weight, services, phone, vip, verified) {
            document.getElementById('editId').value = id;
            document.getElementById('editTitle').value = title;
            document.getElementById('editDescription').value = description;
            document.getElementById('editAge').value = age;
            document.getElementById('editHeight').value = height;
            document.getElementById('editWeight').value = weight;
            document.getElementById('editPhone').value = phone;
            document.getElementById('editVip').checked = vip;
            document.getElementById('editVerified').checked = verified;
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
