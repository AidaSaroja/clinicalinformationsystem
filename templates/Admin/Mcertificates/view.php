<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Mcertificate $mcertificate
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
				<li><?= $this->Html->link(__('Edit Mcertificate'), ['action' => 'edit', $mcertificate->id], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Form->postLink(__('Delete Mcertificate'), ['action' => 'delete', $mcertificate->id], ['confirm' => __('Are you sure you want to delete # {0}?', $mcertificate->id), 'class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><hr class="dropdown-divider"></li>
				<li><?= $this->Html->link(__('List Mcertificates'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Html->link(__('New Mcertificate'), ['action' => 'add'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->
<div class="row">
	<div class="col-md-9">
		<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
			<div class="card-body text-body-secondary">

<style>

    .justify {
        text-align: justify;
    }

    .top{
        width:100%;
        margin:auto;
    }
    .one{
        width:50%;
        height:25px;
        background: #6d6dff;
        float:left;
    }
    .two{
        margin:left 50%;
        height:25px;
        background: #4dff91;
    }
</style>
<section class="top">
    <div class="one"></div>
    <div class="two"></div>
</section>

<div class="text-center my-4 me-5">
    <?php echo $this->Html->image('../img/surat/topside.png', ['width' => '50%']) ?>
</div>
<hr/>

<td width= "80%" class="text-end"> Reference No &nbsp;: &nbsp;</td>
<td>
    <?php 
        // Always use the id as the reference number
        echo $mcertificate->id;
    ?>
</td>
<br/> <br/>
<div style="text-align: center; width: 100%;">
    <strong>MEDICAL CERTIFICATE</strong>
</div>
<br/> <br/>
<div class="justify">
    I hereby certify that I have examined: Mr./Ms./Mrs. <span style="text-decoration: underline;">
    <?= $mcertificate->patient->name ?> </span> and found that:

    <br/> <br/>
    (a) He/She is unfit to perform his/her duties properly for <span style="text-decoration: underline;">
    <?= $mcertificate->duration === null ? '' : $this->Number->format($mcertificate->duration) ?> </span> day(s), 
    from <span style="text-decoration: underline;"> <?= h($mcertificate->startdate->i18nFormat('dd/MM/yyyy')) ?> </span> to 
    <span style="text-decoration: underline;"> <?= h($mcertificate->enddate->i18nFormat('dd/MM/yyyy')) ?> </span> 
    because of <span style="text-decoration: underline;"> <?= h($mcertificate->currentdiagnosis) ?></span>

    <br/> <br/>
    (b) He/She may resume duty on 09/06/2025.

    <br/> <br/>
    (c) He/She is required to return for further examination on: ____________.
    
    <br/> <br/>
    (Strike out (b) or (c) whichever is not applicable)

    <br/> <br/>
    Date: <?= h($mcertificate->issuedate->i18nFormat('dd/MM/yyyy')) ?>

    <br/> <br/>
        (This is computer generated mc 
        no signature required)
    </span>
    <br/>
    <strong>Signature</strong>
    <br/>
    InnovaHealth
    <br/>
    Jalan Pulau Indah Au10/A, 
    <br/>
    Puncak Perdana, 
    <br/>
    40150 Shah Alam, 
    <br/>
    Selangor,
    <br/>
    Malaysia.
</div>

<hr/>
<td class="text-end">
    <div id="qr" align="center"></div>
    <script type="text/javascript">
        // Ensure the QRCodeStyling library is available
        if (typeof QRCodeStyling !== "undefined") {
            const qrCode = new QRCodeStyling({
                width: 130,
                height: 130,
                margin: 0,
                data: "<?php echo $this->request->getUri(); ?>",
                dotsOptions: {
                    type: "dots"
                },
                cornersSquareOptions: {
                    type: "dots",
                    color: "#007bff",
                },
                cornersDotOptions: {
                    type: "dots"
                },
                backgroundOptions: {
                    //color: "#ffffff",  // Set background color if needed
                },
                imageOptions: {
                    crossOrigin: "anonymous",
                    margin: 20
                }
            });

            qrCode.append(document.getElementById("qr"));
        } else {
            console.error("QRCodeStyling library not found.");
        }
    </script>
</td>

<br/>
<div class="text-center my-4 me-5">
    <?php echo $this->Html->image('../img/surat/logoInnovaHealth.png', ['width' => '50%']) ?>
</div>

			</div>
		</div>
	</div>
	<div class="col-md-3">
        <div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
            <div class="card-body">
                <div class="card-title mb-0">Medical Certificate Data</div>
                <div class="tricolor_line mb-3"></div>
                <div class="table-responsive">
                    <table class="table tabe-sm table-hover">
                <tr>
                    <th><?= __('Duration') ?></th>
                    <td><?= $mcertificate->duration === null ? '' : $this->Number->format($mcertificate->duration) ?></td>
                </tr>
                <tr>
                    <th><?= __('Startdate') ?></th>
                    <td><?= h($mcertificate->startdate->i18nFormat('dd/MM/yyyy')) ?></td>
                </tr>
                <tr>
                    <th><?= __('Enddate') ?></th>
                    <td><?= h($mcertificate->enddate->i18nFormat('dd/MM/yyyy')) ?></td>
                </tr>
                <tr>
                    <th><?= __('Issuedate') ?></th>
                    <td><?= h($mcertificate->issuedate->i18nFormat('dd/MM/yyyy')) ?></td>
                </tr>
                <tr>
                    </table>
                </div>
                    <?php echo $this->Html->link(__('Download PDF'), ['action' => 'pdf', $mcertificate->id], ['class' => 'btn btn-sm btn-outline-primary', 'escapeTitle' => false]) ?>
            </div>
        </div>
    </div>
</div>



