<?php set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Contact Skipper's Cove</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="navarre beach,condo,rental" />
	<meta name="description" content="Skipper's Cove" />
	<meta name="author" content="Stan Carver II,John Guidroz" />
	<link rel="shortcut icon" href="http://www.skippers-cove.com/favicon.ico" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/skippers-cove.css" />
	<script type="text/javascript" src="/assets/scripts/prototype.js"></script>
	<script type="text/javascript" src="/assets/scripts/livevalidation_prototype.js"></script>
</head>
<body>
	<div id="wrapper">
<?php include "header.php" ?> 

<?php include "nav-top.php" ?> 


<div id="banner">
	<div id="banner_image_div"><img id="banner_image" src="/assets/images/condo-exterior.jpg" alt="Welcome to Skipper&rsquo;s Cove Beach House" /></div>
	<!--p><strong>Skipper&rsquo;s Cove Beach House</strong><br />
	Your Waterfront Destination in Paradise
	</p-->
</div>

<div id="content">
		<h1>Contact Skipper&rsquo;s Cove</h1>
		<p>Thank you for your interest in Skipper&rsquo;s Cove.</p>
		<table><tr>
<td>
	Skippers Cove<br/>
	<address>
				7352 Spinnaker Ct<br />
				Navarre, FL 32566
				</address><br />
				(850) 207-0807<br />
				<br />
<script language="javascript" type="text/javascript">
<!--
// Copyright 2005 Voormedia - WWW.VOORMEDIA.COM
var i,y,x="3c6120687265663d226d61696c746f3a7265736572766174696f6e7340736b6970706572732d636f76652e636f6d3f7375626a6563743d536b697070657225323773253230436f76652532305265736572766174696f6e223e7265736572766174696f6e7340736b6970706572732d636f76652e636f6d3c2f613e";y='';for(i=0;i<x.length;i+=2){y+=unescape('%'+x.substr(i,2));}document.write(y);
// -->
</script>
				<br />
				<img src="/assets/images/patio-inset.png" alt="Patio view of Gulf of Mexico" />
				<p>Skipper&rsquo;s Cove on Santa Rosa Island is located at the end of the developed portion of Navarre Beach and immediately adjacent to the Gulf Islands National Seashore.</p>

</td>
		<td>
		<form id="emailform" name="emailform" action="/sendmail.php?redirect_url=thankyou.html" method="post">
			<table>
			<tr><td><label for="name">Name:<span class="form-required" title="This field is required.">*</span></label></td><td><input type="text" id="name" name="name" maxlength="255" /></td></tr>
			<tr><td><label for="email">Email:<span class="form-required" title="This field is required.">*</span></label></td><td><input type="text" id="email" name="email" maxlength="255" /></td></tr>
			<tr><td><label for="subject">Subject:</label></td><td><select id="subject" name="subject"><option>Make Reservation</option><option>Comment</option><option>General</option></select></td></tr>
			<tr><td><label for="message">Message:<span class="form-required" title="This field is required.">*</span></label></td><td><textarea cols="40" rows="5" name="message" id="message"></textarea></td></tr>
			<tr><td colspan="2"><input type="checkbox" id="carboncopy" name="carboncopy" /> <label for="carboncopy">Send a copy of this email to yourself?</label></td></tr>
			<tr><td></td>
				<td>
					<input type="submit" value="Send Message" onclick="return LiveValidation.massValidate([ name, email, message]);" />
					<input type="button" id="resetbut" name="resetbut" value="Reset" onclick="resetForm();"  />
				</td>
			</tr>
			<tr><td id="notice" colspan="2">Notice:  Please do not include any confidential or sensitive information in this form. This form sends information by non-encrypted e-mail which is not secure.</td></tr>
			</table>
		</form>
		<br />
		<div id="update_div" style="display:none;"></div>

</td>
</tr>
</table>
	<div style="clear:both;"> </div>
</div>

<?php include "footer.php" ?>

</div>
<script type="text/javascript">
<!--
function sendRequest(){
	if(LiveValidation.massValidate( [ name, email, message ] )){
		new Ajax.Request('/sendmail.php',
		{
			method:'post',
			parameters: $('emailform').serialize(true),
			onLoading: function(){
				$('update_div').show();
				$('update_div').innerHTML = "Sending...";
			},
			onSuccess: function(transport){
				var response = transport.responseText || "Message sent.";
				$('update_div').innerHTML = response;
			},
			onFailure: function(){ 
				$('update_div').innerHTML = "Unable to send message.";
			}
		});
	}
}

function resetForm(){
	$('update_div').hide();
	$("update_div").innerHTML = "";
	$("name").value = "";
	$("email").value = "";
	$("website").value = "http://";
	$("message").value = "";
}

function sendRequest() {
	new Ajax.Request("/sendmail.php", 
		{ 
		method: 'post', 
		postBody: 'message='+ $F('message'),
		onComplete: showResponse
		});
	}

function showResponse(req){
	$('show').innerHTML= req.responseText;
}
var name = new LiveValidation( 'name', { validMessage: "", wait: 1000, failureMessage: "Must enter your name."  } );
name.add( Validate.Presence );
var email = new LiveValidation( 'email', { validMessage: "", wait: 1000, failureMessage: "Must enter a valid email address."  }  );
email.add( Validate.Presence );
email.add( Validate.Email );
var message = new LiveValidation( 'message', { validMessage: "", wait: 1000, failureMessage: "Must enter a message what this correspondence is regarding."  }  );
message.add( Validate.Presence );

document.emailform.name.focus();
// -->
</script>
</body>
</html>