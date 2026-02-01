<!DOCTYPE html>
<html>

<head>
    <title>Medical Certificate</title>
    <style>
        @page {
            margin: 0px 0px 0px 0px !important;
            padding: 0px 0px 0px 0px !important;
        }

        .middle {
        text-align: center;
        padding-top: 50px; /* Add padding at the top */
        padding-bottom: 50px; /* Add padding at the bottom */
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
        }

        .content {
            margin-left: 70px;
            margin-right: 70px;
        }

        .justify {
            text-align: justify;
        }


        .underline {
            text-decoration: underline;
        }

        .heading {
            text-align: center;
            font-size: 18px;  /* Reduced font size for heading */
            font-weight: bold;
        }

        .qr {
            width: 100px;
        }
    </style>
</head>

<body>

    <br/>
    <!-- Top image -->
    <div class="middle">
        <?php echo $this->Html->image('../img/surat/topside.png', ['width' => '50%', 'fullBase' => true]) ?>
    </div>
    <br/>

    <!-- Reference No Table -->

    <div class="content">
        <table width="320px" align="right">
        <tr>
            <td width="80%" class="text-end">Reference No &nbsp;: &nbsp;</td>
            <td><?= $mcertificate->id ?></td>
        </tr>
    </table>
    <br/><br/>

    <!-- Heading -->
    <div class="heading">
        <strong>MEDICAL CERTIFICATE</strong>
    </div>

    <br/><br/>

    <!-- Certificate Details -->
    <div class="justify">
        I hereby certify that I have examined: Mr./Ms./Mrs. <span class="underline"><?= $mcertificate->patient->name ?></span> and found that:

        <br/><br/>

        (a) He/She is unfit to perform his/her duties properly for <span class="underline"><?= $mcertificate->duration === null ? '' : $this->Number->format($mcertificate->duration) ?></span> day(s),
        from <span class="underline"><?= h($mcertificate->startdate->i18nFormat('dd/MM/yyyy')) ?></span> to
        <span class="underline"><?= h($mcertificate->enddate->i18nFormat('dd/MM/yyyy')) ?></span>
        because of <span class="underline"><?= h($mcertificate->currentdiagnosis) ?></span>

        <br/><br/>

        (b) He/She may resume duty on 09/06/2025.

        <br/><br/>

        (c) He/She is required to return for further examination on: ____________.

        <br/><br/>

        (Strike out (b) or (c) whichever is not applicable)

        <br/><br/>

        Date: <?= h($mcertificate->issuedate->i18nFormat('dd/MM/yyyy')) ?>

        <br/><br/>

        (This is a computer-generated MC, no signature required)

        <br/><br/>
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

    <br/>

<table>
    <tr>
        <td width="5%" class="right">
            <img src="http://localhost/clinicinformationsystem/js/qr-pdf/qrcode.php?s=qrh&d=<?php echo $this->request->getUri(); ?>" class="qr">
        </td>
    </tr>
</table>

    <br/><br/>

    <!-- Bottom image -->
    <div class="middle">
        <?php echo $this->Html->image('../img/surat/logoInnovaHealth.png', ['width' => '50%', 'fullBase' => true]) ?>
    </div>
</body>
</html>
