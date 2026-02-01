<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Mcertificate Entity
 *
 * @property int $id
 * @property int $patient_id
 * @property string $currentdiagnosis
 * @property \Cake\I18n\Date $startdate
 * @property \Cake\I18n\Date $enddate
 * @property int $duration
 * @property \Cake\I18n\Date $issuedate
 * @property int $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Patient $patient
 */
class Mcertificate extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'patient_id' => true,
        'currentdiagnosis' => true,
        'startdate' => true,
        'enddate' => true,
        'duration' => true,
        'issuedate' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'patient' => true,
    ];
}
