<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Appointment $appointment
 * @var \Cake\Collection\CollectionInterface|string[] $patients
 * @var \Cake\Collection\CollectionInterface|string[] $doctors
 */
?>
<!--Header-->
<div class="row text-body-secondary">
	<div class="col-10">
		<h1 class="my-0 page_title"><?php echo $title; ?></h1>
		<h6 class="sub_title text-body-secondary"><?php echo $system_name; ?></h6>
	</div>
	<div class="col-2 text-end">
		<div class="dropdown mx-3 mt-2">
			<button class="btn p-0 border-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa-solid fa-bars text-primary"></i>
			</button>
				<div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
            <?= $this->Html->link(__('List Appointments'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?>
				</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
    <div class="card-body text-body-secondary">

    <div class="card-title mb-0 mt-3">Appointment Details</div>
    <div class="tricolor_line mb-3"></div>

            <?= $this->Form->create($appointment) ?>
            <fieldset>
            
                    <?php echo $this->Form->control('patient_id', ['options' => $patients, 'empty' => 'Select Your Name', 'class' => 'form-select']); ?>
                    <?php echo $this->Form->control('doctor_id', ['options' => $doctors, 'empty' => 'Select Doctor', 'class' => 'form-select']); ?>
                <div class="row">
                    <div class="col-md-6">
                        <?php echo $this->Form->control('appointmentdate', ['type' => 'date', 'label' => 'Appointment Date']); ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $this->Form->control('appointmenttime', ['type' => 'time', 'label' => 'Appointment Time']); ?>
                    </div>
                </div>

               
            </fieldset>
				<div class="text-end">
				  <?= $this->Form->button('Reset', ['type' => 'reset', 'class' => 'btn btn-outline-warning']); ?>
				  <?= $this->Form->button(__('Submit'),['type' => 'submit', 'class' => 'btn btn-outline-primary']) ?>
                </div>
        <?= $this->Form->end() ?>
    </div>
</div>