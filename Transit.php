<?php

namespace Template;

use Wall\Construct;
use Http\Navigate;
use Http\Router;

abstract class Transit implements Navigate {
    private ?Navigate $region = null;
    private array $session = [];
    private array $params = [];
    private ?string $language = null;

    private bool $selected = false;
    private bool $carrier = false;
    private array $annotate = [];
    private $select = null;

    public function __construct(
        private object $template,
        array $local,
        array $reason,
        array $msg,
        private ?Router $router = null
    ) {
        $this->session = [
            "method" => Construct::GET,
            "local" => $local,
            "reason" => $reason,
            "msg" => $msg
        ];
    }

    final protected function template(): object {
        return $this->template;
    }

    final public function language(string $language): void {
        $this->language = $language;
    }

    final public function path(string...$path): void {
        if (!is_null($this->region)) {
            $this->region->path(...$path);
            return;
        }
        if (is_null($this->router)) {
            return;
        }
        $this->region = $this->router->route(...$path);
    }

    final public function params(array $params): void {
        if (!is_null($this->region)) {
            $this->region->params($params);
            return;
        }
        $this->params = $params;
    }
    
    final public function method(string $method): void {
        if (!is_null($this->region)) {
            $this->region->method($method);
            return;
        }
    }

    public function mime(string $mime): void {
        // template for mime routing
    }

    final public function carrier(): bool {
        if (!is_null($this->region)) {
            return $this->region->carrier();
        }

        if (!$this->selected) {
            $this->control($this->session["method"], $this->params);
        }
        return $this->carrier;
    }

    final public function annotate(): array {
        if (!is_null($this->region)) {
            return $this->region->annotate();
        }

        if (!$this->selected) {
            $this->control($this->session["method"], $this->params);
        }
        return $this->annotate;
    }

    final public function select() {
        if (!is_null($this->region)) {
            return $this->region->select();
        }

        if (!$this->selected) {
            $this->control($this->session["method"], $this->params);
        }
        $select = $this->select;
        $this->selected = false;
        $this->set(null);
        return $select;
    }

    final public function sessionize($data = null): array {
        if (is_null($data)) {
            return $this->session;
        }

        $session = $this->session;
        if (!is_null($this->language)) {
            $session["local"] = $session["local"][$this->language];
            $session["reason"] = $session["reason"][$this->language];
            $session["msg"] = $session["msg"][$this->language];
        }

        $session["data"] = $data;
        return $session;
    }

    final protected function set(
        $template, bool $carrier = false, array $annotate = []
    ): void {
        $this->select = $template;
        $this->carrier = $carrier;
        $this->annotate = $annotate;
    }

    abstract protected function control(string $method, array $params): void;
}
