<footer class="footer position-relative">
  <div class="icon-footer d-flex justify-content-between" style="width: 150px;">
    @if($siteInstagram)
    <a href="{{ $siteInstagram }}" target="_blank" class="text-decoration-none text-white">
      <i style="font-size: 30px;" class="fa-brands fa-instagram"></i>
    </a>
    @endif
    @if($siteLinkedin)
    <a href="{{ $siteLinkedin }}" target="_blank" class="text-decoration-none text-white">
      <i style="font-size: 30px;" class="fa-brands fa-linkedin-in"></i>
    </a>
    @endif
    @if($siteFacebook)
    <a href="{{ $siteFacebook }}" target="_blank" class="text-decoration-none text-white">
      <i style="font-size: 30px;" class="fa-brands fa-facebook-f"></i>
    </a>
    @endif
    @if($sitePinterest)
    <a href="{{ $sitePinterest }}" target="_blank" class="text-decoration-none text-white">
      <i style="font-size: 30px;" class="fa-brands fa-pinterest"></i>
    </a>
    @endif
  </div>
</footer>

<div class="position-fixed d-flex flex-column justify-content-between align-items-center" style="width: 50px; bottom: 40px; right: 40px; z-index: 100;">
  <button class="scroll-top-btn" style="color: #BC6935; background-color: #D9D9D9; border-radius: 100%; border: none; padding: 5px 8px; margin-bottom: 10px;">
    <i class="fa-solid fa-chevron-up"></i>
  </button>

  @if($siteWssp)
  <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $siteWssp) }}" target="_blank" style="color: #BC6935; background-color: #D9D9D9; border-radius: 100%; border: none; padding: 5px 8px;">
    <i class="fa-regular fa-message"></i>
  </a>
  @endif
</div>
