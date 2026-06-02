<?php

namespace Template;

use Microwave\Opener;
use Http\Navigate;

class Cutter implements Opener {
    public function __construct(private Builder $builder) {
    }

    public function open(
        string $method, string $mime, Navigate $navigator, mixed $view
    ): mixed {
        return $this->builder->render(
            $navigator->select(),
            $navigator->sessionize($view)
        );
    }
}
