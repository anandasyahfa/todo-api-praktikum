<?php

namespace Tests\Unit;

use App\Models\Todo;
use App\Models\User;
use App\Policies\TodoPolicy;
use PHPUnit\Framework\TestCase;

class TodoUnitTest extends TestCase
{
    public function test_status_label_returns_selesai_when_completed(): void
    {
        $todo = new Todo(['is_completed' => true]);
        $this->assertEquals('Selesai',$todo->status_label);
    }

    public function test_status_label_returns_belum_selesai_when_incomplete(): void
    {
        $todo = new Todo(['is_completed' => false]);
        $this->assertEquals('Belum Selesai',$todo->status_label);
    }

    public function test_policy_denies_other_user_from_updating_todo(): void
    {
        $policy = new TodoPolicy();
        $owner = new User();$owner->id = 1;

        $otherUser = new User();$otherUser->id = 2;

        $todo = new Todo(['user_id' => 1]);

        $this->assertTrue($policy->update($owner,$todo));
        $this->assertFalse($policy->update($otherUser,$todo));
    }
}
