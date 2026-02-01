<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Mcertificate $mcertificate
 * @var \Cake\Collection\CollectionInterface|string[] $patients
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
            <?= $this->Html->link(__('List Mcertificates'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?>
				</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
    <div class="card-body text-body-secondary">

    <div class="card-title mb-0 mt-3">Medical Certificate Details</div>
    <div class="tricolor_line mb-3"></div>

            <?= $this->Form->create($mcertificate) ?>
            <fieldset>
                
                    <?php echo $this->Form->control('patient_id', ['options' => $patients, 'empty' => 'Select The Name', 'class' => 'form-select']); ?>
                    <?php echo $this->Form->control('currentdiagnosis', ['label' => 'Current Diagnosis']); ?>
                <div class="row">
                    <div class="col-md-6">
                        <?php echo $this->Form->control('startdate', ['type' => 'date', 'label' => 'Start Date']); ?>
                    </div>
                    <div class="col-md-6">
                        <?php echo $this->Form->control('enddate', ['type' => 'date', 'label' => 'End Date']); ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <?php echo $this->Form->control('duration', ['type' => 'duration', 'label' => 'Duration']); ?>
                    </div>
                    <div class="col-md-6">
                    <?php echo $this->Form->control('issuedate', ['type' => 'date','label' => 'Issue Date','default' => date('Y-m-d')]); // current date
                    // Set the default value to the current date in Y-m-d format (e.g., 2026-01-31)]);?>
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    const startdateField = document.getElementById('startdate');
    const enddateField = document.getElementById('enddate');
    const durationField = document.getElementById('duration');
    const issueDateField = document.getElementById('issuedate'); // Assuming this is the issue date field (as an int)

    // Convert issueDate (assuming it's an integer, like timestamp) to a valid date
    const issueDateInt = parseInt(issueDateField.value, 10); // Convert issueDate value to integer (if it's a timestamp)
    
    // Check if issueDateInt is a valid integer
    if (!isNaN(issueDateInt)) {
        const issueDate = new Date(issueDateInt * 1000); // Convert timestamp (in seconds) to milliseconds
        console.log('Issue Date:', issueDate);  // Check the issue date in the console
    }

    // Function to calculate and update duration
    function calculateDuration() {
        const startDate = new Date(startdateField.value);
        const endDate = new Date(enddateField.value);

        // Check if both dates are valid
        if (!isNaN(startDate) && !isNaN(endDate)) {
            const diffTime = Math.abs(endDate - startDate); // Absolute difference in milliseconds
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)); // Convert milliseconds to days
            durationField.value = diffDays; // Set only the number of days, without ' day(s)'
        }
    }

    // Add event listeners to recalculate duration when either date changes
    startdateField.addEventListener('change', calculateDuration);
    enddateField.addEventListener('change', calculateDuration);
});

</script>
