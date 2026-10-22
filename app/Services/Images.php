<?php
namespace Timpla\Services;
use Timpla\DB;
final class Images {
    public static function validate(string $path,int $size): array {
        if($size<1||$size>\config('upload_max_bytes'))throw new \InvalidArgumentException('The image exceeds the configured file-size limit');
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if(!in_array($mime,['image/jpeg','image/png'],true))throw new \InvalidArgumentException('Upload a JPEG, PNG, or WebP photograph. SVG is not accepted.');
        $info=@getimagesize($path);
        if(!$info||$info[0]<1||$info[1]<1||$info[0]>\config('upload_max_dimension')||$info[0]*$info[1]>\config('upload_max_pixels'))throw new \InvalidArgumentException('Image dimensions exceed the configured limit or the image is malformed.');
        return [$info[0],$info[1],$mime];
    }
}
