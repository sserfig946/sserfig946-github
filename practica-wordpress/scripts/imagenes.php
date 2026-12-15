<?php
// Genera imágenes estilo atardecer de Vice City (originales, sin material de Rockstar)
$dir = $argv[1] ?? '/root/imgs';
@mkdir($dir, 0755, true);
$font = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';
$imgs = [
  'leonida.png'       => ['LEONIDA', 'Bienvenidos al estado de GTA VI'],
  'protagonistas.png' => ['LUCIA & JASON', 'Los protagonistas'],
  'trailer.png'       => ['TRÁILER', 'Analizamos el primer tráiler'],
  'vehiculos.png'     => ['VEHÍCULOS', 'Lo que esperamos ver'],
  'calendario.png'    => ['FECHAS CLAVE', 'El camino hasta el lanzamiento'],
  'consejos.png'      => ['CONSEJOS', 'Para empezar en Vice City'],
  'logo.png'          => ['VICE CITY DIARIES', 'Blog fan de GTA VI'],
];
function hex($im, $h, $a = 0) { return imagecolorallocatealpha($im, hexdec(substr($h,1,2)), hexdec(substr($h,3,2)), hexdec(substr($h,5,2)), $a); }
foreach ($imgs as $file => [$titulo, $sub]) {
  $w = 1200; $h = 675; $im = imagecreatetruecolor($w, $h);
  $stops = [[0, [18,10,42]], [0.45, [123,47,247]], [0.75, [255,46,136]], [1, [255,138,61]]];
  for ($y = 0; $y < $h; $y++) {
    $t = $y / $h;
    for ($i = 0; $i < 3 && $t > $stops[$i+1][0]; $i++);
    [$t0, $c0] = $stops[$i]; [$t1, $c1] = $stops[$i+1]; $k = ($t - $t0) / ($t1 - $t0);
    $c = imagecolorallocate($im, ...array_map(fn($a, $b) => (int)($a + ($b - $a) * $k), $c0, $c1));
    imageline($im, 0, $y, $w, $y, $c);
  }
  // sol retro con franjas
  $sun = hex($im, '#FFD166'); imagefilledellipse($im, $w/2, 470, 420, 420, $sun);
  for ($i = 0; $i < 7; $i++) { $yy = 470 + $i * 28; imagefilledrectangle($im, 0, $yy, $w, $yy + 6 + $i * 2, imagecolorallocate($im, 255, 46 + $i*8, 136 - $i*6)); }
  // horizonte / mar
  imagefilledrectangle($im, 0, 560, $w, $h, hex($im, '#120A2A', 30));
  for ($x = -600; $x < $w + 600; $x += 80) imageline($im, $w/2, 560, $x, $h, hex($im, '#22D3EE', 70));
  for ($y = 575; $y < $h; $y += 22) imageline($im, 0, $y, $w, $y, hex($im, '#22D3EE', 80));
  // palmeras simples
  foreach ([[120, 560], [1060, 560], [980, 560]] as [$px, $py]) {
    $tr = hex($im, '#120A2A'); imagesetthickness($im, 14); imageline($im, $px, $py, $px + 25, $py - 230, $tr);
    imagesetthickness($im, 10);
    foreach ([-120, -60, 0, 60, 120, 180] as $ang) { $r = deg2rad($ang - 90); imageline($im, $px + 25, $py - 230, (int)($px + 25 + cos($r) * 110), (int)($py - 230 + sin($r) * 55 + 20), $tr); }
  }
  imagesetthickness($im, 1);
  // textos
  $size = mb_strlen($titulo) > 12 ? 64 : 84;
  $bb = imagettfbbox($size, 0, $font, $titulo); $tx = ($w - ($bb[2] - $bb[0])) / 2;
  imagettftext($im, $size, 0, (int)$tx + 5, 215, hex($im, '#7B2FF7'), $font, $titulo);
  imagettftext($im, $size, 0, (int)$tx, 210, hex($im, '#FFFFFF'), $font, $titulo);
  $bb = imagettfbbox(30, 0, $font, $sub); imagettftext($im, 30, 0, (int)(($w - ($bb[2] - $bb[0])) / 2), 275, hex($im, '#22D3EE'), $font, $sub);
  imagepng($im, "$dir/$file"); imagedestroy($im); echo "$file\n";
}
