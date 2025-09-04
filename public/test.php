  <?php
  echo phpinfo();
  exit;
  
  
  $to = "rainbow2web@gmail.com";
  $subject = "This is subject";
  $message = "This is simple text message.";
  $header = "From:admin@cmefi.in \r\n";
  $retval = mail ($to,$subject,$message,$header);
  if( $retval == true )
  {
  echo "Message sent successfully...";
  }
  else
  {
  echo "Message could not be sent...";
  }
?>
