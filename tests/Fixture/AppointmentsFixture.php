<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * AppointmentsFixture
 */
class AppointmentsFixture extends TestFixture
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
                'patient_id' => 1,
                'doctor_id' => 1,
                'appointmentdate' => '2026-01-31',
                'appointmenttime' => '20:59:30',
                'status' => 1,
                'created' => '2026-01-31 20:59:30',
                'modified' => '2026-01-31 20:59:30',
            ],
        ];
        parent::init();
    }
}
