<?php

namespace App\Livewire\Concerns;

/**
 * For pages whose form posts straight to a Fortify route: shows the errors Fortify redirected back with.
 */
trait ShowsSessionErrors
{
    public function mountShowsSessionErrors(): void
    {
        $errors = session('errors')?->getBag('default');

        if ($errors) {
            $this->setErrorBag($errors);
        }
    }
}
