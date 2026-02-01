<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * DoctorsFixture
 */
class DoctorsFixture extends TestFixture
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
                'speciality' => 'Lorem ipsum dolor sit amet',
                'contact' => 'Lorem ipsum dolor ',
                'status' => 1,
                'created' => '2026-01-31 20:56:52',
                'modified' => '2026-01-31 20:56:52',
            ],
        ];
        parent::init();
    }
}
