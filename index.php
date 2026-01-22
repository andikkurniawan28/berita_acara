<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Berita Acara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include('style.php') ?>
</head>
<?php include('data.php'); ?>
<body>
    <?php include('navbar.php') ?>
    <div class="container-fluid">
        <div class="row">
            <?php include('doc_preview.php') ?>
            <?php include('control_form.php') ?>
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include('ekspor_pdf.php') ?>
<?php include('script_doc.php') ?>

</html>
