IK MENGAL - PAGE LOADER (GIF) FOR THE ADMIN PANEL

The animation: the IK monogram stays still while the embroidery band stitches itself diamond by diamond,
then fades and repeats (2.4 seconds per loop).

WHICH FILE TO USE
GIF-160px   small loader (recommended for page-load screens), about 60 KB
GIF-400px   bigger version for login or splash pages, about 90 KB
  cream / white / dark-brown   solid backgrounds, smallest files
  transparent-for-light-backgrounds / transparent-for-dark-backgrounds   GIF transparency has hard edges,
  so the letters can look slightly rough. Use only when the background is exactly light or dark.
Transparent-WebP-APNG   same animation with smooth, true transparency (works in all modern browsers).
  Use these when the loader sits on a changing background.

LARAVEL ADMIN: PAGE-LOAD PRELOADER
1. Copy the GIF to  public/images/ik-mengal-loader-cream-160.gif
2. Put this right after <body> in your admin layout (resources/views/layouts/admin.blade.php):

<div id="ik-preloader" style="position:fixed;inset:0;z-index:99999;display:flex;align-items:center;justify-content:center;background:#F3EAD8;transition:opacity .4s ease">
  <img src="{{ asset('images/ik-mengal-loader-cream-160.gif') }}" width="160" height="160" alt="Loading">
</div>
<script>
  window.addEventListener('load', function () {
    var p = document.getElementById('ik-preloader');
    p.style.opacity = 0;
    setTimeout(function () { p.remove(); }, 400);
  });
</script>

For a dark admin theme use ik-mengal-loader-dark-brown-160.gif and background:#4A2C1A.
For Filament/other panels, add the same snippet through a render hook or the main layout file.
