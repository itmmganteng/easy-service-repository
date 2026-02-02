<?php

namespace Itmm\EasyRepository;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Itmm\EasyRepository
 */
class EasyRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'itmm-repository';
    }
}
