<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;

class RefundTest extends TestCase
{
    public function test_guest_cannot_access_refund_management(): void
    {
        $response = $this->get(route('admin.refunds.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_refund_details(): void
    {
        $response = $this->get(route('admin.refunds.show', 1));

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_initiate_refund(): void
    {
        $response = $this->post(route('admin.refunds.store', 1), [
            'amount' => 100,
            'reason' => 'Customer cancellation',
        ]);

        $response->assertRedirect(route('login'));
    }
}
