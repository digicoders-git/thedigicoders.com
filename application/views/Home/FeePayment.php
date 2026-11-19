<!DOCTYPE html>
<html lang="en">
<head>
<title>Online Fee Payment Portal | DigiCoders Technologies</title>
<meta name="description" content="Make secure online fee payment for IT training, internship programs, and software development courses at DigiCoders Technologies in Lucknow, India.">

<meta property="og:title" content="Online Fee Payment Portal | DigiCoders Technologies" />
<meta property="og:description" content="Make secure online fee payment for IT training, internship programs, and software development courses at DigiCoders Technologies in Lucknow, India." />

<?php include('include/headerlinks.php') ?>

</head>
<body>
<?php include('include/header.php') ?>

<div class="page-content bg-dark">
    <div class="section-area section-sp3 ovpr-dark bg-fix appointment-box" style="background-image:url(/assets/images/banner/banner4.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-md-12 heading-bx style1 text-white text-center">
                    <h1 class="title-head">Fee Payment</h1>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <form id="reg" class="form-horizontal mb-5" action="/Home/SubmitFeePayment" method="post">
					<?php
                                $csrf = array(
                               'name' => $this->security->get_csrf_token_name(),
                               'hash' => $this->security->get_csrf_hash());                  
                            ?>
							<input type="hidden" name="<?=$csrf['name'];?>" value="<?=$csrf['hash'];?>" />
                        <!-- @Html.Raw(TempData["alert"]) -->
                        <div class="row form-group">
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <input class="form-control" type="text" name="RegistrationID" placeholder="Enter Your Registration id" required />
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12">
                                <div class="col-lg-12 text-center">
                                    <button name="submit" type="submit" value="Submit" class="btn button-md mobile-btn">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            <br />
        </div>
        <!-- @*<img loading="lazy" src="~/assets/images/background/appointment-bg.png" class="appoint-bg" alt="">*@ -->
    </div>
</div>
    

<?php include('include/footer.php') ?>
<?php include('include/jslinks.php') ?>
</body>
</html>

