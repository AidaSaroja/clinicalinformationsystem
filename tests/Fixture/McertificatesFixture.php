<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * McertificatesFixture
 */
class McertificatesFixture extends TestFixture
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
                'currentdiagnosis' => 'Lorem ipsum dolor sit amet',
                'startdate' => '2026-01-31',
                'enddate' => '2026-01-31',
                'duration' => 1,
                'issuedate' => '2026-01-31',
                'status' => 1,
                'created' => '2026-01-31 20:57:21',
                'modified' => '2026-01-31 20:57:21',
            ],
        ];
        parent::init();
    }
}
