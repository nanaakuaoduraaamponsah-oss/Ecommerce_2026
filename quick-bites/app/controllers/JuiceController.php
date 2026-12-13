<?php
declare(strict_types=1);

class JuiceController
{
    public function studio(): void
    {
        $sel = JuiceMix::selection([]);
        if (isset($_SESSION['juice_draft']) && is_array($_SESSION['juice_draft'])) {
            $sel = JuiceMix::selection($_SESSION['juice_draft']);   // restore after login
            unset($_SESSION['juice_draft']);
        }
        $mixId = (int) ($_GET['mix'] ?? 0);
        if ($mixId > 0 && ($m = JuiceMix::find($mixId, $this->uid()))) {
            $sel = JuiceMix::selection(['name' => $m['name'], 'fruits' => $m['fruits'],
                'sweetness' => $m['sweetness'], 'ice' => $m['ice'], 'size' => $m['size']]);
        }
        $this->render(null, $sel);
    }

    public function submit(): void
    {
        csrf_verify();

        $sel    = JuiceMix::selection($_POST);
        if (!current_user()) {
            $_SESSION['juice_draft'] = $sel;      // so the blend is still there after login
            require_login_to_order('/juice');
        }
        $action = $_POST['action'] ?? 'cart';
        $qty    = max(1, min(20, (int) ($_POST['quantity'] ?? 1)));
        $error  = JuiceMix::validate($sel);

        if ($error === null && $action === 'save') {
            if (!current_user()) {
                flash('error', 'Please log in to save favourites.');
                redirect('/login');
            }
            if (JuiceMix::countForUser($this->uid()) >= JuiceMix::MAX_FAVOURITES) {
                $error = 'You can save up to ' . JuiceMix::MAX_FAVOURITES . ' favourites. Delete one first.';
            }
        }

        if ($error !== null) {
            $this->render($error, $sel, 400);
            return;
        }

        if ($action === 'save') {
            JuiceMix::save($this->uid(), $sel);
            flash('success', '"' . $sel['name'] . '" saved to your favourites.');
            redirect('/juice');
        }

        Cart::addJuice($sel, $qty);
        flash('success', '"' . $sel['name'] . '" added to your cart.');
        redirect('/cart');
    }

    /** One-tap reorder of a saved or featured blend. */
    public function addMix(): void
    {
        require_login_to_order('/juice');
        csrf_verify();

        $mix = JuiceMix::find((int) ($_POST['mix_id'] ?? 0), $this->uid());
        if (!$mix || !$mix['valid']) {
            flash('error', 'Sorry, that blend is not available right now.');
            redirect('/juice');
        }

        Cart::addJuice(JuiceMix::selection([
            'name' => $mix['name'], 'fruits' => $mix['fruits'],
            'sweetness' => $mix['sweetness'], 'ice' => $mix['ice'], 'size' => $mix['size'],
        ]), 1);
        flash('success', '"' . $mix['name'] . '" added to your cart.');
        redirect('/cart');
    }

    public function destroy(): void
    {
        require_login();
        csrf_verify();
        JuiceMix::deleteOwn((int) ($_POST['mix_id'] ?? 0), $this->uid());
        flash('success', 'Favourite deleted.');
        redirect('/juice');
    }

    private function uid(): int
    {
        return (int) (current_user()['id'] ?? 0);
    }

    private function render(?string $error, array $sel, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        view('juice', [
            'title'      => 'Juice Mix Studio',
            'fruits'     => JuiceMix::fruits(),
            'sel'        => $sel,
            'error'      => $error,
            'favourites' => $this->uid() ? JuiceMix::favouritesForUser($this->uid()) : [],
            'featured'   => JuiceMix::featured(),
        ]);
    }
}