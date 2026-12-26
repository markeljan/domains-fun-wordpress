<?php
require_once '/wordpress/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';
require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
function verify($pass,$message){if(!$pass)throw new Exception($message);}
verify(is_plugin_active('domains-fun-storefront/domains-fun-storefront.php'),'plugin inactive');
verify(WP_Block_Type_Registry::get_instance()->is_registered('domains-fun/storefront'),'block missing');
verify(shortcode_exists('domains_fun_storefront'),'shortcode missing');
verify(!get_option('domains_fun_storefront_id'),'not empty');
verify('' === do_shortcode('[domains_fun_storefront]'),'shortcode must be blank');
verify('' === do_blocks('<!-- wp:domains-fun/storefront /-->'),'block must be blank');
$valid='1234567890abCdEf-GHIJ_01';
verify(DomainsFunStorefront\portfolio_id('https://domains.fun/p/'.$valid.'/')===$valid,'public link refused');
foreach(['','http://domains.fun/p/'.$valid,'https://domains.fun/p/'.$valid.'?view=true','https://domains.fun/p/'.$valid.'#private','https://other.example/p/'.$valid,'https://domains.fun/p/'.$valid.'/listings.json','https://domains.fun/p/'.$valid.'1','https://domains.fun/app',null,[]] as $bad){
 verify(DomainsFunStorefront\portfolio_id($bad)==='','non-portfolio link allowed');
}
$events=[];
$fixtures=[
 ['version'=>1,'items'=>[['name'=>'forest-shop.example','description'=>'Books & flowers','askingUSD'=>2750],['name'=>'seed.example','description'=>'<strong>hello</strong>','askingUSD'=>null]]],
 ['version'=>1,'items'=>[]],
 ['version'=>1,'items'=>[['name'=>'drop.example','description'=>'','askingUSD'=>'1000']]],
 'absent','removed','redirect','network',
];
add_filter('pre_http_request',function($pre,$args,$url)use(&$events,&$fixtures){
 if(strpos($url,'https://domains.fun/p/')!==0)return $pre;
 verify($args['redirection']===0 && $args['timeout']===4 && $args['reject_unsafe_urls'],'outbound request parameters changed');
 verify($args['cookies']===[] && $args['method']==='GET' && $args['user-agent']==='DomainsFunStorefront/1.0.0','private information');
 verify($args['headers']===['Accept'=>'application/json'],'unexpected header');
 $events[]=$url;$result=array_shift($fixtures);
 if($result==='network')return new WP_Error('offline');
 return ['headers'=>[], 'body'=>is_array($result)?json_encode($result):'gone', 'response'=>['code'=> $result==='removed'?404:($result==='redirect'?302:200),'message'=>'Status'],'cookies'=>[]];
},1000,3);
update_option('domains_fun_storefront_id','https://example.org/');
verify(''===do_shortcode('[domains_fun_storefront]'),'invalid setting');
verify(!$events,'network on activation');
update_option('domains_fun_storefront_id',$valid);
$html=do_shortcode('[domains_fun_storefront]');
$block=do_blocks('<!-- wp:domains-fun/storefront /-->');
verify($events===['https://domains.fun/p/'.$valid.'/listings.json'],'more than one fetch per page');
verify($html===$block,'block and shortcode differ');
verify(substr_count($html,'class="dfun-open"')===2 && strpos($html,'<strong>hello')===false && strpos($html,'&lt;strong&gt;hello')!==false,'escaping');
verify(strpos($html,'https://domains.fun/d/seed.example?via=wordpress&#038;intent=price')!==false,'price question');
verify(strpos($html,'https://domains.fun/d/forest-shop.example?via=wordpress"')!==false && strpos($html,'Asking $2,750 USD')!==false,'price offer');
verify(wp_style_is('domains-fun-storefront','enqueued'),'style missing');
foreach([1,2,3,4,5,6] as $key){
 update_option('domains_fun_storefront_id',substr($valid,0,23).($key+1));
 $other=do_shortcode('[domains_fun_storefront]');
 verify(strpos($other,'<a ')===false && strpos($other,'seed.example')===false,'stale');
 verify(strpos($other,in_array($key,[1,4],true)?'No domains':'temporarily unavailable')!==false,'response state');
}
delete_option('domains_fun_storefront_id');
verify(''===do_shortcode('[domains_fun_storefront]'),'disconnect');
verify(count($events)===7 && empty($fixtures),'response count');
