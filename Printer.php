<?php

namespace Template;

use Microwave\MultiFire;
use Http\Navigate;
use Web\Channel;

final class Printer extends MultiFire {
    public function __construct(
        private Builder $builder,
        Navigate $navigator,
        private Channel $channel
    ) {
        parent::__construct($navigator);
    }

    public function stream(string $mime, string $method): void {
        $this->navigator->method($method);
        $this->navigator->mime($mime);
        $this->channel->message(
            $this->builder->render(
                $this->navigator->select(),
                $this->navigator->sessionize($this->view())
            )
        );
    }
}
