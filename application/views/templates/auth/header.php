<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Sales Order System - PT Maju Jaya">
	<meta name="author" content="PT Maju Jaya">

	<link rel="preconnect" href="https://fonts.gstatic.com">

	<title><?= isset($title) ? $title . ' - ' : '' ?>Sales Order - PT Maju Jaya</title>

	<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">

	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
	<style>

	body{
		background: linear-gradient(
			135deg,
			#69b8ff 0%,
			#4da3f7 50%,
			#3994f0 100%
		);
		min-height:100vh;
		position:relative;
		overflow:hidden;
	}

	body::before{
		content:'';
		position:fixed;
		top:-250px;
		left:-250px;
		width:700px;
		height:700px;
		border-radius:50%;
		background:rgba(255,255,255,.08);
		z-index:0;
	}

	body::after{
		content:'';
		position:fixed;
		bottom:-300px;
		right:-300px;
		width:800px;
		height:800px;
		border-radius:50%;
		background:rgba(255,255,255,.08);
		z-index:0;
	}

	/* Supaya isi tampil di atas background */
	.container,
	.row{
		position:relative;
		z-index:1;
	}

	.card{
		border:none;
		border-radius:25px;
		box-shadow:0 15px 40px rgba(0,0,0,.15);
	}

	.card-body{
		padding:40px;
	}

	.header-top{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:20px;
	}

	.login-header{
    text-align:center;
    margin-bottom:15px;
	}

	.company-logo{
    color:white;
    font-size:55px;
	}

	.company-title{
    color:white;
    font-size:60px;
	font-family:'Outfit',sans-serif;
    font-weight:700;
    margin:0;
    letter-spacing:1px;
	}

	.company-subtitle{
    color:white;
    font-size:20px;
    margin-top:8px;
    margin-bottom:0;
    opacity:.95;
	}

	.company-divider{
    width:2px;
    height:55px;
    background:rgba(255,255,255,.8);
	}

	.company-text h1{
		font-size:70px;
		font-weight:800;
		margin:0;
		color:white;
		line-height:1;
	}

	.company-text p{
		font-size:22px;
		margin-top:10px;
		color:white;
	}

	.form-label{
		font-weight:600;
		color:#444;
	}

	.form-control{
		height:50px;
		border-radius:8px;
	}

	.input-group-text{
		background:white;
	}

	.btn-login{
		height:50px;
		border-radius:10px;
		font-weight:600;
		background:#3f84f8;
		border:none;
	}

	.btn-login:hover{
		background:#2d74ea;
	}

	</style>
</head>
<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-12 col-md-10 col-lg-8 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">
