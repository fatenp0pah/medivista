<?php
// warning_form.php
// CR-304: one shared form for Add Warning and Edit Warning.
// Before this change, the same form was written twice (add_warning.php and edit_warning.php).
//
// The page that includes this file must set:
//   $form_mode   'add' or 'edit'
//   $form_values the values to show in the fields (empty for a new warning)

$v = $form_values;
$is_add = ($form_mode === 'add');

// Print the value of a text field safely
function form_value(array $v, string $key): string
{
    return htmlspecialchars($v[$key] ?? '');
}

// Placeholder hint text is only shown on the Add form (same as before the refactoring)
function form_hint(bool $is_add, string $text): string
{
    return $is_add ? ' placeholder="' . htmlspecialchars($text) . '"' : '';
}

// Print the <option> list of a dropdown and keep the chosen value selected
function form_options(array $options, array $v, string $key): void
{
    foreach ($options as $option) {
        $selected = (($v[$key] ?? '') === $option) ? 'selected' : '';
        echo '<option value="' . htmlspecialchars($option) . '" ' . $selected . '>' . htmlspecialchars($option) . '</option>';
    }
}
?>
<form method="POST">

    <div class="form-grid">

        <!-- Basic Info -->
        <div class="section-divider"><span>Basic Info</span></div>

        <div class="form-group full">
            <label>Warning Title</label>
            <input type="text" name="title" value="<?php echo form_value($v, 'title'); ?>"<?php echo form_hint($is_add, 'e.g. Dengue Fever Outbreak — Kuantan District'); ?> required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <?php if ($is_add) { ?><option value="">Select category</option><?php } ?>
                <?php form_options(WARNING_CATEGORIES, $v, 'category'); ?>
            </select>
        </div>

        <div class="form-group">
            <label>Severity</label>
            <select name="severity" required>
                <?php if ($is_add) { ?><option value="">Select severity</option><?php } ?>
                <?php form_options(WARNING_SEVERITIES, $v, 'severity'); ?>
            </select>
            <div class="sev-hint">
                <span class="sev-dot critical">Critical</span>
                <span class="sev-dot high">High</span>
                <span class="sev-dot medium">Medium</span>
                <span class="sev-dot low">Low</span>
                <span class="sev-dot info">Info</span>
            </div>
        </div>

        <div class="form-group">
            <label>Location</label>
            <input type="text" name="location" value="<?php echo form_value($v, 'location'); ?>"<?php echo form_hint($is_add, 'e.g. Kuantan, Pahang'); ?> required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <?php form_options(WARNING_STATUSES, $v, 'status'); ?>
            </select>
        </div>

        <div class="form-group">
            <label>Expiry Date</label>
            <input type="date" name="expires_at" value="<?php echo form_value($v, 'expires_at'); ?>">
        </div>

        <!-- Content -->
        <div class="section-divider"><span>Content</span></div>

        <div class="form-group full">
            <label>Description</label>
            <p class="field-hint">Explain what the warning is about and the current situation.</p>
            <textarea name="description"<?php echo form_hint($is_add, 'e.g. A dengue fever outbreak has been reported in several areas of Kuantan. Residents are advised to take precautions...'); ?> required><?php echo form_value($v, 'description'); ?></textarea>
        </div>

        <div class="form-group full">
            <label>What You Should Do</label>
            <p class="field-hint">List the recommended steps the public should take. Each action on a new line.</p>
            <textarea name="what_to_do" rows="6"<?php echo form_hint($is_add, "e.g.\n- Remove stagnant water around your home\n- Use mosquito repellent when outdoors\n- Wear long-sleeved clothing\n- Seek medical attention if you have a high fever\n- Report any mosquito breeding sites to local authorities"); ?>><?php echo form_value($v, 'what_to_do'); ?></textarea>
        </div>

    </div>

    <div class="form-actions">
        <?php if ($is_add) { ?>
            <button type="submit" name="submit" class="save-btn">Save Warning</button>
        <?php } else { ?>
            <button type="submit" name="update" class="update-btn">Update Warning</button>
        <?php } ?>
        <a href="warnings.php" class="cancel-btn">Back</a>
    </div>

</form>
