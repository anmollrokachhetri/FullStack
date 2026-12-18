<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($heading) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <section>
      <h2><?= htmlspecialchars($heading) ?></h2>
      <?php foreach ($errors as $error): ?>
        <p style="color: #b00020;"><?= htmlspecialchars($error) ?></p>
      <?php endforeach; ?>
      <form method="post" enctype="multipart/form-data">
        <p><label>Course name<br>
          <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>"></label></p>
        <p><label>Description<br>
          <textarea name="description" rows="4" cols="40"><?= htmlspecialchars($data['description']) ?></textarea></label></p>
        <p><label>Level<br>
          <select name="level">
            <?php foreach ($levels as $level): ?>
              <option <?= $data['level'] === $level ? 'selected' : '' ?>><?= $level ?></option>
            <?php endforeach; ?>
          </select></label></p>
        <p><label>Length in weeks<br>
          <input type="number" name="weeks" value="<?= htmlspecialchars($data['weeks']) ?>"></label></p>
        <p><label>Category<br>
          <select name="category">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= (int) $cat['CategoryID'] ?>" <?= $data['category'] == $cat['CategoryID'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['CategoryName']) ?></option>
            <?php endforeach; ?>
          </select></label></p>
        <p><label>Image (JPG, PNG or WEBP, max 2 MB)<br>
          <input type="file" name="file" accept="image/jpeg,image/png,image/webp"></label></p>
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>
</body>
</html>