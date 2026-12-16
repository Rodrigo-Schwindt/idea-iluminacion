@if ($video1)
<div class="mb-5 overflow-hidden videos-hero-banner" style="background-color: #D9D9D9">
  <div class="row g-0 videos-hero-row">
    <div class="col-sm-12 col-md-7 d-flex py-[40px] videos-hero-text"
         style="">
      <div class="hero k pl-[72px] w-[90%] videos-hero-copy">
        @if($video1->title1)<h1 class="text-4xl font-bold ">{{ $video1->title1 }}</h1>@endif
        <div class="content-text text-[#757575] mt-6">
          {!! $video1->content1 !!}
        </div>
      </div>
    </div>
    <div class="col-sm-12 col-md-5 videos-hero-media-wrap">
      <img class="w-full h-full object-cover videos-hero-media"
           src="{{ \App\Support\Media::url($video1->img1) }}"
           alt="Imagen videos"
           style="max-height: 450px;">
    </div>
  </div>
</div>
<style>
  .k h1 { font-size: 42px; line-height: 1.2; }
  .content-text p { margin-bottom: 1rem; }
</style>
@endif

<div class="px-[26px] mx-auto videos-content-wrap">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-[40px]">
    @foreach ($video2 as $item)
     @if ($item->img1)
      <div>
        <div class="video-thumb position-relative cursor-pointer" onclick="openVideoModal('{{ \App\Support\Media::url($item->img1) }}', '{{ addslashes($item->content1) }}')">
          @if($item->img2)
            <img src="{{ \App\Support\Media::url($item->img2) }}" class="w-full object-cover rounded-[4px] videos-grid-media" style="height: 253px;" alt="{{ $item->content1 }}">
          @else
            <video src="{{ \App\Support\Media::url($item->img1) }}#t=0.1" class="w-full object-cover rounded-[4px] videos-grid-media" style="height: 253px;" muted playsinline preload="metadata"><track kind="captions"></video>
          @endif
          <div class="play-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="border-radius: 4px;">
            <div class="play-btn d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: rgba(255,255,255,0.85); border-radius: 50%;">
              <svg width="22" height="26" viewBox="0 0 22 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M22 13L0 26V0L22 13Z" fill="#333"/>
              </svg>
            </div>
          </div>
        </div>
        <div class="text-start mt-2" style="color: #757575">
          <h6><strong>{{ $item->content1 }}</strong></h6>
        </div>
      </div>
    @endif
    @endforeach
  </div>
</div>

<div id="videoLightbox" onclick="closeVideoModal(event)" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); z-index:9999; cursor:pointer;">
  <button onclick="closeVideoModal(event, true)" style="position:absolute; top:20px; right:30px; background:none; border:none; color:#fff; font-size:32px; cursor:pointer; z-index:10001; line-height:1;">&times;</button>
  <div class="vp-wrapper" onclick="event.stopPropagation()">
    <div class="vp-container">
      <video id="videoLightboxPlayer" class="w-full" style="border-radius:8px 8px 0 0; max-height:80vh; display:block;" disablepictureinpicture controlslist="nodownload noplaybackrate" playsinline preload="auto"></video>
      <div id="vpBigPlay" class="vp-big-play" onclick="vpTogglePlay()">
        <svg width="60" height="60" viewBox="0 0 60 60" fill="none"><circle cx="30" cy="30" r="30" fill="rgba(0,0,0,0.4)"/><path d="M24 18L42 30L24 42V18Z" fill="#fff"/></svg>
      </div>
      <div class="vp-controls">
        <button class="vp-btn" onclick="vpTogglePlay()" id="vpPlayBtn">
          <svg id="vpIconPlay" width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M3 1L15 9L3 17V1Z" fill="#fff"/></svg>
          <svg id="vpIconPause" width="18" height="18" viewBox="0 0 18 18" fill="none" style="display:none"><rect x="3" y="2" width="4" height="14" rx="1" fill="#fff"/><rect x="11" y="2" width="4" height="14" rx="1" fill="#fff"/></svg>
        </button>
        <span class="vp-time" id="vpTime">0:00 / 0:00</span>
        <div class="vp-progress" id="vpProgress">
          <div class="vp-progress-bg"></div>
          <div class="vp-progress-fill" id="vpFill"></div>
          <div class="vp-progress-handle" id="vpHandle"></div>
        </div>
        <div class="vp-volume-wrap">
          <button class="vp-btn" onclick="vpToggleMute()">
            <svg id="vpIconVol" width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 9v6h4l5 5V4L7 9H3z" fill="#fff"/><path id="vpVolWave" d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02z" fill="#fff"/></svg>
            <svg id="vpIconMute" width="18" height="18" viewBox="0 0 24 24" fill="none" style="display:none"><path d="M3 9v6h4l5 5V4L7 9H3z" fill="#fff"/><path d="M16 9l6 6m0-6l-6 6" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
          </button>
          <div class="vp-volume-slider" id="vpVolSlider" onclick="vpSetVolume(event)">
            <div class="vp-volume-bg"></div>
            <div class="vp-volume-fill" id="vpVolFill" style="width:100%"></div>
          </div>
        </div>
        <button class="vp-btn" onclick="vpFullscreen()">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z" fill="#fff"/></svg>
        </button>
      </div>
    </div>
    <p id="videoLightboxTitle" class="text-white mt-3" style="font-size:15px; font-weight:600;"></p>
  </div>
</div>

@push('css')
<style>
  .video-thumb { cursor: pointer; }
  .video-thumb video { pointer-events: none; }
  .play-overlay { transition: background 0.2s; }
  .video-thumb:hover .play-overlay { background: rgba(0,0,0,0.1); }
  .play-btn { transition: transform 0.2s; }
  .video-thumb:hover .play-btn { transform: scale(1.1); }

  .vp-wrapper { position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:90%; max-width:900px; cursor:default; }
  .vp-container { position:relative; background:#000; border-radius:8px; overflow:hidden; }
  .vp-big-play { position:absolute; top:0; left:0; width:100%; height:calc(100% - 48px); display:flex; align-items:center; justify-content:center; cursor:pointer; z-index:2; transition:opacity .2s; }
  .vp-big-play.hidden { opacity:0; pointer-events:none; }
  .vp-big-play svg { filter:drop-shadow(0 2px 8px rgba(0,0,0,0.3)); transition:transform .15s; }
  .vp-big-play:hover svg { transform:scale(1.08); }

  .vp-controls { display:flex; align-items:center; gap:10px; padding:10px 16px; background:linear-gradient(transparent, rgba(0,0,0,0.8)); position:absolute; bottom:0; left:0; right:0; z-index:3; }
  .vp-btn { background:none; border:none; cursor:pointer; padding:4px; display:flex; align-items:center; justify-content:center; opacity:.9; transition:opacity .15s; }
  .vp-btn:hover { opacity:1; }
  .vp-time { color:rgba(255,255,255,0.8); font-size:12px; font-family:system-ui,sans-serif; white-space:nowrap; min-width:85px; }

  .vp-progress { flex:1; height:20px; display:flex; align-items:center; cursor:pointer; position:relative; }
  .vp-progress-bg { position:absolute; left:0; right:0; height:4px; background:rgba(255,255,255,0.25); border-radius:2px; }
  .vp-progress-fill { position:absolute; left:0; height:4px; background:#BC6935; border-radius:2px; width:0; pointer-events:none; }
  .vp-progress-handle { position:absolute; width:14px; height:14px; background:#BC6935; border:2px solid #fff; border-radius:50%; top:50%; transform:translate(-50%,-50%); left:0; opacity:0; transition:opacity .15s; pointer-events:none; box-shadow:0 1px 4px rgba(0,0,0,0.4); }
  .vp-progress:hover .vp-progress-handle { opacity:1; }
  .vp-progress:hover .vp-progress-bg, .vp-progress:hover .vp-progress-fill { height:6px; }

  .vp-volume-wrap { display:flex; align-items:center; gap:6px; }
  .vp-volume-slider { width:60px; height:20px; display:flex; align-items:center; cursor:pointer; position:relative; }
  .vp-volume-bg { position:absolute; left:0; right:0; height:4px; background:rgba(255,255,255,0.25); border-radius:2px; }
  .vp-volume-fill { position:absolute; left:0; height:4px; background:#BC6935; border-radius:2px; pointer-events:none; }

  @media (max-width: 767px) {
    .videos-hero-row {
      position: relative;
      height: 340px;
      overflow: hidden;
    }

    .videos-hero-text {
      position: absolute;
      inset: 0;
      z-index: 3;
      padding: 20px !important;
      display: flex;
      align-items: flex-end;
    }

    .videos-hero-copy {
      width: 100% !important;
      padding-left: 0 !important;
      margin: 0 !important;
    }

    .videos-hero-copy h1,
    .videos-hero-copy .content-text,
    .videos-hero-copy .content-text * {
      color: #fff !important;
    }

    .videos-hero-copy h1 {
      font-size: 32px !important;
      margin-bottom: 8px !important;
    }

    .videos-hero-copy .content-text {
      margin-top: 0 !important;
    }

    .videos-hero-media-wrap {
      position: absolute;
      inset: 0;
      z-index: 1;
    }

    .videos-hero-media-wrap::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.26);
      z-index: 2;
    }

    .videos-hero-media {
      width: 100%;
      height: 340px !important;
      max-height: none !important;
      object-fit: cover;
    }
  }

  @media (max-width: 1199px) {
    .videos-content-wrap {
      padding-left: 16px;
      padding-right: 16px;
    }
  }

  @media (max-width: 576px) {
    .videos-grid-media {
      height: 220px !important;
    }

    .vp-wrapper {
      width: 94%;
    }
  }
</style>
@endpush

@push('scripts')
<script>
const vp = {
  get v() { return document.getElementById('videoLightboxPlayer'); },
  get fill() { return document.getElementById('vpFill'); },
  get handle() { return document.getElementById('vpHandle'); },
  dragging: false
};

function fmtTime(s) {
  if (isNaN(s)) return '0:00';
  const m = Math.floor(s / 60), sec = Math.floor(s % 60);
  return m + ':' + (sec < 10 ? '0' : '') + sec;
}

function vpUpdateUI() {
  const v = vp.v;
  if (!v.duration) return;
  const pct = (v.currentTime / v.duration) * 100;
  vp.fill.style.width = pct + '%';
  vp.handle.style.left = pct + '%';
  document.getElementById('vpTime').textContent = fmtTime(v.currentTime) + ' / ' + fmtTime(v.duration);
}

function vpTogglePlay() {
  const v = vp.v;
  const big = document.getElementById('vpBigPlay');
  if (v.paused) {
    v.play();
    document.getElementById('vpIconPlay').style.display = 'none';
    document.getElementById('vpIconPause').style.display = 'block';
    big.classList.add('hidden');
  } else {
    v.pause();
    document.getElementById('vpIconPlay').style.display = 'block';
    document.getElementById('vpIconPause').style.display = 'none';
    big.classList.remove('hidden');
  }
}

function vpSeek(e) {
  const v = vp.v;
  const dur = v.duration;
  if (!dur || isNaN(dur) || !isFinite(dur)) return;
  const rect = document.getElementById('vpProgress').getBoundingClientRect();
  const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
  const newTime = pct * dur;
  v.currentTime = newTime;
  vp.fill.style.width = (pct * 100) + '%';
  vp.handle.style.left = (pct * 100) + '%';
  document.getElementById('vpTime').textContent = fmtTime(newTime) + ' / ' + fmtTime(dur);
}

function vpToggleMute() {
  const v = vp.v;
  v.muted = !v.muted;
  document.getElementById('vpIconVol').style.display = v.muted ? 'none' : 'block';
  document.getElementById('vpIconMute').style.display = v.muted ? 'block' : 'none';
  document.getElementById('vpVolFill').style.width = v.muted ? '0%' : (v.volume * 100) + '%';
}

function vpSetVolume(e) {
  const rect = document.getElementById('vpVolSlider').getBoundingClientRect();
  const pct = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
  vp.v.volume = pct;
  vp.v.muted = false;
  document.getElementById('vpVolFill').style.width = (pct * 100) + '%';
  document.getElementById('vpIconVol').style.display = 'block';
  document.getElementById('vpIconMute').style.display = 'none';
}

function vpFullscreen() {
  const container = document.querySelector('.vp-container');
  if (document.fullscreenElement) {
    document.exitFullscreen();
  } else {
    container.requestFullscreen();
  }
}

// Progress bar drag
(function() {
  var wasPlaying = false;
  document.getElementById('vpProgress').addEventListener('mousedown', function(e) {
    e.preventDefault();
    vp.dragging = true;
    wasPlaying = !vp.v.paused;
    if (wasPlaying) vp.v.pause();
    vpSeek(e);
  });
  document.addEventListener('mousemove', function(e) {
    if (!vp.dragging) return;
    e.preventDefault();
    vpSeek(e);
  });
  document.addEventListener('mouseup', function() {
    if (!vp.dragging) return;
    vp.dragging = false;
    if (wasPlaying) vp.v.play();
  });
})();

document.getElementById('videoLightboxPlayer').addEventListener('timeupdate', vpUpdateUI);
document.getElementById('videoLightboxPlayer').addEventListener('ended', function() {
  document.getElementById('vpIconPlay').style.display = 'block';
  document.getElementById('vpIconPause').style.display = 'none';
  document.getElementById('vpBigPlay').classList.remove('hidden');
});

document.getElementById('videoLightboxPlayer').addEventListener('click', vpTogglePlay);

function openVideoModal(src, title) {
  const lightbox = document.getElementById('videoLightbox');
  const player = vp.v;
  document.getElementById('videoLightboxTitle').textContent = title;
  lightbox.style.display = 'block';
  document.body.style.overflow = 'hidden';
  // Reset UI
  document.getElementById('vpIconPlay').style.display = 'none';
  document.getElementById('vpIconPause').style.display = 'block';
  document.getElementById('vpBigPlay').classList.add('hidden');
  vp.fill.style.width = '0%';
  vp.handle.style.left = '0%';
  document.getElementById('vpTime').textContent = '0:00 / 0:00';
  // Load and play
  player.src = src;
  player.load();
  player.addEventListener('loadedmetadata', function onMeta() {
    player.removeEventListener('loadedmetadata', onMeta);
    document.getElementById('vpTime').textContent = '0:00 / ' + fmtTime(player.duration);
    vpFitToVideo();
    player.play();
  });
}

function vpFitToVideo() {
  const player = vp.v;
  const wrapper = document.querySelector('.vp-wrapper');
  if (!wrapper || !player.videoWidth || !player.videoHeight) return;

  const maxHeight = window.innerHeight * 0.8;
  const ratio = player.videoWidth / player.videoHeight;
  const width = ratio < 1 ? Math.min(480, maxHeight * ratio) : 900;

  wrapper.style.maxWidth = Math.round(width) + 'px';
}

function closeVideoModal(e, force) {
  if (force || e.target === document.getElementById('videoLightbox')) {
    const player = vp.v;
    player.pause();
    player.src = '';
    document.getElementById('videoLightbox').style.display = 'none';
    document.body.style.overflow = '';
  }
}

document.addEventListener('keydown', function(e) {
  if (document.getElementById('videoLightbox').style.display !== 'block') return;
  if (e.key === 'Escape') closeVideoModal(e, true);
  if (e.key === ' ') { e.preventDefault(); vpTogglePlay(); }
  if (e.key === 'ArrowRight') { vp.v.currentTime = Math.min(vp.v.duration, vp.v.currentTime + 5); }
  if (e.key === 'ArrowLeft') { vp.v.currentTime = Math.max(0, vp.v.currentTime - 5); }
});
</script>
@endpush
