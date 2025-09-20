<?php 
include"header.php";
include "config.php";
require_once('PHPMailer/PHPMailerAutoload.php');
require_once('PHPMailer/class.phpmailer.php');
require_once('PHPMailer/class.smtp.php');

$current_date = date('m/d/y');  
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $messages = $_POST['message'];
    $sql = "INSERT INTO `email_to_chairman`(`name`,`email`,`date`,`text`) VALUES ('$name','$email','$date','$messages')";
    //echo $sql; exit;
    $res = mysqli_query($conn,$sql);
    $result = array();
    // if(mysqli_num_rows($res) > 0){
    //     while($row = mysqli_fetch_assoc($res)){
    //         $result = $row;
    //     }
    // }

    $html = '';
    $html .= '<html>';
    $html .= '<body>';
    $html .= '<p>Date:'.$date.'</p>';
    $html .= '</br>';
    $html .= '<p>Name:'.$name.'</p>';
    $html .= '</br>';
    $html .= '<p>Message:'.$messages.'</p>';
    $html .= '</br>';
    $html .= '</body>';
    $html .= '</html>';


    if(isset($_POST['g-recaptcha-response']))  {
        $recaptcha = $_POST['g-recaptcha-response'];
        $secret_key = '6Ld4_qcgAAAAAPvbqUjY5ErbJJT27T-CLke-XtIQ';
         $url = 'https://www.google.com/recaptcha/api/siteverify?secret='
                    . $secret_key . '&response=' . $recaptcha;
        $response = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret_key.'&response='.$_POST['g-recaptcha-response']);
        $response = json_decode($response);
        if ($response->success == true) {
            $status = 0;
            $subject = "Royal Western India Turf Club Ltd.";
            $mail = new PHPMailer();
            // $mail->SMTPDebug = 3;
            $message = $html;

            $from_email = $_POST['email'];;
            $to_emails =  'secretary@rwitc.com';
            
            $user_name = 'info3@rwitc.com';//'enatscodelearn@gmail.com';
            $email_password = '5A7BgS9aTjdUy6Ib';//'Enats@2021';
            $full_name = 'Rwitc';//'Rwitc';
            $mail->IsSMTP();
            $mail->SMTPAuth = true;
            $mail->Host = 'smtp-relay.sendinblue.com';//$this->config->get('config_smtp_host');
            $mail->Port = '587';//$this->config->get('config_smtp_port');
            $mail->Username = $user_name;//'fargose.aaron';//$this->config->get('config_smtp_username');
            $mail->Password = $email_password;//'gulu2016';//$this->config->get('config_smtp_password');
            $mail->SMTPSecure = 'tls';
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            $mail->SetFrom($from_email,$full_name);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            //$mail->MsgHTML($invoice_mail_text);
            $mail->Body = html_entity_decode($message);
            $mail->AddAddress($to_emails);
            $mail->AddCC('');
            if($mail->Send()) {
                $status = 1;
                $success = 'Mail Sent';
            } else {
                $success = 'Mail Not Sent';
            }
        }else {
            $_SESSION['captacha_message'] = "Check Google reCAPTACHA";
        }
    }

}

?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<style type="text/css">
    .textp{
        line-height: 30px;
        font-size: 16px;
        color: #5b5b5b;
    }
    .hclass p{
        font-size: 60px;
    }

   
    h1{
        margin: unset !important;
        font-size: 26px!important;
    }

    @media (max-width: 481px){
        .hclass p{
            font-size: 36px;
        }

        .hclass {
            display: inline-block !important;
            font-size: 20px !important;
            padding: 8px !important;
        }
        h1{
            margin: unset !important;
            font-size: 18px!important;
        }
    }
    .hclass {
        text-align: center;
        display: inline-block;
        background-color: #11a14e;
        border-radius: 33px;
        padding: 11px;
        vertical-align: middle !important;
        color: white;
        margin: 25px;
    }
     .image12{
        height:470px ;width: 116%;
    }
    @media (min-width: 200px) and (max-width: 988px){
        .image12{
        display: none;     
    }
</style>
<body>
      <div class="container-fluid">
        <div class="row">
            <div class ="text-center">
                <div class="hclass">
                    <h1 id="h11"><b>Contact us</b></h1>
                </div>
            </div>
        </div>
    </div>
   <!--  -->
        <div class="container form-top">
            <div class="row">
                <div class="col-md-6  col-sm-6 col-xs-6">
                    <img src="img/horse_race2.jpg" class="image12" >
                 </div>   
                <div class="col-md-6  col-sm-12 col-xs-12">
                    <div class="panel panel-danger">
                        <div class="panel-body">
                            <form action="" id="reused_form" enctype="multipart/form-data" method="post">
                                <div class="form-group">
                                    <label><i class="fa fa-user" aria-hidden="true"></i> Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter Name">
                                </div>
                                <div class="form-group">
                                    <label><i class="fa fa-envelope" aria-hidden="true"></i> Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter Email">
                                </div>
                                <div class="form-group" style="display:none;">
                                    <label><i class="fa fa-calendar" aria-hidden="true"></i> Date</label>
                                    <input type="text" name="date" class="form-control" value="<?php echo $current_date?>"   onfocus="(this.type='date')">
                                </div>
                                <div class="form-group">
                                    <label><i class="fa fa-comment" aria-hidden="true"></i> Message</label>
                                    <textarea rows="5"  name="message" class="form-control" placeholder="Type Your Message" required></textarea>
                                </div>

                                <div class="g-recaptcha" data-sitekey="6Lcg84giAAAAAI97yR_2PmV6nFxNGfEqtKo-7WMU" style="margin-bottom:10px"></div>

                                <div class="form-group">
                                    <button type="submit" name="submit" formmethod="post" class="btn btn-raised btn-block btn-success">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php 
        include"footer.php";
    ?>         
</body>
</html>
