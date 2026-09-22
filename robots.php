<?php header('Content-Type: text/plain');echo "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: ".((isset($_SERVER['HTTPS'])?'https':'http').'://'.$_SERVER['HTTP_HOST'])."/sitemap.xml\n";
