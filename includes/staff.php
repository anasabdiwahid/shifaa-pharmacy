<?php
declare(strict_types=1);

/** A staff account the current user may change. Administrators and yourself are off limits here. */
function editable_staff(?int $id): array
{
    $u = row('SELECT * FROM users WHERE id=? AND deleted_at IS NULL AND is_admin=0', [$id ?? 0]) ?? throw new UserError('That staff account was not found.');
    if ((int) $u['id'] === (int) current_user()['id']) {
        throw new UserError('You cannot change your own staff account here. Use My profile.');
    }
    return $u;
}

/** Permissions the current user may hand out: never more than they hold. */
function grantable_permissions(): array
{
    return can('manage_permissions') ? current_user()['permissions'] : [];
}

/** Saves the ticked boxes. Permissions the granter does not hold keep their existing value. */
function save_permissions(int $userId): void
{
    demand('manage_permissions');
    $grantable = grantable_permissions();
    $posted = is_array($_POST['permissions'] ?? null) ? $_POST['permissions'] : [];
    $before = array_column(rows('SELECT permission_key FROM user_permissions WHERE user_id=?', [$userId]), 'permission_key');
    $after = array_merge(array_intersect($grantable, $posted), array_diff($before, $grantable));
    q('DELETE FROM user_permissions WHERE user_id=?', [$userId]);
    foreach (array_unique($after) as $key) {
        q('INSERT INTO user_permissions (user_id, permission_key) VALUES (?,?)', [$userId, $key]);
    }
    $names = fn(array $keys) => implode(', ', array_map('permission_label', $keys));
    $added = array_diff($after, $before);
    $removed = array_diff($before, $after);
    if ($added || $removed) {
        log_activity('Staff', 'Changed permissions', val('SELECT full_name FROM users WHERE id=?', [$userId]) . ($added ? '. Added: ' . $names($added) : '') . ($removed ? '. Removed: ' . $names($removed) : ''));
    }
}

function role_template_select(): string
{
    $html = '<select class="form-select" data-role-template aria-label="Start from a role"><option value="">Start from a role</option>';
    foreach (roles_with_permissions() as $r) {
        $html .= '<option data-permissions="' . json_attr($r['permissions']) . '">' . e($r['name']) . '</option>';
    }
    return $html . '</select>';
}

function roles_with_permissions(): array
{
    $roles = rows('SELECT * FROM roles ORDER BY name');
    foreach ($roles as &$r) {
        $r['permissions'] = array_column(rows('SELECT permission_key FROM role_permissions WHERE role_id=?', [$r['id']]), 'permission_key');
    }
    return $roles;
}
