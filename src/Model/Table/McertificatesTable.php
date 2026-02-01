<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Mcertificates Model
 *
 * @property \App\Model\Table\PatientsTable&\Cake\ORM\Association\BelongsTo $Patients
 *
 * @method \App\Model\Entity\Mcertificate newEmptyEntity()
 * @method \App\Model\Entity\Mcertificate newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Mcertificate> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Mcertificate get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Mcertificate findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Mcertificate patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Mcertificate> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Mcertificate|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Mcertificate saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Mcertificate>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Mcertificate>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Mcertificate>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Mcertificate> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Mcertificate>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Mcertificate>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Mcertificate>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Mcertificate> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class McertificatesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('mcertificates');
        $this->setDisplayField('currentdiagnosis');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Patients', [
            'foreignKey' => 'patient_id',
            'joinType' => 'INNER',
        ]);
		$this->addBehavior('AuditStash.AuditLog');
		$this->addBehavior('Search.Search');
		$this->searchManager()
			->value('id')
				->add('search', 'Search.Like', [
					//'before' => true,
					//'after' => true,
					'fieldMode' => 'OR',
					'multiValue' => true,
					'multiValueSeparator' => '|',
					'comparison' => 'LIKE',
					'wildcardAny' => '*',
					'wildcardOne' => '?',
					'fields' => ['id'],
				]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('patient_id')
            ->notEmptyString('patient_id');

        $validator
            ->scalar('currentdiagnosis')
            ->maxLength('currentdiagnosis', 255)
            ->requirePresence('currentdiagnosis', 'create')
            ->notEmptyString('currentdiagnosis');

        $validator
            ->date('startdate')
            ->requirePresence('startdate', 'create')
            ->notEmptyDate('startdate');

        $validator
            ->date('enddate')
            ->requirePresence('enddate', 'create')
            ->notEmptyDate('enddate');

        $validator
            ->integer('duration')
            ->requirePresence('duration', 'create')
            ->notEmptyString('duration');

        $validator
            ->date('issuedate')
            ->requirePresence('issuedate', 'create')
            ->notEmptyDate('issuedate');

        $validator
            ->integer('status')
            ->notEmptyString('status');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['patient_id'], 'Patients'), ['errorField' => 'patient_id']);

        return $rules;
    }
}
