<?php
declare(strict_types=1);

namespace Yourls\Controller;
use Yourls\Service\YourlsService;

class TestController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        $this->Authentication->addUnauthenticatedActions(['shorten']);
    }
    
    public function shorten(YourlsService $yourls)
    {
        $short = $yourls->shorten('https://example.com');
        $this->set(compact('short'));
    }
}