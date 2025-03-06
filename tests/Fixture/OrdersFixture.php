<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrdersFixture
 */
class OrdersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'customer_id' => 1,
                'order_date' => '2025-03-06 01:49:44',
                'status' => 'Lorem ipsum dolor sit amet',
                'total_amount' => 1.5,
                'created' => '2025-03-06 01:49:44',
                'modified' => '2025-03-06 01:49:44',
            ],
        ];
        parent::init();
    }
}
