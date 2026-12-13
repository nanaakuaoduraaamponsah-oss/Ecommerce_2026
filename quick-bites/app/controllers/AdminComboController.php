<?php
declare(strict_types=1);

class AdminComboController
{
    public function index(): void
    {
        require_admin();
        view('admin/combos', ['title' => 'Combos', 'combos' => Combo::allForAdmin()]);
    }

    public function showCreate(): void
    {
        require_admin();
        $this->form(null, null, ['active' => 1, 'items' => []]);
    }

    public function store(): void
    {
        require_admin();
        csrf_verify();

        [$data, $items, $error] = $this->collect();
        if ($error === null) {
            try {
                Combo::create($this->forDb($data), $items);
            } catch (Throwable $e) {
                error_log('Combo create failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the combo. Please try again.';
            }
        }
        if ($error !== null) {
            $this->form(null, $error, $data + ['items' => $items], 400);
            return;
        }
        flash('success', $data['name'] . ' added to the menu.');
        redirect('/admin/combos');
    }

    public function showEdit(): void
    {
        require_admin();
        $combo = Combo::find((int) ($_GET['id'] ?? 0));
        if (!$combo) {
            $this->notFound();
        }
        $this->form($combo, null, [
            'name'        => $combo['name'],
            'description' => $combo['description'],
            'price'       => $combo['price'],
            'from'        => $combo['available_from'] !== null ? substr((string) $combo['available_from'], 0, 5) : '',
            'until'       => $combo['available_until'] !== null ? substr((string) $combo['available_until'], 0, 5) : '',
            'active'      => (int) $combo['is_active'],
            'items'       => Combo::items((int) $combo['id']),
        ]);
    }

    public function update(): void
    {
        require_admin();
        csrf_verify();

        $combo = Combo::find((int) ($_POST['combo_id'] ?? 0));
        if (!$combo) {
            $this->notFound();
        }

        [$data, $items, $error] = $this->collect();
        if ($error === null) {
            try {
                Combo::update((int) $combo['id'], $this->forDb($data), $items);
            } catch (Throwable $e) {
                error_log('Combo update failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the combo. Please try again.';
            }
        }
        if ($error !== null) {
            $this->form($combo, $error, $data + ['items' => $items], 400);
            return;
        }
        flash('success', $data['name'] . ' updated.');
        redirect('/admin/combos');
    }

    public function toggle(): void
    {
        require_admin();
        csrf_verify();
        Combo::toggleActive((int) ($_POST['combo_id'] ?? 0));
        redirect('/admin/combos');
    }

    public function destroy(): void
    {
        require_admin();
        csrf_verify();

        $combo = Combo::find((int) ($_POST['combo_id'] ?? 0));
        if (!$combo) {
            $this->notFound();
        }
        if (empty($_POST['confirm'])) {
            flash('error', 'Please tick the box to confirm deletion.');
            redirect('/admin/combos/edit?id=' . (int) $combo['id']);
        }

        try {
            Combo::delete((int) $combo['id']);
        } catch (Throwable $e) {
            error_log('Combo delete failed: ' . $e->getMessage());
            flash('error', 'This combo could not be deleted. Hide it instead.');
            redirect('/admin/combos');
        }
        flash('success', $combo['name'] . ' deleted.');
        redirect('/admin/combos');
    }

    // ---------- helpers ----------

    /** @return array{0:array,1:array<int,int>,2:?string} */
    private function collect(): array
    {
        $price = $_POST['price'] ?? '';
        $from  = trim((string) ($_POST['from'] ?? ''));
        $until = trim((string) ($_POST['until'] ?? ''));
        $data  = [
            'name'        => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price'       => is_numeric($price) ? round((float) $price, 2) : 0.0,
            'from'        => $from,
            'until'       => $until,
            'active'      => isset($_POST['active']) ? 1 : 0,
        ];

        // Which products, and how many of each
        $known = [];
        foreach (Product::allForAdmin() as $p) {
            $known[(int) $p['id']] = true;
        }
        $items = [];
        $qtyIn = is_array($_POST['qty'] ?? null) ? $_POST['qty'] : [];
        foreach ($qtyIn as $pid => $q) {
            $pid = (int) $pid;
            $q   = is_numeric($q) ? (int) $q : 0;
            if ($q > 0 && isset($known[$pid])) {
                $items[$pid] = min($q, 20);
            }
        }

        $timeOk = fn(string $t): bool => (bool) preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $t);
        $error  = null;
        if ($data['name'] === '' || mb_strlen($data['name']) > 80) {
            $error = 'Please enter a name (up to 80 characters).';
        } elseif (mb_strlen($data['description']) > 255) {
            $error = 'Description must be 255 characters or fewer.';
        } elseif ($data['price'] <= 0 || $data['price'] > 10000) {
            $error = 'Please enter a valid price.';
        } elseif (!$items) {
            $error = 'Choose at least one menu item for this combo.';
        } elseif (($from === '') !== ($until === '')) {
            $error = 'Set both a start and an end time, or leave both empty for all day.';
        } elseif ($from !== '' && (!$timeOk($from) || !$timeOk($until))) {
            $error = 'Please enter the times as hours and minutes.';
        } elseif ($from !== '' && $from === $until) {
            $error = 'The start and end time cannot be the same.';
        }
        return [$data, $items, $error];
    }

    private function forDb(array $d): array
    {
        $d['from']  = $d['from'] !== '' ? $d['from'] . ':00' : null;
        // "23:59" in the form means the very end of the day (matches the existing Evening Snack Combo)
        $d['until'] = $d['until'] !== '' ? $d['until'] . ($d['until'] === '23:59' ? ':59' : ':00') : null;
        return $d;
    }

    private function form(?array $combo, ?string $error, array $values, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        view('admin/combo_form', [
            'title'    => $combo ? 'Edit combo' : 'Add combo',
            'combo'    => $combo,
            'error'    => $error,
            'values'   => $values,
            'products' => Product::allForAdmin(),
        ]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        view('not_found', ['title' => 'Not found']);
        exit;
    }
}
