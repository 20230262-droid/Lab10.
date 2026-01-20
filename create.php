<h2>🧧 Thêm nhân viên mới</h2>

<?php if (!empty($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label>Họ và tên</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Gmail</label><br>
    <input type="email" name="email" placeholder="abc@gmail.com" required><br><br>

    <label>Lương</label><br>
    <input type="number" name="salary" min="0" required><br><br>

    <label>Phòng ban</label><br>
    <select name="dept_id" required>
        <option value="">-- Chọn phòng ban --</option>
        <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>">
                <?= htmlspecialchars($d['name']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button class="btn">🎉 Lưu nhân viên</button>
    <a class="btn" href="index.php?controller=employee">⬅ Quay lại</a>
</form>
