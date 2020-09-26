<?php
/* ====================================
 * Plugin Name: Anti-Func
 * Description: Плагин для добавления сторонних кодов, чтобы не залезать в файл functions.php и не ронять сайт при не правильном коде. 
 * Plugin URI: https://www.youtube.com/watch?v=D5kbnrRSbQo
 * Author: Artem Abramovich
 * Author URI: http://artabr.ru/
 * Version: 1.0
 * ==================================== */

function counter() {
	echo <<<EOT
	<!-- Yandex.Metrika counter --> 
	<script type="text/javascript" >
	    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)}; m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)}) (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym"); ym(67469926, "init", { clickmap:true, trackLinks:true, accurateTrackBounce:true, trackHash:true });
	</script>
	<noscript>
	    <div><img src="https://mc.yandex.ru/watch/67469926" style="position:absolute; left:-9999px;" alt="" /></div>
	</noscript>
	
	<!-- Global site tag (gtag.js) - Google Analytics -->
	<script async src="https://www.googletagmanager.com/gtag/js?id=G-PMZ16KBE96"></script>
	<script>
	  window.dataLayer = window.dataLayer || [];
	  function gtag(){dataLayer.push(arguments);}
	  gtag('js', new Date());
	
	  gtag('config', 'G-PMZ16KBE96');
	</script>
EOT;
}
add_action( 'wp_footer', 'counter' );



