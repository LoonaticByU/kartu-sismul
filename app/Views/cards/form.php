<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - Pokemon Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3 mb-1"><?= esc($title) ?></h1>
        <a href="<?= site_url('/cards') ?>" class="text-decoration-none">&larr; Back to list</a>
    </div>

    <?php if (! empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label" for="name">Card Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value="<?= esc(old('name', $card['name'] ?? '')) ?>"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label" for="rarity">Rarity</label>
                    <?php $selectedRarity = old('rarity', $card['rarity'] ?? ''); ?>
                    <select id="rarity" name="rarity" class="form-select" required>
                        <option value="" disabled <?= $selectedRarity === '' ? 'selected' : '' ?>>Choose rarity...</option>
                        <?php foreach ($rarityOptions as $value => $label): ?>
                            <option value="<?= esc($value) ?>" <?= $selectedRarity === $value ? 'selected' : '' ?>>
                                <?= esc($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="status">Status</label>
                    <?php $selectedStatus = old('status', $card['status'] ?? 'wishlist'); ?>
                    <select id="status" name="status" class="form-select" required>
                        <option value="wishlist" <?= $selectedStatus === 'wishlist' ? 'selected' : '' ?>>Wishlist</option>
                        <option value="owned" <?= $selectedStatus === 'owned' ? 'selected' : '' ?>>Owned</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="image">Image</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
                    <div class="form-text">Allowed: JPG, JPEG, PNG, WEBP (max 4 MB). Any size will be auto-resized to 868 x 1212.</div>
                </div>

                <?php if (! empty($card['image'])): ?>
                    <div class="mb-3">
                        <p class="mb-2 fw-semibold">Current Image</p>
                        <img src="<?= base_url('uploads/' . $card['image']) ?>" alt="<?= esc($card['name'] ?? 'Card image') ?>" class="img-thumbnail" style="max-height: 220px;">
                    </div>
                <?php endif; ?>

                <button class="btn btn-primary" type="submit">Save</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
