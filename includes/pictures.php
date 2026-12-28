<?php
declare(strict_types=1);

const PICTURE_DIR = __DIR__ . '/../uploads/medicines/';
const PICTURE_TYPES = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];

/** Shown when a medicine has no picture of its own. */
const CATEGORY_ICONS = [
    'Tablets' => 'fa-tablets', 'Capsules' => 'fa-capsules', 'Syrups' => 'fa-bottle-droplet', 'Injections' => 'fa-syringe',
    'Antibiotics' => 'fa-bacteria', 'Vitamins' => 'fa-lemon', 'Medical Equipment' => 'fa-stethoscope',
];

/** Stores an uploaded picture and returns its file name, or null when none was sent. */
function store_picture(string $field): ?string
{
    $f = $_FILES[$field] ?? null;
    if (!$f || is_array($f['error']) || $f['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > 5 * 1024 * 1024) {
        throw new UserError('The picture must be smaller than 5 MB.');
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new UserError('The picture could not be uploaded. Please try again.');
    }
    // The type comes from the file's contents; its name and stated type are ignored.
    $ext = PICTURE_TYPES[@getimagesize($f['tmp_name'])[2] ?? 0] ?? throw new UserError('The picture must be a JPG, PNG or WebP image.');
    if (!is_dir(PICTURE_DIR)) {
        mkdir(PICTURE_DIR, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], PICTURE_DIR . $name)) {
        throw new RuntimeException('Cannot write to uploads/medicines.');
    }
    return $name;
}

function delete_picture(?string $name): void
{
    if ($name && preg_match('/^[0-9a-f]{32}\.\w+$/', $name) && is_file(PICTURE_DIR . $name)) {
        unlink(PICTURE_DIR . $name);
    }
}

function picture_url(?string $name): ?string { return $name ? 'uploads/medicines/' . $name : null; }
function category_icon(?string $category): string { return CATEGORY_ICONS[$category ?? ''] ?? 'fa-pills'; }

/** Small square picture. It is decorative: the medicine's name is always beside it. */
function medicine_picture(?string $image, ?string $category, string $class = ''): string
{
    $inner = $image ? '<img src="' . e(picture_url($image)) . '" alt="" loading="lazy">' : '<i class="fa-solid ' . category_icon($category) . '"></i>';
    return '<span class="med-pic ' . $class . '">' . $inner . '</span>';
}
