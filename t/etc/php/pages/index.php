<div class="content">
	<div class="contentcontainer about">
		<p>Hi, I am Lucas. I am a software engineer based out of Atlanta Georgia. I'm a nerd. I enjoy cyber/physical security, aerial tramways and european post offices. IYKYK. </p>
	</div>
</div>
<?php
$dir = realpath('./pages/stubs/');
if (is_dir($dir)) {
    // scandir() returns an array of all files and folders
    // We subtract 2 to exclude the '.' and '..' directories
    $item_count = count(scandir($dir)) - 2;
    for ($x = $item_count-5; $x < $item_count; $x++) {
	    if($x < 0){
		    continue;
	    }
	    $content = file_get_contents($dir . "/" . $x);
	    list($metadata, $body) = explode("\n", $content, 2 );
	    list($title, $type, $date) = explode(";", $metadata);
		$P = <<< EOF
			<div class="contentcontainer $type">
					<p class="title">$title</p>
					<p class="time">$date</p>
			<p>
				$body
			</p>
			</div>
	EOF;
        echo $P ;
    }
}
?>
