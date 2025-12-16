<?php
include('include/configure.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//print_R($_SESSION);
$message_success='';
$error='';
?>
<script language="javascript" type="text/javascript">
function getXMLHTTP() { 
		var xmlhttp=false;	
		try{
			xmlhttp=new XMLHttpRequest();
		}
		catch(e)	{		
			try{			
				xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
			}
			catch(e){
				try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
				}
				catch(e1){
					xmlhttp=false;
				}
			}
		}		 	
		return xmlhttp;
    }	
	function getadmin(admin_id){
		
		var strURL="admin-find.php?admin_id="+admin_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('admindiv').innerHTML=req.responseText;						
					} else {
						alert("There was a problem while using XMLHTTP:\n" + req.statusText);
					}
				}				
			}			
			
			req.open("GET", strURL, true);
			req.send(null);
		}		
	}
	
</script> 

<script> 
	function togglecheckboxes(master,group)
	{ 
		var cbarray = document.getElementsByName(group); 
		for(var i = 0; i < cbarray.length; i++)
		{
			cbarray[i].checked = master.checked; 
		}
	} 
</script>


<?php


if (isset($_POST['submit2'])) 
{
	
	if($_POST['to']=="admin")
	{
		$subject = isset($_POST['subject_name'])? $_POST['subject_name']: false;
		$information = isset($_POST['message'])? $_POST['message']: false;
		$message_html="";
		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];
		
		if($_POST['cbg2']!="")
		{
			$checkBox1 = implode(',', $_POST['cbg2']);
			$checkBox= explode(',',$checkBox1);
			for ($i=0; $i<sizeof($checkBox); $i++)
			{
				$query_admin=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM admin where admin_id='".$checkBox[$i]."'"));
				$to =$query_admin['admin_email'];
		
				$mail = new PHPMailer;
				//$mail->SMTPDebug = 3;                               // Enable verbose debug output

				$mail->isSMTP();                                      // Set mailer to use SMTP
				$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
				$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
				$mail->Username = $g_smtp_user_name;                 // SMTP username
				$mail->Password = $g_smtp_password;                           // SMTP password
				$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
				$mail->Port = $g_smtp_port;                                    // TCP port to connect to

				$mail->setFrom($g_smtp_from_mail, $query_general_setting['g_organization']);
				$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
				//$mail->addAddress('ellen@example.com');               // Name is optional
				$mail->addReplyTo($_SESSION['faculty_email'], $_SESSION['faculty_name']);
				//$mail->addCC('cc@example.com');
				//$mail->addBCC('bcc@example.com');

				//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
				//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
				$mail->isHTML(true);                                  // Set email format to HTML

				$mail->Subject = $subject;
				$mail->Body='<br/><br/><b>Faculty info: </b>'.$_SESSION['faculty_name'].',<br><br><b>Email Address: </b>'.$_SESSION['faculty_email'].'<br> Message: '.$information;	
				$faculty=$mail->send();	
			
				if($faculty)
				{
					$message_success .= constant('TI_STUDENT_MAIL_MESSAGE');
				}
				else
				{
					$error .= constant('TI_STUDENT_MAIL_MESSAGE_ERROR');
				}			
			}
		}
		else
		{
			$error .= constant('TI_CONTACT_ERROR_INFO');
		}
	}
}
?>

<body>
        <div class="main-content">
          <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-envelope-open-text"></i>
                       <?php echo constant('TI_MAIN_HEADING_CONTACT');?></h3>
                    </div>

                </div>
            </div>
        </div>
        
	<div class="container-fluid padded">
	<div class="box">
	<?php include("message.php");?>
                       
	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">
		
			<li class="active"><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_CONTACT');?> </a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">						
        



			<div class="tab-pane box active" id="add" style="padding: 5px">
               <div class="box-content">

<div class="row-fluid">
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING1_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">
					<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" id="chk_option" onsubmit="return confirm_update();">

						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_ADMIN');?></label>
                                <div class="controls">
									<select name="to" class="validate[required]" onChange="getadmin(this.value)">
									<option value=""><?php echo constant('TI_DROPDOWN_CONTACT_ADMIN_NAME');?></option>  
									<option value="admin"><?php echo constant('TI_LABEL_CONTACT_ADMIN');?></option>
									</select>
                                </div>
                            </div>
						</div>

						<div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_SUBJECT');?></label>
                                <div class="controls">                                   
									<input type="text" class="validate[required]" name="subject_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_SUBJECT');?>"/>
                                </div>
                            </div>
                        </div>

						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_MESSAGE');?></label>
                                <div class="controls">
                                   
									<div class="box closable-chat-box">									
									<div class="chat-message-box">									
									<textarea name="message" class="validate[required]" id="text_for_signature" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_MESSAGE');?>"></textarea>
									</div>
									</div>
                                </div>
                            </div>
                        </div>
						
						
                     <div id="admindiv"></div> 

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray" id="buttonClass"><?php echo constant('TI_BUTTON_CONTACT_SEND_MAIL');?></button>
							<input type="hidden" name="submit2" value="submit">
                        </div>

                    </form>
				 </div>
			</div>
		 </div>
	 </div>
	 <div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING2_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">
					<div class='package'>
					<table cellpadding='0' cellspacing='0' border='0'>
					<tr><td><?php echo constant('TI_NAME');?></td><td><?php echo $query_general_setting['g_organization']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_ADDRESS');?></td><td><?php echo $query_general_setting['g_address']?></td></tr>
					
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_PHONE_NO');?></td><td><?php echo $query_general_setting['g_phone']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_EMAIL');?></td><td><?php echo $query_general_setting['g_email']?></td></tr>
					<tr><td></td><td></td></tr>
					
					</table>
					</div>		
				 </div>
			</div>
		 </div>
	 </div>
 </div>










				
                       
                </div>                
          </div>
            
		</div>
	</div>
</div>
</div>       
  <?php include("copyright.php");?>  
		</div>
	</div>

<script type="text/javascript">
    function confirm_update() {
        check=false;
        var aCheckbox = document.getElementById('chk_option').elements;
        for(i=0;i<aCheckbox.length;++i)
        {
            if(aCheckbox[i].type=='checkbox' && aCheckbox[i].checked)
           {
               check=true;
           }
         }
         if(check==true)
         {
             return true;
        }
        else
		{
			alert("<?php echo constant('TI_ALERT_MESSAGE_CONTACT_ADMIN')?>");
			return false;
		}

    }
    </script>
</body>