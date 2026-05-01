<?php

namespace App\Controllers;

use App\Models\CardModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Cards extends BaseController
{
    private const RARITY_ORDER = [
        'Common',
        'Uncommon',
        'Rare',
        'Double Rare',
        'Art Rare',
        'Super Rare',
        'Special Art Rare',
        'Ultra Rare',
    ];

    private const RARITY_OPTIONS = [
        'Common' => 'Common (C) - The most general cards. Marked with ●.',
        'Uncommon' => 'Uncommon (U) - Slightly scarce. Marked with ◆. Mostly Trainers.',
        'Rare' => 'Rare (R) - Silver ★ mark. Holographic (foil) finish.',
        'Double Rare' => 'Double Rare (RR) - "Pokemon ex" and others. Main attackers for decks.',
        'Art Rare' => 'Art Rare (AR) - Artistic cards with full-card illustrations.',
        'Super Rare' => 'Super Rare (SR) - Foil embossing on character/Pokemon outlines.',
        'Special Art Rare' => 'Special Art Rare (SAR) - Special full art with storytelling elements.',
        'Ultra Rare' => 'Ultra Rare (UR) - Entire card shines in gold.',
    ];

    private CardModel $cardModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->cardModel = new CardModel();
    }

    public function index(): string
    {
        $sort = $this->request->getGet('sort') ?? 'created_at';
        $direction = strtolower($this->request->getGet('direction') ?? 'desc');
        $status = strtolower((string) ($this->request->getGet('status') ?? 'all'));
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $perPage = 9;

        $allowedSorts = ['name', 'rarity', 'created_at'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        if (! in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $builder = $this->cardModel;

        if (in_array($status, ['wishlist', 'owned'], true)) {
            $builder = $builder->where('status', $status);
        } else {
            $status = 'all';
        }

        if ($keyword !== '') {
            $builder = $builder
                ->groupStart()
                ->like('name', $keyword)
                ->orLike('rarity', $keyword)
                ->groupEnd();
        }

        if ($sort === 'rarity') {
            $rarityCase = 'CASE';
            foreach (self::RARITY_ORDER as $index => $rarity) {
                $rank = $index + 1;
                $safeRarity = str_replace("'", "''", $rarity);
                $rarityCase .= " WHEN rarity = '{$safeRarity}' THEN {$rank}";
            }
            $rarityCase .= ' ELSE 999 END';

            $builder = $builder->orderBy($rarityCase, $direction, false);
        } else {
            $builder = $builder->orderBy($sort, $direction);
        }

        $cards = $builder->paginate($perPage);

        return view('cards/index', [
            'cards'      => $cards,
            'pager'      => $this->cardModel->pager,
            'sort'       => $sort,
            'direction'  => $direction,
            'status'     => $status,
            'keyword'    => $keyword,
        ]);
    }

    public function new(): string
    {
        return view('cards/form', [
            'title' => 'Add Card',
            'card' => null,
            'action' => site_url('/cards'),
            'errors' => session('errors') ?? [],
            'rarityOptions' => self::RARITY_OPTIONS,
        ]);
    }

    public function show(int $id): string
    {
        $card = $this->cardModel->find($id);
        if (! $card) {
            throw PageNotFoundException::forPageNotFound('Card not found');
        }

        return view('cards/show', ['card' => $card]);
    }

    public function create()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[120]',
            'rarity' => 'required|in_list[' . $this->allowedRarityValues() . ']',
            'status' => 'required|in_list[wishlist,owned]',
            'image' => 'permit_empty|is_image[image]|max_size[image,4096]|ext_in[image,jpg,jpeg,png,webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => (string) $this->request->getPost('name'),
            'rarity' => (string) $this->request->getPost('rarity'),
            'status' => (string) $this->request->getPost('status'),
        ];

        if ($this->isDuplicateCard($data['name'], $data['rarity'])) {
            return redirect()->back()->withInput()->with('errors', [
                'name' => 'This card with the same rarity already exists.',
            ]);
        }

        $uploadedFile = $this->request->getFile('image');
        if ($uploadedFile && $uploadedFile->isValid() && ! $uploadedFile->hasMoved()) {
            $data['image'] = $this->saveResizedImage($uploadedFile);
        }

        $this->cardModel->insert($data);

        return redirect()->to('/cards')->with('message', 'Card added successfully.');
    }

    public function edit(int $id): string
    {
        $card = $this->cardModel->find($id);
        if (! $card) {
            throw PageNotFoundException::forPageNotFound('Card not found');
        }

        return view('cards/form', [
            'title' => 'Edit Card',
            'card' => $card,
            'action' => site_url('/cards/' . $id),
            'errors' => session('errors') ?? [],
            'rarityOptions' => self::RARITY_OPTIONS,
        ]);
    }

    public function update(int $id)
    {
        $card = $this->cardModel->find($id);
        if (! $card) {
            throw PageNotFoundException::forPageNotFound('Card not found');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[120]',
            'rarity' => 'required|in_list[' . $this->allowedRarityValues() . ']',
            'status' => 'required|in_list[wishlist,owned]',
            'image' => 'permit_empty|is_image[image]|max_size[image,4096]|ext_in[image,jpg,jpeg,png,webp]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => (string) $this->request->getPost('name'),
            'rarity' => (string) $this->request->getPost('rarity'),
            'status' => (string) $this->request->getPost('status'),
        ];

        if ($this->isDuplicateCard($data['name'], $data['rarity'], $id)) {
            return redirect()->back()->withInput()->with('errors', [
                'name' => 'Another card with the same name and rarity already exists.',
            ]);
        }

        $uploadedFile = $this->request->getFile('image');
        if ($uploadedFile && $uploadedFile->isValid() && ! $uploadedFile->hasMoved()) {
            $data['image'] = $this->saveResizedImage($uploadedFile);

            if (! empty($card['image'])) {
                $oldImage = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $card['image'];
                if (is_file($oldImage)) {
                    unlink($oldImage);
                }
            }
        }

        $this->cardModel->update($id, $data);

        return redirect()->to('/cards')->with('message', 'Card updated successfully.');
    }

    public function delete(int $id)
    {
        $card = $this->cardModel->find($id);
        if (! $card) {
            throw PageNotFoundException::forPageNotFound('Card not found');
        }

        if (! empty($card['image'])) {
            $imagePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $card['image'];
            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }

        $this->cardModel->delete($id);

        return redirect()->to('/cards')->with('message', 'Card deleted successfully.');
    }

    private function isDuplicateCard(string $name, string $rarity, ?int $ignoreId = null): bool
    {
        $builder = $this->cardModel
            ->where('name', $name)
            ->where('rarity', $rarity);

        if ($ignoreId !== null) {
            $builder = $builder->where('id !=', $ignoreId);
        }

        return $builder->first() !== null;
    }

    private function allowedRarityValues(): string
    {
        return implode(',', array_keys(self::RARITY_OPTIONS));
    }

    private function saveResizedImage(\CodeIgniter\HTTP\Files\UploadedFile $uploadedFile): string
    {
        $uploadDir = FCPATH . 'uploads';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $newName = $uploadedFile->getRandomName();
        $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;

        service('image')
            ->withFile($uploadedFile->getTempName())
            ->fit(868, 1212, 'center')
            ->save($targetPath);

        return $newName;
    }
}
