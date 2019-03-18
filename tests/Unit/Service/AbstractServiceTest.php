<?php

namespace Tests\Unit\Service;


use App\User as UserEntity;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Class AbstractServiceTest
 * @package Tests\Unit
 */
abstract class AbstractServiceTest extends TestCase
{
    /**
     * @var UserEntity
     */
    protected $user;

    public function setUp()
    {
        parent::setUp();
        DB::beginTransaction();
        $this->mockUser();
    }

    public function tearDown()
    {
        DB::rollBack();
    }

    protected function mockUser()
    {
        $this->user = factory(UserEntity::class)->create();
    }
}
