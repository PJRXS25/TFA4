<?php

$allStories = [

    1 => [

        'username' => 'ducati_rider',

        'image' => 'https://tse1.mm.bing.net/th?q=Ducati+Panigale+V4+Big+Bike+Wallpaper&w=900&h=1200&c=7&rs=1&p=0',

        'timestamp' => '2h ago',

        'content' => 'Red superbike power 🏍️',

    ],

    2 => [

        'username' => 'yamaha_r1',

        'image' => 'https://tse2.mm.bing.net/th?q=Yamaha+R1+Big+Bike+Wallpaper&w=900&h=1200&c=7&rs=1&p=0',

        'timestamp' => '1h ago',

        'content' => 'Night ride energy 🌙',

    ],

    3 => [

        'username' => 'kawasaki_beast',

        'image' => 'https://tse3.mm.bing.net/th?q=Kawasaki+Ninja+ZX10R+Big+Bike+Wallpaper&w=900&h=1200&c=7&rs=1&p=0',

        'timestamp' => '50m ago',

        'content' => 'Road beast mode 🔥',

    ],

    4 => [

        'username' => 'bmw_speed',

        'image' => 'https://tse4.mm.bing.net/th?q=BMW+S1000RR+Big+Bike+Wallpaper&w=900&h=1200&c=7&rs=1&p=0',

        'timestamp' => '30m ago',

        'content' => 'Luxury speed ride ⚡',

    ],

    5 => [

        'username' => 'honda_cbr',

        'image' => 'https://tse1.mm.bing.net/th?q=Honda+CBR1000RR+Big+Bike+Wallpaper&w=900&h=1200&c=7&rs=1&p=0',

        'timestamp' => '10m ago',

        'content' => 'Street king moment 🏁',

    ],

];

$totalStories = count($allStories);

$storyId = isset($_GET['story']) ? (int)$_GET['story'] : 1;

if ($storyId < 1 || $storyId > $totalStories) {

    $storyId = 1;

}

$currentStory = $allStories[$storyId];

$nextStory = ($storyId % $totalStories) + 1;

$prevStory = ($storyId - 2 + $totalStories) % $totalStories + 1;

?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>

body {

    margin: 0;

    background: linear-gradient(135deg, #000000, #1a1a1a, #8b0000);

    display: flex;

    justify-content: center;

    align-items: center;

    height: 100vh;

    font-family: Arial, sans-serif;

}

.story {

    width: 360px;

    height: 640px;

    border-radius: 15px;

    overflow: hidden;

    position: relative;

    background: #000;

    box-shadow: 0 0 30px rgba(255, 0, 0, 0.5);

}

.story img {

    width: 100%;

    height: 100%;

    object-fit: contain;

    background: #000;

}

.overlay {

    position: absolute;

    inset: 0;

    background: linear-gradient(to top, rgba(0,0,0,0.80), rgba(0,0,0,0.10), rgba(0,0,0,0.35));

}

.header {

    position: absolute;

    top: 15px;

    left: 12px;

    right: 12px;

    color: white;

    font-size: 14px;

    z-index: 2;

}

.caption {

    position: absolute;

    bottom: 20px;

    left: 15px;

    right: 15px;

    color: white;

    font-size: 16px;

    z-index: 2;

    font-weight: bold;

}

.progress {

    position: absolute;

    top: 5px;

    left: 5px;

    right: 5px;

    display: flex;

    gap: 5px;

    z-index: 3;

}

.progress div {

    flex: 1;

    height: 3px;

    background: rgba(255,255,255,0.3);

}

.progress .done {

    background: white;

}

.progress .active {

    background: white;

    transform-origin: left;

    animation: load 5s linear forwards;

}

@keyframes load {

    from { transform: scaleX(0); }

    to { transform: scaleX(1); }

}

.tap {

    position: absolute;

    top: 0;

    width: 50%;

    height: 100%;

    z-index: 5;

}

.left {

    left: 0;

}

.right {

    right: 0;

}
</style>
</head>
<body>
<div class="story" id="story">
<div class="progress">
<?php for ($i = 1; $i <= $totalStories; $i++): ?>
<div class="<?php echo $i < $storyId ? 'done' : ($i == $storyId ? 'active' : ''); ?>"></div>
<?php endfor; ?>
</div>
<img src="<?php echo $currentStory['image']; ?>">
<div class="overlay"></div>
<div class="header">
<b><?php echo $currentStory['username']; ?></b> • <?php echo $currentStory['timestamp']; ?>
</div>
<div class="caption">
<?php echo $currentStory['content']; ?>
</div>
<div class="tap left" onclick="goPrev()"></div>
<div class="tap right" onclick="goNext()"></div>
</div>
<script>

setTimeout(() => {

    window.location = "?story=<?php echo $nextStory; ?>";

}, 5000);

function goNext() {

    window.location = "?story=<?php echo $nextStory; ?>";

}

function goPrev() {

    window.location = "?story=<?php echo $prevStory; ?>";

}

let startX = 0;

document.getElementById("story").addEventListener("touchstart", e => {

    startX = e.touches[0].clientX;

});

document.getElementById("story").addEventListener("touchend", e => {

    let endX = e.changedTouches[0].clientX;

    if (startX - endX > 50) {

        goNext();

    } else if (endX - startX > 50) {

        goPrev();

    }

});
</script>
</body>
</html>
 