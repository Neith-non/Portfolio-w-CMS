<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../class/Portfolio.php';

$password = getenv('CMS_PASSWORD') ?: 'Pewpewdiepiepie';
$error = '';
$message = '';

function uploadImage(string $field, string $fallback = ''): string
{
    if (empty($_FILES[$field]['name'])) {
        return $fallback;
    }
    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK || $_FILES[$field]['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Images must be smaller than 5 MB.');
    }
    $imageInfo = getimagesize($_FILES[$field]['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if ($imageInfo === false || !isset($allowed[$imageInfo['mime']])) {
        throw new RuntimeException('Only JPG, PNG, GIF, and WEBP images are allowed.');
    }
    $directory = __DIR__ . '/../portfolio/images/uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
        throw new RuntimeException('The upload directory could not be created.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$imageInfo['mime']];
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('The image could not be saved.');
    }
    return 'images/uploads/' . $filename;
}

if (isset($_POST['login'])) {
    if (hash_equals($password, (string) ($_POST['password'] ?? ''))) {
        $_SESSION['cms_authenticated'] = true;
    } else {
        $error = 'Incorrect CMS password.';
    }
}
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
if (!isset($_SESSION['cms_authenticated'])):
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Portfolio CMS Login</title><link rel="stylesheet" href="style.css"></head>
<body class="cms-body"><main class="login-card"><p class="eyebrow">Neithan.Dev CMS</p><h1>Sign in to edit</h1><?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?><form method="post"><label>Password<input type="password" name="password" required autofocus></label><button name="login" type="submit">Open CMS</button></form><a href="../portfolio/index.php">Back to portfolio</a></main></body></html>
<?php exit; endif;

$portfolio = new Portfolio((new Database())->getConnection());
$action = $_POST['action'] ?? '';
$openSection = 'personal';
if (in_array($action, ['save_contact', 'delete_contact', 'move_contact_up', 'move_contact_down'], true)) {
    $openSection = 'contacts';
} elseif (in_array($action, ['save_project', 'delete_project', 'move_project_up', 'move_project_down'], true)) {
    $openSection = 'projects';
} elseif (in_array($action, ['save_skill', 'delete_skill'], true)) {
    $openSection = 'skills';
}

try {
    if ($action === 'save_personal') {
        $data = $_POST;
        $data['photo_url'] = uploadImage('photo', (string) ($_POST['current_photo_url'] ?? ''));
        $portfolio->savePersonalInfo($data);
        $message = 'Personal information saved.';
    } elseif ($action === 'save_contact') {
        empty($_POST['id']) ? $portfolio->createContact($_POST) : $portfolio->updateContact($_POST);
        $message = 'Contact item saved.';
    } elseif ($action === 'move_contact_up' || $action === 'move_contact_down') {
        $portfolio->moveContact((int) $_POST['id'], $action === 'move_contact_up' ? 'up' : 'down');
        $message = 'Contact order updated.';
    } elseif ($action === 'delete_contact') {
        $portfolio->deleteContact((int) $_POST['id']);
        $message = 'Contact item deleted.';
    } elseif ($action === 'save_project') {
        $data = $_POST;
        $data['tags'] = (string) ($_POST['tags'] ?? '');
        $data['image_url'] = uploadImage('project_image', (string) ($_POST['current_image_url'] ?? ''));
        empty($_POST['id']) ? $portfolio->createProject($data) : $portfolio->updateProject($data);
        $message = 'Project saved.';
    } elseif ($action === 'move_project_up' || $action === 'move_project_down') {
        $portfolio->moveProject((int) $_POST['id'], $action === 'move_project_up' ? 'up' : 'down');
        $message = 'Project order updated.';
    } elseif ($action === 'delete_project') {
        $portfolio->deleteProject((int) $_POST['id']);
        $message = 'Project deleted.';
    } elseif ($action === 'save_skill') {
        empty($_POST['id']) ? $portfolio->createSkill($_POST) : $portfolio->updateSkill($_POST);
        $message = 'Skill saved.';
    } elseif ($action === 'delete_skill') {
        $portfolio->deleteSkill((int) $_POST['id']);
        $message = 'Skill deleted.';
    }
} catch (Throwable $exception) {
    $error = 'Unable to save changes: ' . $exception->getMessage();
}

$personal = $portfolio->getPersonalInfo();
$contacts = $portfolio->getContacts();
$projects = $portfolio->getProjects();
$skills = $portfolio->getSkillsByCategory();
$allSkills = $skills ? array_merge(...array_values($skills)) : [];
$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Portfolio CMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="cms-body">
    <header class="cms-header">
        <div>
            <p class="eyebrow">Neithan.Dev CMS</p>
            <h1>Portfolio editor</h1>
        </div>
        <nav>
            <a href="../portfolio/index.php">View portfolio</a>
            <a href="?logout=1">Log out</a>
        </nav>
    </header>
    <main class="cms-main">
        <?php if ($message): ?><p class="notice"><?= $e($message) ?></p><?php endif; ?>
        <?php if ($error): ?><p class="error"><?= $e($error) ?></p><?php endif; ?>

        <details class="editor-section"<?= $openSection === 'personal' ? ' open' : '' ?>>
            <summary>Personal information</summary>
            <form method="post" enctype="multipart/form-data" class="form-grid">
                <input type="hidden" name="action" value="save_personal">
                <input type="hidden" name="current_photo_url" value="<?= $e($personal['photo_url'] ?? '') ?>">
                <?php foreach (['name' => 'Name', 'tagline' => 'Tagline', 'school' => 'School', 'course' => 'Course', 'contact_heading' => 'Contact heading'] as $key => $label): ?>
                    <label>
                        <?= $label ?>
                        <?php if ($key === 'tagline' || $key === 'contact_heading'): ?>
                            <textarea name="<?= $key ?>" required><?= $e($personal[$key] ?? '') ?></textarea>
                        <?php else: ?>
                            <input name="<?= $key ?>" value="<?= $e($personal[$key] ?? '') ?>" required>
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>
                <label>Profile image<input type="file" name="photo" accept="image/*"><small>Leave empty to keep the current image.</small></label>
                <div class="form-actions"><button type="submit">Save personal info</button></div>
            </form>
        </details>

        <details class="editor-section"<?= $openSection === 'contacts' ? ' open' : '' ?>>
            <summary>Contact info</summary>
            <div class="record-list">
                <?php $contactCount = count($contacts); ?>
                <?php foreach ($contacts as $index => $contact): ?>
                    <form method="post" class="record-card">
                        <input type="hidden" name="id" value="<?= $e($contact['id']) ?>">
                        <div class="record-header">
                            <strong>#<?= $index + 1 ?> · <?= $e($contact['name']) ?></strong>
                        </div>
                        <div class="form-grid">
                            <label>Name<input name="name" value="<?= $e($contact['name']) ?>" required></label>
                            <label>URL<input name="url" value="<?= $e($contact['url']) ?>" placeholder="https://... or mailto:..." required></label>
                            <label>Description <small>optional</small><input name="description" value="<?= $e($contact['description'] ?? '') ?>" placeholder="Optional subtitle or handle"></label>
                            <label>Order<input type="number" name="sort_order" value="<?= $e($contact['sort_order']) ?>" required></label>
                        </div>
                        <div class="record-actions">
                            <button type="submit" name="action" value="save_contact">Save contact</button>
                            <button type="submit" class="secondary" name="action" value="move_contact_up" formnovalidate<?= $index === 0 ? ' disabled' : '' ?>>&uarr; Up</button>
                            <button type="submit" class="secondary" name="action" value="move_contact_down" formnovalidate<?= $index === $contactCount - 1 ? ' disabled' : '' ?>>&darr; Down</button>
                            <button type="submit" class="danger" name="action" value="delete_contact" formnovalidate onclick="return confirm('Delete this contact item?')">Delete</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
            <h3>Add contact</h3>
            <form method="post" class="record-card">
                <input type="hidden" name="action" value="save_contact">
                <div class="form-grid">
                    <label>Name<input name="name" placeholder="e.g. GitHub, Email, Discord" required></label>
                    <label>URL<input name="url" placeholder="https://... or mailto:..." required></label>
                    <label>Description <small>optional</small><input name="description" placeholder="Optional handle, email, or note"></label>
                    <label>Order <small>optional</small><input type="number" name="sort_order" placeholder="Auto"></label>
                </div>
                <div class="record-actions"><button type="submit">Add contact</button></div>
            </form>
        </details>

        <details class="editor-section"<?= $openSection === 'projects' ? ' open' : '' ?>>
            <summary>Projects</summary>
            <div class="record-list">
                <?php $projectCount = count($projects); ?>
                <?php foreach ($projects as $index => $project): ?>
                    <form method="post" enctype="multipart/form-data" class="record-card">
                        <input type="hidden" name="id" value="<?= $e($project['id']) ?>">
                        <input type="hidden" name="current_image_url" value="<?= $e($project['image_url']) ?>">
                        <div class="record-header">
                            <strong>#<?= $index + 1 ?> · <?= $e($project['title']) ?></strong>
                            <span><?= $e($project['start_month']) ?> <?= $e($project['year']) ?></span>
                        </div>
                        <div class="form-grid">
                            <label>Title<input name="title" value="<?= $e($project['title']) ?>" required></label>
                            <label>Order<input type="number" name="sort_order" value="<?= $e($project['sort_order']) ?>" required></label>
                            <label>Year<input name="year" value="<?= $e($project['year']) ?>" required></label>
                            <label>Start month<input name="start_month" value="<?= $e($project['start_month']) ?>" required></label>
                            <label>Link<input name="link" value="<?= $e($project['link']) ?>"></label>
                            <label>Replace image<input type="file" name="project_image" accept="image/*"><small>Leave empty to keep the current image.</small></label>
                            <label class="wide">Tags <small>comma separated</small><input name="tags" value="<?= $e(implode(', ', $project['tags'])) ?>"></label>
                            <label class="wide">Description<textarea name="description" required><?= $e($project['description']) ?></textarea></label>
                        </div>
                        <div class="record-actions">
                            <button type="submit" name="action" value="save_project">Save project</button>
                            <button type="submit" class="secondary" name="action" value="move_project_up" formnovalidate<?= $index === 0 ? ' disabled' : '' ?>>&uarr; Move Up</button>
                            <button type="submit" class="secondary" name="action" value="move_project_down" formnovalidate<?= $index === $projectCount - 1 ? ' disabled' : '' ?>>&darr; Move Down</button>
                            <button type="submit" class="danger" name="action" value="delete_project" formnovalidate onclick="return confirm('Delete this project?')">Delete</button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
            <h3>Add project</h3>
            <form method="post" enctype="multipart/form-data" class="record-card">
                <input type="hidden" name="action" value="save_project">
                <div class="form-grid">
                    <label>Title<input name="title" required></label>
                    <label>Order <small>optional</small><input type="number" name="sort_order" placeholder="Auto"></label>
                    <label>Year<input name="year" required></label>
                    <label>Start month<input name="start_month" required></label>
                    <label>Link<input name="link"></label>
                    <label>Project image<input type="file" name="project_image" accept="image/*"></label>
                    <label class="wide">Tags <small>comma separated</small><input name="tags"></label>
                    <label class="wide">Description<textarea name="description" required></textarea></label>
                </div>
                <div class="record-actions"><button type="submit">Add project</button></div>
            </form>
        </details>

        <details class="editor-section"<?= $openSection === 'skills' ? ' open' : '' ?>>
            <summary>Skills</summary>
            <div class="record-list">
                <?php foreach ($allSkills as $skill): ?>
                    <form method="post" class="record-card compact">
                        <input type="hidden" name="id" value="<?= $e($skill['id']) ?>">
                        <label>Category<input name="category" value="<?= $e($skill['category']) ?>" required></label>
                        <label>Name<input name="name" value="<?= $e($skill['name']) ?>" required></label>
                        <label>Level (1-10)<input type="number" min="1" max="10" name="level" value="<?= $e($skill['level']) ?>" required></label>
                        <button type="submit" name="action" value="save_skill">Save</button>
                        <button type="submit" class="danger" name="action" value="delete_skill" formnovalidate onclick="return confirm('Delete this skill?')">Delete</button>
                    </form>
                <?php endforeach; ?>
            </div>
            <h3>Add skill</h3>
            <form method="post" class="record-card compact">
                <input type="hidden" name="action" value="save_skill">
                <label>Category<input name="category" required></label>
                <label>Name<input name="name" required></label>
                <label>Level (1-10)<input type="number" min="1" max="10" name="level" required></label>
                <button type="submit">Add skill</button>
            </form>
        </details>
    </main>
</body>
</html>
