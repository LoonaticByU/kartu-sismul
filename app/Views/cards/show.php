<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($card['name']) ?> - Pokemon Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <a href="<?= site_url('/cards') ?>" class="text-decoration-none">&larr; Back to list</a>
    <div class="card shadow-sm mt-3">
        <div class="row g-0">
            <div class="col-md-4">
                <?php if (! empty($card['image'])): ?>
                    <img src="<?= base_url('uploads/' . $card['image']) ?>" class="img-fluid rounded-start h-100" style="object-fit: cover;" alt="<?= esc($card['name']) ?>">
                <?php else: ?>
                    <div class="h-100 d-flex align-items-center justify-content-center bg-secondary-subtle text-secondary" style="min-height: 260px;">
                        No Image
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h1 class="h3"><?= esc($card['name']) ?></h1>
                    <p class="mb-2"><span class="fw-semibold">Rarity:</span> <?= esc($card['rarity']) ?></p>
                    <p class="mb-2">
                        <span class="fw-semibold">Status:</span>
                        <span class="badge <?= $card['status'] === 'owned' ? 'bg-success' : 'bg-warning text-dark' ?>">
                            <?= esc(ucfirst($card['status'])) ?>
                        </span>
                    </p>
                    <p class="text-muted mb-1">Created: <?= esc((string) $card['created_at']) ?></p>
                    <p class="text-muted mb-4">Updated: <?= esc((string) $card['updated_at']) ?></p>

                    <div class="d-flex gap-2">
                        <a href="<?= site_url('/cards/edit/' . $card['id']) ?>" class="btn btn-primary">Edit</a>
                        <form action="<?= site_url('/cards/delete/' . $card['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Delete this card?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
