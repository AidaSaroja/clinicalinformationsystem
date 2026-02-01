<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PatientsFixture
 */
class PatientsFixture extends TestFixture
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
                'name' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'gender' => 'L',
                'phone' => 'Lorem ipsum dolor ',
                'emergencycna' => 'Lorem ipsum dolor sit amet',
                'emergencycnu' => 'Lorem ipsum dolor sit amet',
                'status' => 1,
                'created' => '2026-01-31 20:58:53',
                'modified' => '2026-01-31 20:58:53',
            ],
        ];
        parent::init();
    }
}
