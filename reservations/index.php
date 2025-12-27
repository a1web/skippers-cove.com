<?php set_include_path(get_include_path().PATH_SEPARATOR.$_SERVER['DOCUMENT_ROOT']."/includes/"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Make Reservations for Skipper's Cove Beach Condo</title>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="keywords" content="navarre beach,condo,rental" />
	<meta name="description" content="Skipper's Cove" />
	<meta name="author" content="Stan Carver II,John Guidroz" />
	<link rel="shortcut icon" href="http://www.skippers-cove.com/favicon.ico" type="image/x-icon" />
	<link type="text/css" rel="Stylesheet" href="/assets/styles/skippers-cove.css" />
	<script type="text/javascript" src="/assets/scripts/prototype.js"></script>
	<script type="text/javascript" src="/assets/scripts/livevalidation_prototype.js"></script>
	<link href="/assets/styles/CalendarControl.css" rel="stylesheet" type="text/css">
	<script src="/assets/scripts/CalendarControl.js" language="javascript"></script>
</head>
<body>
	<div id="wrapper">
<?php include "header.php" ?> 

<?php include "nav-top.php" ?> 

<?php include "banner.php" ?> 

<div id="content">
	<h1>Make Reservations for Skipper&rsquo;s Cove</h1>
	
	<div align="center"><iframe src="http://www.bookingcalendar.info/7713" title="http://www.bookingcalendar.info" height="820" width="610" scrolling="no" frameborder="0" style="background-color:#f7f5f5"></iframe><br /><a href="http://www.bookingcalendar.info" style="text-decoration:none;"><font size="1" color="#C0C0C0" face="arial">Free availability calendar</font></a></div>

	<h2>Weekly Vacation Rental Rates for Skipper&rsquo;s Cove</h2>
	<table class="tabular">
		<tr class="odd"><td>August 2, 2008 - Sept 6, 2008</td><td>$ 3500</td></tr>
		<tr class="even"><td>September 6, 2008  -  November 1, 2008</td><td>$ 2500</td></tr>
		<tr class="odd"><td>November 1, 2008   - February 28, 2009</td><td>$ 1900</td></tr>
		<tr class="even"><td>February 28, 2009  -  April 25, 2009</td><td>$ 2900</td></tr>
		<tr class="odd"><td>April 25, 2009  -  May 23, 2009</td><td>$ 3500</td></tr>
		<tr class="even"><td>May 23, 2009  -  August 1, 2009</td><td>$ 4500</td></tr>
		<tr class="odd"><td>August 1, 2009  -  September 5, 2009</td><td>$ 3500</td></tr>
		<tr class="even"><td>September 5, 2009  -  October 31, 2009</td><td>$ 2500</td></tr>
		<tr class="odd"><td>October 31, 2009  -  February 27, 2010</td><td>$ 1900</td></tr>
	</table>

	<h2>Availability</h2>
	<p>Rentals are normally from Saturday to Saturday, although exceptions may be made based upon availability. Contact us for more information and for last minute specials (usually within 2 weeks of a vacancy). Call <strong>(850) 207-0807</strong> to make your reservation.</p>
	
	<h2>Schedule Reservation</h2>
	<p>Make your vaction plans using the form below. Your correspondance will be sent to scheduling. You will be contacted to confirm your rental. Your deposit will be required at that time. Alternatively, you may call <strong>(850) 207-0807</strong> to make your reservation.</p>
	<form id="reservationform" name="reservationform" action="/sendmail.php" method="post">
		<table>
			<tr><td><label for="name">Name:</label></td><td><input type="text" id="name" name="name" maxlength="50" /></td></tr>
			<tr><td><label for="email">Email:</label></td><td><input type="text" id="email" name="email" maxlength="255" /></td></tr>
			<tr><td><label for="phone">Phone:</label></td><td><input type="text" id="phone" name="phone" maxlength="25" /></td></tr>
			<tr><td><label for="arrival_date">Arrival Date:</label></td><td><input id="arrival_date" name="arrival_date" type="text" maxlength="25" /></td></tr>
			<tr><td></td><td><input type="submit" value="Schedule Reservation" onclick="return LiveValidation.massValidate([ name, phone, arrival_date]);" /></td></tr>
		</table>
		
		<input type="hidden" id="subject" name="subject" value="Reservation" />
	
	</form>
	<div style="clear:both;"> </div>
</div>

<?php include "footer.php" ?> 

</div>
<script type="text/javascript">
<!--
var frmname = new LiveValidation( 'name', { validMessage: "", wait: 1000, failureMessage: "Must enter your name."  } );
frmname.add( Validate.Presence );
var frmphone = new LiveValidation( 'phone', { validMessage: "", wait: 1000, failureMessage: "Must enter a phone number."  }  );
frmphone.add( Validate.Presence );
var frmemail = new LiveValidation( 'email', { validMessage: "", wait: 1000, failureMessage: "Must enter a valid email address."  }  );
frmemail.add( Validate.Presence );
frmemail.add( Validate.Email );
var frmarrivaldate = new LiveValidation( 'arrival_date', { validMessage: "", wait: 1000, failureMessage: "Must enter an arrival."  }  );
frmarrivaldate.add( Validate.Presence );

document.reservationform.name.focus();
// -->
</script>
</body>
</html>