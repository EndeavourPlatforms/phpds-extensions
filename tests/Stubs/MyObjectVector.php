<?php

namespace Endeavour\DsExtensions\Tests\Stubs;

use Ds\Vector;
use Endeavour\DsExtensions\SeqTrait;

class MyObjectVector
{
    use SeqTrait;
    public function __construct(MyObject ... $object)
    {
        $this->vector = new Vector($object);
    }
}