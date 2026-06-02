<?php

namespace Template;

interface Builder {
    public function render($template, $view, $partials = null);
}
