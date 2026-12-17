<?
define('wk_id', '202'); //id площадки
define('wk_code', getenv('WK_CODE') ?: ''); //секретный код задаётся в Render environment

//цена на золото количество=>цена
$wk_cena_gold=array('5000'=>'5.00', '10000'=>'10.00', '50000'=>'45.00');

function wk_summ($summ)
{
return number_format(floatval($summ), 2, '.', '');
}
?>