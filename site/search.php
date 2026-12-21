<?php
	if (isset($_GET["search"])) {
		$regex = "#</*(applet|link|style|script|iframe|frame|frameset|html|body|title|div|p|form|br)[^>]*>#i";
	    
        $search = urldecode($_GET["search"]);
						
        if(preg_match($regex, $search)) {
				echo "error, try again";
		}
	    
        else {
			$search = htmlspecialchars($search, ENT_QUOTES, "UTF-8");
				echo "You searched for: $search";
		}
    }
?>