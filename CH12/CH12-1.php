
<!DOCTYPE html>
<html lang="zh-TW">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BTS Universe | Beyond The Stars</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Noto+Sans+TC:wght@400;500;700;900&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#090713;
    --panel:#171226;
    --panel2:#211934;
    --text:#fff;
    --sub:#bcb1ce;
    --purple:#b78cff;
    --pink:#f2a8df;
    --border:rgba(255,255,255,.12);
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    scroll-behavior:smooth;
}

body {
    background:var(--bg);
    color:var(--text);
    font-family:'Poppins','Noto Sans TC',sans-serif;
    overflow-x:hidden;
    transition:background .4s,color .4s;
}

body.light {
    --bg:#f6f0ff;
    --panel:#fff;
    --panel2:#eee5ff;
    --text:#241637;
    --sub:#766887;
    --purple:#8655d8;
    --pink:#d66db5;
    --border:rgba(60,35,90,.13);
}

a {text-decoration:none;color:inherit;}
button {font-family:inherit;cursor:pointer;}
img {max-width:100%;}

/* 頁面進度條 */

#progress {
    position:fixed;
    top:0;
    left:0;
    height:4px;
    width:0;
    background:linear-gradient(90deg,#9d70ff,#f3a9df);
    z-index:3000;
    box-shadow:0 0 15px #bd91ff;
}

/* 背景星空 */

#space {
    position:fixed;
    inset:0;
    z-index:-5;
    pointer-events:none;
    overflow:hidden;
}

.star {
    position:absolute;
    width:2px;
    height:2px;
    border-radius:50%;
    background:#fff;
    animation:twinkle 2s infinite alternate;
}

@keyframes twinkle {
    from {opacity:.15;transform:scale(.7);}
    to {opacity:1;transform:scale(1.7);}
}

.orb {
    position:fixed;
    width:380px;
    height:380px;
    border-radius:50%;
    filter:blur(100px);
    opacity:.12;
    z-index:-4;
    pointer-events:none;
    animation:orbMove 12s ease-in-out infinite alternate;
}

.orb.one {
    background:#9b62ff;
    top:10%;
    left:-150px;
}

.orb.two {
    background:#e66fc9;
    bottom:5%;
    right:-150px;
    animation-delay:3s;
}

@keyframes orbMove {
    to {transform:translate(100px,80px) scale(1.3);}
}

.shooting {
    position:absolute;
    width:130px;
    height:2px;
    background:linear-gradient(90deg,#fff,transparent);
    transform:rotate(-35deg);
    animation:shoot 5s linear infinite;
    opacity:0;
}

@keyframes shoot {
    0% {transform:translate(0,0) rotate(-35deg);opacity:0;}
    10% {opacity:1;}
    40% {transform:translate(-500px,300px) rotate(-35deg);opacity:0;}
    100% {opacity:0;}
}

/* 滑鼠光暈 */

#cursorGlow {
    position:fixed;
    width:220px;
    height:220px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(183,140,255,.12),transparent 70%);
    pointer-events:none;
    z-index:100;
    transform:translate(-50%,-50%);
}

/* 導覽列 */

header {
    position:fixed;
    top:4px;
    left:0;
    width:100%;
    padding:17px 7%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    z-index:1000;
    background:rgba(9,7,19,.78);
    backdrop-filter:blur(20px);
    border-bottom:1px solid var(--border);
}

body.light header {
    background:rgba(255,255,255,.85);
}

.logo {
    font-size:27px;
    font-weight:900;
    letter-spacing:5px;
    background:linear-gradient(90deg,var(--purple),var(--pink));
    -webkit-background-clip:text;
    color:transparent;
}

nav {
    display:flex;
    align-items:center;
    gap:30px;
}

nav a {
    color:var(--sub);
    font-size:13px;
    position:relative;
    transition:.3s;
}

nav a::after {
    content:"";
    position:absolute;
    bottom:-7px;
    left:0;
    width:0;
    height:2px;
    background:var(--purple);
    transition:.3s;
}

nav a:hover {
    color:var(--purple);
}

nav a:hover::after {
    width:100%;
}

.header-right {
    display:flex;
    gap:10px;
}

.icon-btn {
    width:40px;
    height:40px;
    border-radius:50%;
    border:1px solid var(--border);
    background:var(--panel);
    color:var(--text);
    font-size:18px;
    transition:.3s;
}

.icon-btn:hover {
    background:var(--purple);
    color:white;
    transform:rotate(15deg);
}

.menu-btn {display:none;}

/* 首頁 */

.hero {
    min-height:100vh;
    padding:150px 20px 100px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    position:relative;
    overflow:hidden;
}

.hero-content {
    position:relative;
    z-index:2;
    animation:heroEnter 1.3s ease both;
}

@keyframes heroEnter {
    from {opacity:0;transform:translateY(45px);}
    to {opacity:1;transform:translateY(0);}
}

.hero-tag {
    display:inline-block;
    border:1px solid rgba(183,140,255,.5);
    color:var(--purple);
    padding:10px 22px;
    border-radius:40px;
    letter-spacing:4px;
    font-size:11px;
    background:rgba(183,140,255,.08);
    box-shadow:0 0 30px rgba(183,140,255,.12);
}

.hero h1 {
    font-size:clamp(90px,18vw,190px);
    line-height:1;
    letter-spacing:18px;
    font-weight:900;
    margin-top:25px;
    background:linear-gradient(120deg,#fff,#c5a2ff,#f3a9df,#fff);
    background-size:300%;
    -webkit-background-clip:text;
    color:transparent;
    animation:gradientMove 6s linear infinite;
    filter:drop-shadow(0 0 30px rgba(180,130,255,.2));
}

@keyframes gradientMove {
    to {background-position:300% center;}
}

.hero h2 {
    font-size:clamp(16px,3vw,28px);
    letter-spacing:9px;
    margin-top:15px;
}

.hero p {
    max-width:650px;
    margin:30px auto;
    color:var(--sub);
    line-height:2.2;
    font-size:15px;
}

.hero-buttons {
    display:flex;
    justify-content:center;
    gap:16px;
    flex-wrap:wrap;
}

.btn {
    display:inline-block;
    padding:14px 30px;
    border-radius:40px;
    font-size:14px;
    font-weight:700;
    transition:.35s;
}

.btn-main {
    background:linear-gradient(100deg,#9668e9,#df91d2);
    color:white;
    box-shadow:0 0 25px rgba(160,110,255,.3);
}

.btn-line {
    border:1px solid var(--purple);
    color:var(--text);
}

.btn:hover {
    transform:translateY(-6px) scale(1.04);
    box-shadow:0 10px 35px rgba(183,140,255,.35);
}

.hero-bottom {
    position:absolute;
    bottom:35px;
    color:var(--sub);
    font-size:11px;
    letter-spacing:5px;
    animation:upDown 2s infinite;
}

@keyframes upDown {
    50% {transform:translateY(10px);}
}

/* 共用標題 */

section {
    padding:110px 8%;
}

.section-title {
    text-align:center;
    margin-bottom:55px;
}

.section-title span {
    color:var(--purple);
    font-size:11px;
    letter-spacing:5px;
    font-weight:700;
}

.section-title h2 {
    font-size:clamp(30px,5vw,46px);
    margin:12px 0;
    font-weight:900;
}

.section-title p {
    color:var(--sub);
    font-size:14px;
}

.gradient {
    background:linear-gradient(90deg,var(--purple),var(--pink));
    -webkit-background-clip:text;
    color:transparent;
}

/* 關於 */

.about {
    background:linear-gradient(180deg,transparent,rgba(145,95,230,.07),transparent);
}

.about-box {
    max-width:950px;
    margin:auto;
    padding:50px;
    text-align:center;
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:28px;
    box-shadow:0 20px 60px rgba(0,0,0,.18);
    position:relative;
    overflow:hidden;
}

.about-box::before {
    content:"";
    position:absolute;
    width:200px;
    height:200px;
    background:var(--purple);
    filter:blur(120px);
    opacity:.2;
    top:-100px;
    left:40%;
}

.about-box h3 {
    font-size:28px;
    margin-bottom:20px;
}

.about-box p {
    position:relative;
    color:var(--sub);
    line-height:2.2;
    font-size:15px;
}

.stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-top:35px;
}

.stat strong {
    display:block;
    font-size:36px;
    color:var(--purple);
}

.stat span {
    color:var(--sub);
    font-size:13px;
}

/* 成員搜尋 */

.tools {
    display:flex;
    justify-content:center;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.search {
    width:min(330px,100%);
    padding:14px 22px;
    border-radius:30px;
    border:1px solid var(--border);
    background:var(--panel);
    color:var(--text);
    outline:none;
}

.search:focus {
    border-color:var(--purple);
    box-shadow:0 0 15px rgba(183,140,255,.2);
}

.filter {
    border:1px solid var(--border);
    background:var(--panel);
    color:var(--text);
    border-radius:30px;
    padding:12px 22px;
    transition:.3s;
}

.filter.active,.filter:hover {
    background:var(--purple);
    color:white;
}

/* 成員卡片 */

.member-grid {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
}

.member-card {
    background:var(--panel);
    border:1px solid var(--border);
    border-radius:23px;
    overflow:hidden;
    position:relative;
    box-shadow:0 15px 40px rgba(0,0,0,.15);
    transform-style:preserve-3d;
    transition:transform .25s,border-color .3s,box-shadow .3s;
    opacity:0;
    animation:cardEnter .8s ease forwards;
}

.member-card:nth-child(2) {animation-delay:.1s;}
.member-card:nth-child(3) {animation-delay:.2s;}
.member-card:nth-child(4) {animation-delay:.3s;}
.member-card:nth-child(5) {animation-delay:.4s;}
.member-card:nth-child(6) {animation-delay:.5s;}
.member-card:nth-child(7) {animation-delay:.6s;}

@keyframes cardEnter {
    to {opacity:1;}
}

.member-card:hover {
    border-color:var(--purple);
    box-shadow:0 20px 55px rgba(150,100,255,.2);
}

.photo {
    height:350px;
    padding:12px;
    display:flex;
    justify-content:center;
    align-items:center;
    position:relative;
    overflow:hidden;
    background:linear-gradient(145deg,#302044,#130f20);
}

.photo::after {
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(180deg,transparent 65%,rgba(10,5,20,.3));
    pointer-events:none;
}

.photo img {
    width:100%;
    height:100%;
    object-fit:contain;
    object-position:center;
    display:block;
    opacity:0;
    transform:scale(.94);
    transition:opacity .8s,transform .8s;
}

.photo img.loaded {
    opacity:1;
    transform:scale(1);
}

.member-card:hover .photo img {
    transform:scale(1.07);
}

/* 圖片載入失敗 */

.image-error {
    display:none;
    width:100%;
    height:100%;
    align-items:center;
    justify-content:center;
    flex-direction:column;
    color:#d9c7ff;
    text-align:center;
    gap:12px;
    font-size:14px;
}

.image-error strong {
    font-size:38px;
}

.image-error small {
    color:#b7a6cc;
    font-size:11px;
    word-break:break-all;
    padding:0 10px;
}

.member-info {
    padding:22px;
}

.member-number {
    color:var(--purple);
    font-size:10px;
    letter-spacing:3px;
}

.member-info h3 {
    margin:8px 0;
    font-size:21px;
}

.member-info p {
    color:var(--sub);
    font-size:13px;
}

.member-bottom {
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-top:20px;
}

.more {
    border:none;
    background:none;
    color:var(--purple);
    font-weight:700;
    transition:.3s;
}

.more:hover {
    letter-spacing:1px;
}

.heart {
    width:39px;
    height:39px;
    border-radius:50%;
    border:none;
    background:var(--panel2);
    color:var(--sub);
    font-size:19px;
    transition:.3s;
}

.heart.active {
    color:#ff6eaa;
    animation:heartBeat .4s;
    background:rgba(255,100,160,.15);
}

@keyframes heartBeat {
    50% {transform:scale(1.4);}
}

/* 歌曲 */

.music {
    background:linear-gradient(180deg,transparent,rgba(145,95,230,.07),transparent);
}

.song-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
    max-width:1050px;
    margin:auto;
}

.song-card {
    padding:30px;
    border-radius:23px;
    border:1px solid var(--border);
    background:var(--panel);
    transition:.35s;
    position:relative;
    overflow:hidden;
}

.song-card:hover {
    transform:translateY(-9px);
    border-color:var(--purple);
    box-shadow:0 15px 40px rgba(150,100,255,.15);
}

.song-art {
    width:75px;
    height:75px;
    border-radius:20px;
    display:grid;
    place-items:center;
    font-size:30px;
    background:linear-gradient(135deg,#9868e9,#df91d2);
    margin-bottom:25px;
    box-shadow:0 8px 25px rgba(150,100,255,.25);
}

.song-card h3 {
    font-size:21px;
    margin-bottom:7px;
}

.song-card p {
    color:var(--sub);
    font-size:12px;
}

.song-card audio {
    width:100%;
    margin-top:20px;
    height:38px;
}

.equalizer {
    display:flex;
    gap:4px;
    align-items:end;
    height:25px;
    margin-top:15px;
}

.equalizer i {
    width:4px;
    height:8px;
    background:var(--purple);
    border-radius:5px;
}

.song-card.playing .equalizer i {
    animation:eq .5s infinite alternate;
}

.song-card.playing .equalizer i:nth-child(2) {animation-delay:.1s;}
.song-card.playing .equalizer i:nth-child(3) {animation-delay:.2s;}
.song-card.playing .equalizer i:nth-child(4) {animation-delay:.3s;}

@keyframes eq {
    to {height:24px;}
}

/* 標語 */

.quote {
    text-align:center;
    padding:130px 20px;
}

.quote h2 {
    font-size:clamp(25px,5vw,45px);
    line-height:1.6;
    text-shadow:0 0 30px rgba(183,140,255,.3);
}

.quote p {
    color:var(--purple);
    letter-spacing:5px;
    margin-top:20px;
    font-size:12px;
}

/* Footer */

footer {
    background:var(--panel);
    border-top:1px solid var(--border);
    text-align:center;
    padding:50px 20px;
}

footer h2 {
    font-size:32px;
    letter-spacing:8px;
    color:var(--purple);
}

footer p {
    color:var(--sub);
    font-size:12px;
    margin-top:12px;
}

/* 詳細視窗 */

.modal {
    position:fixed;
    inset:0;
    z-index:2000;
    background:rgba(0,0,0,.83);
    display:none;
    align-items:center;
    justify-content:center;
    padding:20px;
    backdrop-filter:blur(12px);
}

.modal.show {
    display:flex;
}

.modal-box {
    position:relative;
    width:min(540px,100%);
    background:var(--panel);
    border:1px solid var(--purple);
    border-radius:25px;
    padding:30px;
    text-align:center;
    animation:modalIn .4s ease;
    box-shadow:0 0 50px rgba(150,100,255,.2);
}

@keyframes modalIn {
    from {opacity:0;transform:translateY(30px) scale(.9);}
    to {opacity:1;transform:translateY(0) scale(1);}
}

.modal-box img {
    width:100%;
    height:300px;
    object-fit:contain;
    border-radius:15px;
    background:var(--panel2);
}

.modal-box h2 {
    color:var(--purple);
    margin-top:18px;
    font-size:27px;
}

.modal-box p {
    color:var(--sub);
    line-height:2;
    margin-top:12px;
    font-size:14px;
}

.close {
    position:absolute;
    right:17px;
    top:10px;
    border:none;
    background:none;
    color:var(--text);
    font-size:30px;
}

/* 回頂端 */

#topBtn {
    position:fixed;
    right:25px;
    bottom:25px;
    width:48px;
    height:48px;
    border:0;
    border-radius:50%;
    background:linear-gradient(135deg,#9868e9,#df91d2);
    color:white;
    font-size:22px;
    display:none;
    z-index:1000;
    box-shadow:0 5px 25px rgba(150,100,255,.3);
    transition:.3s;
}

#topBtn:hover {
    transform:translateY(-5px);
}

/* 區塊滑入 */

.reveal {
    opacity:0;
    transform:translateY(45px);
    transition:opacity .9s,transform .9s;
}

.reveal.visible {
    opacity:1;
    transform:translateY(0);
}

/* 手機版 */

@media(max-width:1050px) {
    .member-grid {
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:700px) {
    header {padding:14px 5%;}
    .menu-btn {display:block;}

    nav {
        display:none;
        position:absolute;
        top:68px;
        left:0;
        width:100%;
        padding:25px;
        background:var(--panel);
        flex-direction:column;
        gap:22px;
        border-bottom:1px solid var(--border);
    }

    nav.open {display:flex;}

    section {padding:80px 6%;}

    .member-grid {
        grid-template-columns:1fr;
        max-width:420px;
        margin:auto;
    }

    .photo {height:420px;}

    .song-grid {grid-template-columns:1fr;}

    .about-box {padding:30px 20px;}

    .stats {gap:8px;}
    .stat strong {font-size:25px;}
    .stat span {font-size:11px;}

    .hero h1 {letter-spacing:8px;}

    #cursorGlow {display:none;}
}
</style>
</head>

<body>

<div id="progress"></div>
<div id="space"></div>
<div class="orb one"></div>
<div class="orb two"></div>
<div id="cursorGlow"></div>

<header>
    <a href="#home" class="logo">BTS.</a>

    <nav id="nav">
        <a href="#home">首頁 HOME</a>
        <a href="#about">關於 BTS</a>
        <a href="#members">成員介紹</a>
        <a href="#music">熱門歌曲</a>
    </nav>

    <div class="header-right">
        <button class="icon-btn" id="themeBtn">☀</button>
        <button class="icon-btn menu-btn" id="menuBtn">☰</button>
    </div>
</header>

<!-- 首頁 -->

<section class="hero" id="home">
    <div class="hero-content">
        <span class="hero-tag">WELCOME TO THE BTS UNIVERSE</span>

        <h1>BTS</h1>
        <h2>BEYOND THE STARS</h2>

        <p>
            七個不同的靈魂，因為音樂而相遇。<br>
            七種不同的魅力，創造出屬於他們的傳奇。<br>
            歡迎來到 BTS 的夢幻星球。
        </p>

        <div class="hero-buttons">
            <a href="#members" class="btn btn-main">探索七位成員 ✦</a>
            <a href="#music" class="btn btn-line">聆聽 BTS 音樂</a>
        </div>
    </div>

    <div class="hero-bottom">SCROLL TO EXPLORE ↓</div>
</section>

<!-- 關於 -->

<section class="about reveal" id="about">
    <div class="section-title">
        <span>ABOUT BTS</span>
        <h2>認識 <span class="gradient">BTS</span></h2>
        <p>不只是音樂，更是一段陪伴與成長的故事。</p>
    </div>

    <div class="about-box">
        <h3>Beyond The Scene</h3>

        <p>
            BTS（防彈少年團）是來自韓國的男子音樂團體，
            於 2013 年出道，由 RM、Jin、SUGA、j-hope、
            Jimin、V 和 Jung Kook 七位成員組成。
            他們透過音樂分享夢想、成長、自我認同與生活故事，
            也用作品帶給粉絲力量。
        </p>

        <div class="stats">
            <div class="stat">
                <strong>7</strong>
                <span>位團體成員</span>
            </div>
            <div class="stat">
                <strong>2013</strong>
                <span>出道年份</span>
            </div>
            <div class="stat">
                <strong>ARMY</strong>
                <span>粉絲名稱</span>
            </div>
        </div>
    </div>
</section>

<!-- 成員 -->

<section id="members" class="reveal">
    <div class="section-title">
        <span>MEET THE MEMBERS</span>
        <h2>七位成員 <span class="gradient">介紹</span></h2>
        <p>每一位成員都有獨特的魅力。</p>
    </div>

    <div class="tools">
        <input id="search" class="search" placeholder="搜尋成員名稱...">
        <button class="filter active" data-filter="all">全部成員</button>
        <button class="filter" data-filter="favorite">我的收藏</button>
    </div>

    <div class="member-grid" id="memberGrid">

        <article class="member-card" data-name="RM 金南俊">
            <div class="photo">
                <img src="images/rm.jpg" alt="RM 金南俊">
                <div class="image-error">
                    <strong>RM</strong>
                    <span>圖片載入失敗</span>
                    <small>images/rm.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">01 / LEADER</span>
                <h3>RM 金南俊</h3>
                <p>隊長 · Rapper · 1994</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(0)">了解更多 →</button>
                    <button class="heart" data-id="0">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="JIN 金碩珍">
            <div class="photo">
                <img src="images/jin.jpg" alt="Jin 金碩珍">
                <div class="image-error">
                    <strong>JIN</strong>
                    <span>圖片載入失敗</span>
                    <small>images/jin.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">02 / VOCAL</span>
                <h3>JIN 金碩珍</h3>
                <p>主唱 · 1992</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(1)">了解更多 →</button>
                    <button class="heart" data-id="1">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="SUGA 閔玧其">
            <div class="photo">
                <img src="images/suga.jpg" alt="SUGA 閔玧其">
                <div class="image-error">
                    <strong>SUGA</strong>
                    <span>圖片載入失敗</span>
                    <small>images/suga.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">03 / RAPPER</span>
                <h3>SUGA 閔玧其</h3>
                <p>Rapper · 製作人 · 1993</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(2)">了解更多 →</button>
                    <button class="heart" data-id="2">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="JHOPE 鄭號錫">
            <div class="photo">
                <img src="images/jhope.jpg" alt="j-hope 鄭號錫">
                <div class="image-error">
                    <strong>j-hope</strong>
                    <span>圖片載入失敗</span>
                    <small>images/jhope.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">04 / DANCER</span>
                <h3>j-hope 鄭號錫</h3>
                <p>Rapper · 舞者 · 1994</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(3)">了解更多 →</button>
                    <button class="heart" data-id="3">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="JIMIN 朴智旻">
            <div class="photo">
                <img src="images/jimin.jpg" alt="Jimin 朴智旻">
                <div class="image-error">
                    <strong>JIMIN</strong>
                    <span>圖片載入失敗</span>
                    <small>images/jimin.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">05 / VOCAL</span>
                <h3>Jimin 朴智旻</h3>
                <p>主唱 · 舞者 · 1995</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(4)">了解更多 →</button>
                    <button class="heart" data-id="4">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="V 金泰亨">
            <div class="photo">
                <img src="images/v.jpg" alt="V 金泰亨">
                <div class="image-error">
                    <strong>V</strong>
                    <span>圖片載入失敗</span>
                    <small>images/v.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">06 / VOCAL</span>
                <h3>V 金泰亨</h3>
                <p>主唱 · 1995</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(5)">了解更多 →</button>
                    <button class="heart" data-id="5">♡</button>
                </div>
            </div>
        </article>

        <article class="member-card" data-name="JUNGKOOK 田柾國">
            <div class="photo">
                <img src="images/jungkook.jpg" alt="Jung Kook 田柾國">
                <div class="image-error">
                    <strong>JUNGKOOK</strong>
                    <span>圖片載入失敗</span>
                    <small>images/jungkook.jpg</small>
                </div>
            </div>
            <div class="member-info">
                <span class="member-number">07 / GOLDEN MAKNAE</span>
                <h3>Jung Kook 田柾國</h3>
                <p>主唱 · 舞者 · 1997</p>
                <div class="member-bottom">
                    <button class="more" onclick="showMember(6)">了解更多 →</button>
                    <button class="heart" data-id="6">♡</button>
                </div>
            </div>
        </article>

    </div>
</section>

<!-- 音樂 -->

<section class="music reveal" id="music">
    <div class="section-title">
        <span>MUSIC COLLECTION</span>
        <h2>熱門 <span class="gradient">歌曲</span></h2>
        <p>戴上耳機，感受 BTS 的音樂魅力。</p>
    </div>

    <div class="song-grid">

        <div class="song-card">
            <div class="song-art">♫</div>
            <h3>Dynamite</h3>
            <p>2020 · Digital Single</p>
            <div class="equalizer"><i></i><i></i><i></i><i></i></div>
            <audio controls preload="none">
                <source src="music/dynamite.mp3" type="audio/mpeg">
            </audio>
        </div>

        <div class="song-card">
            <div class="song-art">♪</div>
            <h3>Butter</h3>
            <p>2021 · Digital Single</p>
            <div class="equalizer"><i></i><i></i><i></i><i></i></div>
            <audio controls preload="none">
                <source src="music/butter.mp3" type="audio/mpeg">
            </audio>
        </div>

        <div class="song-card">
            <div class="song-art">✦</div>
            <h3>Spring Day</h3>
            <p>2017 · You Never Walk Alone</p>
            <div class="equalizer"><i></i><i></i><i></i><i></i></div>
            <audio controls preload="none">
                <source src="music/springday.mp3" type="audio/mpeg">
            </audio>
        </div>

    </div>
</section>

<!-- 標語 -->

<section class="quote reveal">
    <h2>You Never Walk Alone.</h2>
    <p>WITH BTS · WITH ARMY ✦</p>
</section>

<footer>
    <h2>BTS.</h2>
    <p>BEYOND THE STARS</p>
    <p>此網站為粉絲介紹網站，非官方網站。</p>
    <p>© 2026 BTS Fan Website</p>
</footer>

<!-- 成員彈窗 -->

<div class="modal" id="modal">
    <div class="modal-box">
        <button class="close" onclick="closeModal()">×</button>
        <img id="modalImg" src="" alt="成員照片">
        <h2 id="modalName"></h2>
        <p id="modalRole"></p>
        <p id="modalDescription"></p>
    </div>
</div>

<button id="topBtn">↑</button>

<script>

/* 星空 */

const space = document.getElementById("space");

for(let i=0;i<130;i++){
    const star=document.createElement("span");
    star.className="star";
    star.style.left=Math.random()*100+"%";
    star.style.top=Math.random()*100+"%";
    star.style.animationDelay=Math.random()*4+"s";
    star.style.animationDuration=(1+Math.random()*4)+"s";
    space.appendChild(star);
}

for(let i=0;i<4;i++){
    const shooting=document.createElement("span");
    shooting.className="shooting";
    shooting.style.left=(30+Math.random()*70)+"%";
    shooting.style.top=(Math.random()*60)+"%";
    shooting.style.animationDelay=(i*2)+"s";
    space.appendChild(shooting);
}

/* 滑鼠光暈 */

const cursorGlow=document.getElementById("cursorGlow");

document.addEventListener("mousemove",e=>{
    cursorGlow.style.left=e.clientX+"px";
    cursorGlow.style.top=e.clientY+"px";
});

/* 圖片載入檢查 */

document.querySelectorAll(".photo img").forEach(img=>{
    function loaded(){
        img.classList.add("loaded");
        img.nextElementSibling.style.display="none";
    }

    function failed(){
        img.style.display="none";
        img.nextElementSibling.style.display="flex";
    }

    img.addEventListener("load",loaded);
    img.addEventListener("error",failed);

    if(img.complete){
        if(img.naturalWidth>0) loaded();
        else failed();
    }
});

/* 成員資料 */

const members=[
    {
        name:"RM 金南俊",
        role:"隊長 · Rapper · 1994",
        img:"images/rm.jpg",
        description:"BTS 的隊長，擁有出色的饒舌能力與創作才華。他喜歡閱讀，也常透過音樂分享自己的想法。"
    },
    {
        name:"JIN 金碩珍",
        role:"主唱 · 1992",
        img:"images/jin.jpg",
        description:"以溫暖的歌聲和幽默的個性受到喜愛，舞台上展現出成熟又迷人的魅力。"
    },
    {
        name:"SUGA 閔玧其",
        role:"Rapper · 製作人 · 1993",
        img:"images/suga.jpg",
        description:"擅長饒舌與音樂製作，作品常帶有真實情感與深刻想法。"
    },
    {
        name:"j-hope 鄭號錫",
        role:"Rapper · 舞者 · 1994",
        img:"images/jhope.jpg",
        description:"以充滿能量的舞蹈和舞台魅力聞名，也有鮮明的個人音樂風格。"
    },
    {
        name:"Jimin 朴智旻",
        role:"主唱 · 舞者 · 1995",
        img:"images/jimin.jpg",
        description:"擁有細膩的舞蹈表現與獨特嗓音，舞台表演充滿感染力。"
    },
    {
        name:"V 金泰亨",
        role:"主唱 · 1995",
        img:"images/v.jpg",
        description:"以獨特的低沉嗓音和個人魅力受到關注，也喜歡攝影與藝術。"
    },
    {
        name:"Jung Kook 田柾國",
        role:"主唱 · 舞者 · 1997",
        img:"images/jungkook.jpg",
        description:"以出色的歌唱、舞蹈和多方面的舞台能力受到喜愛，也被稱為黃金忙內。"
    }
];

/* 詳細介紹 */

function showMember(index){
    const m=members[index];

    document.getElementById("modalImg").src=m.img;
    document.getElementById("modalName").textContent=m.name;
    document.getElementById("modalRole").textContent=m.role;
    document.getElementById("modalDescription").textContent=m.description;

    document.getElementById("modal").classList.add("show");
}

function closeModal(){
    document.getElementById("modal").classList.remove("show");
}

document.getElementById("modal").addEventListener("click",e=>{
    if(e.target.id==="modal") closeModal();
});

document.addEventListener("keydown",e=>{
    if(e.key==="Escape") closeModal();
});

/* 收藏功能 */

let favorites=JSON.parse(localStorage.getItem("btsFavorites")||"[]");

function updateFavorites(){
    document.querySelectorAll(".heart").forEach(btn=>{
        const id=Number(btn.dataset.id);
        const active=favorites.includes(id);

        btn.classList.toggle("active",active);
        btn.textContent=active?"♥":"♡";
    });
}

document.querySelectorAll(".heart").forEach(btn=>{
    btn.addEventListener("click",()=>{
        const id=Number(btn.dataset.id);

        if(favorites.includes(id)){
            favorites=favorites.filter(x=>x!==id);
        }else{
            favorites.push(id);
        }

        localStorage.setItem("btsFavorites",JSON.stringify(favorites));
        updateFavorites();
        filterMembers();
    });
});

updateFavorites();

/* 搜尋和收藏分類 */

let currentFilter="all";

function filterMembers(){
    const keyword=document.getElementById("search").value.toLowerCase();

    document.querySelectorAll(".member-card").forEach((card,index)=>{
        const name=card.dataset.name.toLowerCase();
        const matchName=name.includes(keyword);
        const matchFavorite=currentFilter==="all"||favorites.includes(index);

        card.style.display=matchName&&matchFavorite?"":"none";
    });
}

document.getElementById("search").addEventListener("input",filterMembers);

document.querySelectorAll(".filter").forEach(btn=>{
    btn.addEventListener("click",()=>{
        document.querySelectorAll(".filter").forEach(b=>b.classList.remove("active"));

        btn.classList.add("active");
        currentFilter=btn.dataset.filter;
        filterMembers();
    });
});

/* 主題切換 */

const themeBtn=document.getElementById("themeBtn");

if(localStorage.getItem("btsTheme")==="light"){
    document.body.classList.add("light");
    themeBtn.textContent="☾";
}

themeBtn.addEventListener("click",()=>{
    document.body.classList.toggle("light");

    const light=document.body.classList.contains("light");

    themeBtn.textContent=light?"☾":"☀";
    localStorage.setItem("btsTheme",light?"light":"dark");
});

/* 手機導覽 */

const menuBtn=document.getElementById("menuBtn");
const nav=document.getElementById("nav");

menuBtn.addEventListener("click",()=>{
    nav.classList.toggle("open");
});

document.querySelectorAll("nav a").forEach(a=>{
    a.addEventListener("click",()=>{
        nav.classList.remove("open");
    });
});

/* 滾動進度 */

window.addEventListener("scroll",()=>{
    const total=document.documentElement.scrollHeight-window.innerHeight;
    const progress=total>0?(window.scrollY/total)*100:0;

    document.getElementById("progress").style.width=progress+"%";

    document.getElementById("topBtn").style.display=
        window.scrollY>400?"block":"none";
});

/* 回頂端 */

document.getElementById("topBtn").addEventListener("click",()=>{
    window.scrollTo({top:0,behavior:"smooth"});
});

/* 滾動出現動畫 */

const observer=new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
        if(entry.isIntersecting){
            entry.target.classList.add("visible");
        }
    });
},{threshold:.12});

document.querySelectorAll(".reveal").forEach(el=>{
    observer.observe(el);
});

/* 卡片 3D 傾斜 */

if(window.matchMedia("(hover: hover) and (pointer: fine)").matches){
    document.querySelectorAll(".member-card").forEach(card=>{
        card.addEventListener("mousemove",e=>{
            const rect=card.getBoundingClientRect();
            const x=e.clientX-rect.left;
            const y=e.clientY-rect.top;

            const rotateY=((x/rect.width)-.5)*10;
            const rotateX=(.5-(y/rect.height))*10;

            card.style.transform=
                `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;
        });

        card.addEventListener("mouseleave",()=>{
            card.style.transform="";
        });
    });
}

/* 音樂播放動畫 */

document.querySelectorAll("audio").forEach(audio=>{
    const card=audio.closest(".song-card");

    audio.addEventListener("play",()=>{
        document.querySelectorAll("audio").forEach(other=>{
            if(other!==audio){
                other.pause();
                other.closest(".song-card").classList.remove("playing");
            }
        });

        card.classList.add("playing");
    });

    audio.addEventListener("pause",()=>{
        card.classList.remove("playing");
    });

    audio.addEventListener("ended",()=>{
        card.classList.remove("playing");
    });
});

</script>

</body>
</html>
