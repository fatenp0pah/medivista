<?php
// warning_validation.php
// CR-302: server-side validation shared by add_warning.php and edit_warning.php.
// The browser "required" attribute can be skipped, so every value is checked again here.

const WARNING_CATEGORIES = ['Disease', 'Weather', 'Food Safety', 'Public Safety', 'Health Advisory'];
const WARNING_SEVERITIES = ['Critical', 'High', 'Medium', 'Low', 'Informational'];
const WARNING_STATUSES   = ['Active', 'Draft', 'Expired'];

/**
 * Check the submitted warning form.
 * Returns [$errors, $data]:
 *   $errors - list of messages to show the admin (empty = valid)
 *   $data   - cleaned values ready to save
 */
function validate_warning(array $input): array
{
    $errors = [];

    // Remove extra spaces from every text field
    $data = [
        'title'       => trim($input['title'] ?? ''),
        'category'    => trim($input['category'] ?? ''),
        'severity'    => trim($input['severity'] ?? ''),
        'location'    => trim($input['location'] ?? ''),
        'description' => trim($input['description'] ?? ''),
        'what_to_do'  => trim($input['what_to_do'] ?? ''),
        'status'      => trim($input['status'] ?? ''),
        'expires_at'  => trim($input['expires_at'] ?? ''),
    ];

    // 1. Required text fields and their maximum length (matches the database columns)
    if ($data['title'] === '') {
        $errors[] = 'Warning title is required.';
    } elseif (mb_strlen($data['title']) > 255) {
        $errors[] = 'Warning title must be 255 characters or fewer.';
    }

    if ($data['location'] === '') {
        $errors[] = 'Location is required.';
    } elseif (mb_strlen($data['location']) > 150) {
        $errors[] = 'Location must be 150 characters or fewer.';
    }

    if (mb_strlen($data['description']) < 20) {
        $errors[] = 'Description must be at least 20 characters so the public understands the warning.';
    }

    // 2. Dropdown values must be one of the allowed options
    if (!in_array($data['category'], WARNING_CATEGORIES, true)) {
        $errors[] = 'Please select a valid category.';
    }
    if (!in_array($data['severity'], WARNING_SEVERITIES, true)) {
        $errors[] = 'Please select a valid severity level.';
    }
    if (!in_array($data['status'], WARNING_STATUSES, true)) {
        $errors[] = 'Please select a valid status.';
    }

    // 3. Expiry date: optional, but must be a real date.
    //    An empty date is saved as NULL (before this change it crashed the page).
    if ($data['expires_at'] === '') {
        $data['expires_at'] = null;
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $data['expires_at']);
        if (!$date || $date->format('Y-m-d') !== $data['expires_at']) {
            $errors[] = 'Expiry date is not a valid date.';
        } elseif ($data['status'] !== 'Expired' && $data['expires_at'] < date('Y-m-d')) {
            // An Active or Draft warning cannot already be past its expiry date
            $errors[] = 'Expiry date cannot be in the past for an Active or Draft warning.';
        }
    }

    return [$errors, $data];
}

/** Print the error box above the form. */
function show_warning_errors(array $errors): void
{
    if (empty($errors)) {
        return;
    }
    echo '<div class="form-errors"><strong>Please fix the following:</strong><ul>';
    foreach ($errors as $error) {
        echo '<li>' . htmlspecialchars($error) . '</li>';
    }
    echo '</ul></div>';
}
