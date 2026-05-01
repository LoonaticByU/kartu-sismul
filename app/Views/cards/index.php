<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pokemon Chase Cards</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pokemon Chase Card Collection</h1>
            <p class="text-muted mb-0">Manage wishlist and owned cards in one place.</p>
        </div>
        <a href="<?= site_url('/cards/new') ?>" class="btn btn-primary">Add New Card</a>
    </div>

    <?php if (session()->has('message')): ?>
        <div class="alert alert-success"><?= esc(session('message')) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-2 align-items-end" method="get" action="<?= site_url('/cards') ?>">
                <div class="col-md-3">
                    <label for="keyword" class="form-label">Search</label>
                    <input type="text" class="form-control" id="keyword" name="keyword" value="<?= esc($keyword) ?>" placeholder="Name or rarity">
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" name="status" id="status">
                        <option value="all" <?= $status === 'all' ? 'selected' : '' ?>>All</option>
                        <option value="wishlist" <?= $status === 'wishlist' ? 'selected' : '' ?>>Wishlist</option>
                        <option value="owned" <?= $status === 'owned' ? 'selected' : '' ?>>Owned</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="sort" class="form-label">Sort by</label>
                    <select class="form-select" name="sort" id="sort">
                        <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name</option>
                        <option value="rarity" <?= $sort === 'rarity' ? 'selected' : '' ?>>Rarity</option>
                        <option value="created_at" <?= $sort === 'created_at' ? 'selected' : '' ?>>Date</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="direction" class="form-label">Direction</label>
                    <select class="form-select" name="direction" id="direction">
                        <option value="asc" <?= $direction === 'asc' ? 'selected' : '' ?>>Ascending</option>
                        <option value="desc" <?= $direction === 'desc' ? 'selected' : '' ?>>Descending</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-outline-primary w-100" type="submit">Apply Sort</button>
                    <a href="<?= site_url('/cards') ?>" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($cards)): ?>
        <div class="alert alert-info">No cards yet. Add your first card.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($cards as $card): ?>
                <div class="col-sm-6 col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <?php if (! empty($card['image'])): ?>
                            <img src="<?= base_url('uploads/' . $card['image']) ?>" class="card-img-top" alt="<?= esc($card['name']) ?>" style="height: 220px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 220px;">
                                No Image
                            </div>
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= esc($card['name']) ?></h5>
                            <p class="mb-1"><span class="fw-semibold">Rarity:</span> <?= esc($card['rarity']) ?></p>
                            <p class="mb-1"><span class="fw-semibold">Status:</span>
                                <span class="badge <?= $card['status'] === 'owned' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= esc(ucfirst($card['status'])) ?>
                                </span>
                            </p>
                            <p class="text-muted small mb-0">Added: <?= esc((string) $card['created_at']) ?></p>
                        </div>
                        <div class="card-footer bg-white d-flex gap-2">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-secondary w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#cardModal<?= (int) $card['id'] ?>"
                            >
                                View
                            </button>
                            <a href="<?= site_url('/cards/edit/' . $card['id']) ?>" class="btn btn-sm btn-outline-primary w-100">Edit</a>
                            <form action="<?= site_url('/cards/delete/' . $card['id']) ?>" method="post" class="w-100">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Delete this card?')">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="cardModal<?= (int) $card['id'] ?>" tabindex="-1" aria-labelledby="cardModalLabel<?= (int) $card['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title fs-5" id="cardModalLabel<?= (int) $card['id'] ?>">
                                    <?= esc($card['name']) ?>
                                </h2>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="d-flex flex-column align-items-center text-center">
                                    <div class="w-100 mb-3">
                                        <?php if (! empty($card['image'])): ?>
                                            <img src="<?= base_url('uploads/' . $card['image']) ?>" class="img-fluid rounded" style="max-height: 340px; object-fit: cover;" alt="<?= esc($card['name']) ?>">
                                        <?php else: ?>
                                            <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center rounded" style="min-height: 220px;">
                                                No Image
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <p class="mb-2"><span class="fw-semibold">Rarity:</span> <?= esc($card['rarity']) ?></p>
                                        <p class="mb-2">
                                            <span class="fw-semibold">Status:</span>
                                            <span class="badge <?= $card['status'] === 'owned' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                <?= esc(ucfirst($card['status'])) ?>
                                            </span>
                                        </p>
                                        <p class="text-muted mb-1">Created: <?= esc((string) $card['created_at']) ?></p>
                                        <p class="text-muted mb-0">Updated: <?= esc((string) $card['updated_at']) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                <a href="<?= site_url('/cards/edit/' . $card['id']) ?>" class="btn btn-primary">Edit</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-4 d-flex justify-content-center">
            <?= $pager->links('default', 'default_full') ?>
        </div>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
