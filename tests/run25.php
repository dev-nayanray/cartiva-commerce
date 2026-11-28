<?php
// WhatsApp ordering, the report spreadsheet and the landing page designs.
define('ABSPATH','/'); define('CARTIVA_COMMERCE_DIR',dirname(__DIR__).'/'); define('MINUTE_IN_SECONDS',60); define('CARTIVA_COMMERCE_LANDING','cartiva_landing');
function add_action(){} function add_filter(){} function __($s){return $s;} function esc_html__($s){return $s;} function esc_attr__($s){return $s;}
function esc_html($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_attr($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function esc_url($s){return htmlspecialchars((string)$s,ENT_QUOTES);} function wp_strip_all_tags($s){return strip_tags($s);} function wp_json_encode($d,$f=0){return json_encode($d,$f);}
function wc_price($p){return '<span>৳&nbsp;'.number_format($p,2).'</span>';} function wc_get_price_to_display($p){return $p->get_price();} function get_permalink($id){return "https://shop.test/p/$id/";} function get_post_meta($id,$k,$s=true){return '';}
function wp_get_attachment_image_url($id,$s){return $id?"https://shop.test/img/$id.jpg":false;} function is_admin(){return false;}
$SET=['wa_number'=>'01712345678','wa_landing'=>true,'wa_product'=>true,'wa_float'=>false,'wa_label'=>'','wa_text'=>'']; function cartiva_commerce_setting($k){global $SET;return $SET[$k]??null;}
$LAND=0; function cartiva_commerce_current_landing_id(){global $LAND;return $LAND;}
function cartiva_commerce_whatsapp_number($p,$c=''){ $d=preg_replace('/\D/','',$p); return $d===''?'':(str_starts_with($d,'0')?'88'.$d:$d); }
function WC(){ return new class{ public $countries; function __construct(){ $this->countries=new class{ function get_base_country(){return 'BD';} }; } }; }
class WC_Product{ public $id,$price,$img; function __construct($id,$price,$img=0){$this->id=$id;$this->price=$price;$this->img=$img;} function get_name(){return "Cotton Panjabi's <b>Blue</b>";} function get_price(){return $this->price;} function get_id(){return $this->id;} function get_image_id(){return $this->img;} function get_short_description(){return '<p>Pure cotton & handmade.</p>';} }
$PRODUCTS=[5=>new WC_Product(5,1000,77)]; function wc_get_product($id){global $PRODUCTS;return $PRODUCTS[$id]??false;}
$CONF=[]; function get_post_meta_conf(){}
class Cartiva_Commerce_Landing{ static function default_content(){return '<!-- wp:cartiva-commerce/order-form /-->';} }
require CARTIVA_COMMERCE_DIR.'includes/class-whatsapp.php';
require CARTIVA_COMMERCE_DIR.'includes/class-templates.php';
$pass=0;$fail=0; function ok($c,$m){global $pass,$fail; if($c)$pass++; else {$fail++; echo "FAIL: $m\n";}}
$W='Cartiva_Commerce_WhatsApp';
ok($W::number()==='8801712345678' && $W::ready(),'local number becomes 8801...');
$l=$W::link('Panjabi x 2','৳ 1,800.00','https://shop.test/p/9/'); ok(str_starts_with($l,'https://wa.me/8801712345678?text=') && rawurldecode(substr($l,strpos($l,'=')+1))==='Hello, I want to order Panjabi x 2 (৳ 1,800.00). https://shop.test/p/9/','ready message with product, price and link');
$SET['wa_text']='আমি {product} অর্ডার করতে চাই'; ok(rawurldecode(explode('text=',$W::link('Panjabi','x','u'))[1])==='আমি Panjabi অর্ডার করতে চাই','own Bangla message'); $SET['wa_text']='';
ok(str_contains(rawurldecode($W::link('','','https://shop.test/')),'I have a question'),'floating button: general question');
ob_start(); $GLOBALS['product']=$PRODUCTS[5]; $W::product_button(); $h=ob_get_clean(); ok(str_contains($h,'cartiva-wa--product') && str_contains($h,'Order on WhatsApp') && !str_contains($h,'data-cartiva-wa'),'product page button');
ok($W::after_form('<form></form>')==='<form></form>','not on other pages');
$SET['wa_number']=''; ok(!$W::ready() && $W::after_form('x')==='x','no number: nothing shown'); $SET['wa_number']='01712345678';
// Designs
$T='Cartiva_Commerce_Templates';
ok(count($T::all())===5 && $T::content('simple',$PRODUCTS[5])==='<!-- wp:cartiva-commerce/order-form /-->','simple design keeps the usual content');
foreach(['fashion','gadgets','beauty','food'] as $d){
  $html=$T::content($d,$PRODUCTS[5]);
  preg_match_all('/<!-- (\/?)wp:([a-z0-9\/-]+)( (\{.*?\}))? (\/)?-->/',$html,$m,PREG_SET_ORDER);
  $stack=[]; $okNest=true; $okJson=true; $names=[];
  foreach($m as $b){ $names[]=$b[2]; if(!empty($b[4]) && json_decode($b[4],true)===null) $okJson=false; if(!empty($b[5])) continue; if($b[1]==='/'){ if(array_pop($stack)!==$b[2]) $okNest=false; } else $stack[]=$b[2]; }
  ok($okNest && !$stack,"$d: every block opens and closes in order");
  ok($okJson,"$d: block settings are valid JSON");
  libxml_use_internal_errors(true); $doc=new DOMDocument; $doc->loadHTML('<?xml encoding="utf-8"?><div>'.preg_replace('/<!--.*?-->/s','',$html).'</div>'); $errs=array_filter(libxml_get_errors(),fn($e)=>!str_contains($e->message,'Tag ')); libxml_clear_errors(); ok(!$errs,"$d: HTML well formed");
  ok(in_array('cartiva-commerce/order-form',$names,true) && in_array('cartiva-commerce/countdown',$names,true) && in_array('image',$names,true) && in_array('details',$names,true),"$d: order form, countdown, picture and questions");
  ok(str_contains($html,'Cotton Panjabi&#039;s Blue') && !str_contains($html,'<b>') && str_contains($html,'Pure cotton &amp; handmade.') && str_contains($html,"৳\u{a0}1,000.00"),"$d: product name, description and price filled in safely");
  ok(str_contains($html,'href="#order"') && str_contains($html,'cartiva-tpl--'.$d) && str_contains($html,'wp-image-77'),"$d: button jumps to the form; design class; image block");
}
$PRODUCTS[6]=new WC_Product(6,500,0); $h=$T::content('food',$PRODUCTS[6]); ok(!str_contains($h,'wp:image') && !str_contains($h,'wp:columns {"className":"cartiva-tpl__hero-columns"}'),'no picture: hero without image column');
ok($T::content('unknown',$PRODUCTS[5])==='<!-- wp:cartiva-commerce/order-form /-->','unknown design falls back to simple');
echo "\n$pass passed, $fail failed\n";
