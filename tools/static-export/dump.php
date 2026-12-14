<?php
// Statik qidiruv indeksi: barcha yangilik, ustoz, tadbir va yutuqlar
chdir('D:/xam/htdocs/school-website');
$_SERVER['HTTP_HOST'] = 'localhost'; $_SERVER['REQUEST_URI'] = '/school-website/';
require 'includes/functions.php';
$out = ['search' => [], 'gallery' => []];
foreach (db()->query('SELECT title, slug, category, summary, published_at FROM news WHERE status="published" ORDER BY published_at DESC') as $r)
  $out['search'][] = ['type'=>'Yangilik','title'=>$r['title'],'subtitle'=>$r['category'].' • '.formatUzDate($r['published_at']),'url'=>'news-detail.php?slug='.urlencode($r['slug']),'hay'=>$r['title'].' '.$r['summary']];
foreach (db()->query('SELECT full_name, subject, position FROM teachers WHERE status="active" ORDER BY display_order') as $r)
  $out['search'][] = ['type'=>"O'qituvchi",'title'=>$r['full_name'],'subtitle'=>$r['subject'].' — '.$r['position'],'url'=>'teachers.php','hay'=>$r['full_name'].' '.$r['subject'].' '.$r['position']];
foreach (db()->query('SELECT title, description, event_date, location FROM events WHERE status<>"cancelled" ORDER BY event_date') as $r)
  $out['search'][] = ['type'=>'Tadbir','title'=>$r['title'],'subtitle'=>formatUzDate($r['event_date']).' • '.$r['location'],'url'=>'events.php','hay'=>$r['title'].' '.$r['description']];
foreach (db()->query('SELECT title, student_name, award_level FROM achievements ORDER BY year DESC') as $r)
  $out['search'][] = ['type'=>'Yutuq','title'=>$r['title'],'subtitle'=>$r['student_name'].' • '.$r['award_level'],'url'=>'students.php','hay'=>$r['title'].' '.$r['student_name']];
foreach (db()->query('SELECT id,title,category,caption,image_url,aspect_ratio FROM gallery ORDER BY display_order') as $r) $out['gallery'][] = $r;
echo json_encode($out, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
