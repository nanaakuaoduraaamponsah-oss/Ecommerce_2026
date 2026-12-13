<?php
declare(strict_types=1);

/** Admin side of the Juice Studio: fruits and the featured ("Community Blends") mixes. */
class AdminJuiceController
{
    public function index(): void
    {
        require_admin();
        $usage = [];
        foreach (Fruit::all() as $f) {
            $usage[(int) $f['id']] = Fruit::mixesUsing((int) $f['id']);
        }
        view('admin/juice', [
            'title'   => 'Juice Studio',
            'fruits'  => Fruit::all(),
            'usage'   => $usage,
            'mixes'   => JuiceMix::featured(),
        ]);
    }

    // ---------- Fruits ----------

    public function fruitNew(): void
    {
        require_admin();
        $this->fruitForm(null, null, ['color' => '#ffb703', 'price' => '']);
    }

    public function fruitCreate(): void
    {
        require_admin();
        csrf_verify();

        [$data, $error] = $this->collectFruit(null);
        if ($error === null) {
            try {
                Fruit::create($data['name'], $data['price'], $data['color']);
            } catch (Throwable $e) {
                error_log('Fruit create failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the fruit. Please try again.';
            }
        }
        if ($error !== null) {
            $this->fruitForm(null, $error, $data, 400);
            return;
        }
        flash('success', $data['name'] . ' added to the Juice Studio.');
        redirect('/admin/juice');
    }

    public function fruitEdit(): void
    {
        require_admin();
        $fruit = Fruit::find((int) ($_GET['id'] ?? 0));
        if (!$fruit) {
            $this->notFound();
        }
        $this->fruitForm($fruit, null, $fruit);
    }

    public function fruitUpdate(): void
    {
        require_admin();
        csrf_verify();

        $fruit = Fruit::find((int) ($_POST['fruit_id'] ?? 0));
        if (!$fruit) {
            $this->notFound();
        }

        [$data, $error] = $this->collectFruit((int) $fruit['id']);
        if ($error === null) {
            try {
                Fruit::update((int) $fruit['id'], $data['name'], $data['price'], $data['color']);
            } catch (Throwable $e) {
                error_log('Fruit update failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the fruit. Please try again.';
            }
        }
        if ($error !== null) {
            $this->fruitForm($fruit, $error, $data, 400);
            return;
        }
        flash('success', $data['name'] . ' updated.');
        redirect('/admin/juice');
    }

    public function fruitToggle(): void
    {
        require_admin();
        csrf_verify();
        Fruit::toggle((int) ($_POST['fruit_id'] ?? 0));
        redirect('/admin/juice');
    }

    public function fruitDelete(): void
    {
        require_admin();
        csrf_verify();

        $fruit = Fruit::find((int) ($_POST['fruit_id'] ?? 0));
        if (!$fruit) {
            $this->notFound();
        }
        if (empty($_POST['confirm'])) {
            flash('error', 'Please tick the box to confirm deletion.');
            redirect('/admin/juice/fruit/edit?id=' . (int) $fruit['id']);
        }

        $used = Fruit::mixesUsing((int) $fruit['id']);
        if ($used > 0) {
            flash('error', $fruit['name'] . ' is used in ' . $used . ' saved mix' . ($used === 1 ? '' : 'es')
                . ', so it cannot be deleted. Mark it unavailable instead.');
            redirect('/admin/juice');
        }

        try {
            Fruit::delete((int) $fruit['id']);
        } catch (Throwable $e) {
            error_log('Fruit delete failed: ' . $e->getMessage());
            flash('error', 'This fruit could not be deleted. Mark it unavailable instead.');
            redirect('/admin/juice');
        }
        flash('success', $fruit['name'] . ' deleted.');
        redirect('/admin/juice');
    }

    // ---------- Featured mixes ----------

    public function mixNew(): void
    {
        require_admin();
        $this->mixForm(null, null, array_merge(JuiceMix::selection([]), ['name' => '']));
    }

    public function mixCreate(): void
    {
        require_admin();
        csrf_verify();

        [$sel, $error] = $this->collectMix();
        if ($error === null) {
            try {
                JuiceMix::createFeatured((int) current_user()['id'], $sel);
            } catch (Throwable $e) {
                error_log('Featured mix create failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the mix. Please try again.';
            }
        }
        if ($error !== null) {
            $this->mixForm(null, $error, $sel, 400);
            return;
        }
        flash('success', $sel['name'] . ' added to the featured blends.');
        redirect('/admin/juice');
    }

    public function mixEdit(): void
    {
        require_admin();
        $mix = JuiceMix::findFeatured((int) ($_GET['id'] ?? 0));
        if (!$mix) {
            $this->notFound();
        }
        $this->mixForm($mix, null, $mix);
    }

    public function mixUpdate(): void
    {
        require_admin();
        csrf_verify();

        $mix = JuiceMix::findFeatured((int) ($_POST['mix_id'] ?? 0));
        if (!$mix) {
            $this->notFound();
        }

        [$sel, $error] = $this->collectMix();
        if ($error === null) {
            try {
                JuiceMix::updateFeatured((int) $mix['id'], $sel);
            } catch (Throwable $e) {
                error_log('Featured mix update failed: ' . $e->getMessage());
                $error = 'Something went wrong saving the mix. Please try again.';
            }
        }
        if ($error !== null) {
            $this->mixForm($mix, $error, $sel, 400);
            return;
        }
        flash('success', $sel['name'] . ' updated.');
        redirect('/admin/juice');
    }

    public function mixDelete(): void
    {
        require_admin();
        csrf_verify();

        $mix = JuiceMix::findFeatured((int) ($_POST['mix_id'] ?? 0));
        if (!$mix) {
            $this->notFound();
        }
        if (empty($_POST['confirm'])) {
            flash('error', 'Please tick the box to confirm deletion.');
            redirect('/admin/juice/mix/edit?id=' . (int) $mix['id']);
        }
        JuiceMix::deleteFeatured((int) $mix['id']);
        flash('success', $mix['name'] . ' deleted.');
        redirect('/admin/juice');
    }

    // ---------- helpers ----------

    /** @return array{0:array,1:?string} */
    private function collectFruit(?int $exceptId): array
    {
        $price = $_POST['price'] ?? '';
        $data  = [
            'name'  => trim((string) ($_POST['name'] ?? '')),
            'price' => is_numeric($price) ? round((float) $price, 2) : -1.0,
            'color' => strtolower(trim((string) ($_POST['color'] ?? ''))),
        ];

        $error = null;
        if ($data['name'] === '' || mb_strlen($data['name']) > 40) {
            $error = 'Please enter a fruit name (up to 40 characters).';
        } elseif ($data['price'] < 0 || $data['price'] > 100) {
            $error = 'Please enter a price between 0 and 100.';
        } elseif (!preg_match('/^#[0-9a-f]{6}$/', $data['color'])) {
            $error = 'Please pick a colour.';
        } elseif (Fruit::nameTaken($data['name'], $exceptId)) {
            $error = 'There is already a fruit with that name.';
        }
        return [$data, $error];
    }

    /** @return array{0:array,1:?string} */
    private function collectMix(): array
    {
        $sel         = JuiceMix::selection($_POST);
        $name        = trim((string) ($_POST['name'] ?? ''));
        $sel['name'] = mb_substr($name, 0, 40);   // keep it blank on redisplay if it was left blank
        $error       = null;
        if ($name === '') {
            $error = 'Please give the blend a name.';
        } else {
            $error = JuiceMix::validate($sel);
        }
        return [$sel, $error];
    }

    private function fruitForm(?array $fruit, ?string $error, array $values, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        view('admin/fruit_form', [
            'title'  => $fruit ? 'Edit fruit' : 'Add fruit',
            'fruit'  => $fruit,
            'error'  => $error,
            'values' => $values,
            'used'   => $fruit ? Fruit::mixesUsing((int) $fruit['id']) : 0,
        ]);
    }

    private function mixForm(?array $mix, ?string $error, array $values, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        view('admin/mix_form', [
            'title'  => $mix ? 'Edit blend' : 'Add blend',
            'mix'    => $mix,
            'error'  => $error,
            'values' => $values,
            'fruits' => JuiceMix::fruits(),
        ]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        view('not_found', ['title' => 'Not found']);
        exit;
    }
}
