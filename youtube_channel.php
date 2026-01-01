<?php
// ================= CONFIG =================
$API_KEY   = "YOUR_API_KEY_HERE";
$CHANNEL_ID = "UCxxxxxxxxxxxxxxxx"; // Channel ID
$SORT = $_GET['sort'] ?? 'desc'; // asc | desc
$TAB  = $_GET['tab'] ?? 'home';

// ================= FUNCTIONS =================
function yt_api($url) {
    $json = file_get_contents($url);
    return json_decode($json, true);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>YouTube Channel Viewer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">

<!-- TABS -->
<ul class="nav nav-tabs">
  <li class="nav-item">
    <a class="nav-link <?= $TAB=='home'?'active':'' ?>" href="?tab=home">Home</a>
  </li>
  <li class="nav-item">
    <a class="nav-link <?= $TAB=='videos'?'active':'' ?>" href="?tab=videos&sort=desc">Videos</a>
  </li>
</ul>

<div class="tab-content p-4 bg-white border border-top-0">

<?php if ($TAB == 'home'): ?>

<?php
$channel = yt_api(
    "https://www.googleapis.com/youtube/v3/channels?
    part=snippet,statistics&id=$CHANNEL_ID&key=$API_KEY"
);
$c = $channel['items'][0];
?>
<h3><?= $c['snippet']['title'] ?></h3>
<p><?= $c['snippet']['description'] ?></p>
<p>
<strong>Subscribers:</strong> <?= number_format($c['statistics']['subscriberCount']) ?><br>
<strong>Views:</strong> <?= number_format($c['statistics']['viewCount']) ?>
</p>

<?php endif; ?>

<?php if ($TAB == 'videos'): ?>

<!-- SORT -->
<div class="mb-3">
  <a class="btn btn-outline-primary btn-sm <?= $SORT=='desc'?'active':'' ?>" href="?tab=videos&sort=desc">
    Newest → Oldest
  </a>
  <a class="btn btn-outline-primary btn-sm <?= $SORT=='asc'?'active':'' ?>" href="?tab=videos&sort=asc">
    Oldest → Newest
  </a>
</div>

<?php
$videos = yt_api(
    "https://www.googleapis.com/youtube/v3/search?
    part=snippet&channelId=$CHANNEL_ID
    &maxResults=25&order=date&type=video&key=$API_KEY"
)['items'];

usort($videos, function($a, $b) use ($SORT) {
    return $SORT == 'asc'
        ? strtotime($a['snippet']['publishedAt']) <=> strtotime($b['snippet']['publishedAt'])
        : strtotime($b['snippet']['publishedAt']) <=> strtotime($a['snippet']['publishedAt']);
});
?>

<div class="row">
<?php foreach ($videos as $v): ?>
<div class="col-md-4 mb-4">
  <div class="card h-100">
    <img src="<?= $v['snippet']['thumbnails']['medium']['url'] ?>" class="card-img-top">
    <div class="card-body">
      <h6 class="card-title"><?= $v['snippet']['title'] ?></h6>
      <small class="text-muted">
        <?= date("Y-m-d H:i", strtotime($v['snippet']['publishedAt'])) ?>
      </small>
    </div>
    <div class="card-footer text-center">
      <a target="_blank" class="btn btn-sm btn-danger"
         href="https://www.youtube.com/watch?v=<?= $v['id']['videoId'] ?>">
         Watch
      </a>
    </div>
  </div>
</div>
<?php endforeach; ?>
</div>

<?php endif; ?>

</div>
</div>
</body>
</html>
