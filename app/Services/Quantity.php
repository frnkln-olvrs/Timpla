<?php
namespace Timpla\Services;
final class Quantity {
    public static function parse(mixed $raw): ?float {
        $s=trim((string)$raw); if($s==='') return null;
        $s=str_replace(['½','¼','¾','⅓','⅔','⅛','⅜','⅝','⅞'],[' 1/2',' 1/4',' 3/4',' 1/3',' 2/3',' 1/8',' 3/8',' 5/8',' 7/8'],$s); $s=trim($s);
        if(preg_match('/^(?:(\d+)\s+)?(\d+)\/(\d+)$/',$s,$m)) { if((int)$m[3]===0) throw new \InvalidArgumentException('A fraction cannot have a zero denominator.'); $v=(float)($m[1] ?: 0)+(float)$m[2]/(float)$m[3]; }
        return $v;
    }
    public function format(?float $v): string { if($v===null)return ''; $whole=floor($v); $fraction=$v-$whole; foreach([2,3,4,8] as $d){$n=round($fraction*$d);if($n>0&&$n<$d&&abs($fraction-$n/$d)<0.0001) return rtrim(rtrim(number_format($v,3,'.',''),'0'),'.') ?: '0'; }
}