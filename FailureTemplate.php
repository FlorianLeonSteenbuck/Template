<?php

namespace Template;

use Local\Connector;
use Local\Transport;
use Local\Adapter;

final class FailureTemplate extends Connector {
    public function __construct(
        Adapter $adapter,
        Transport $transport,
        private Builder $builder,
        private $template
    ) {
        parent::__construct($adapter, $transport);
    }

    public function die(int $code, ?string $msg = null): void {
        echo $this->builder->render($this->template, (is_null($msg) ?
            ["code" => $code] :
            ["code" => $code, "msg" => $msg]
        ));
        parent::die($code, $msg);
    }
}
